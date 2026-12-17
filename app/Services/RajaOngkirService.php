<?php

namespace App\Services;

use App\Models\Address;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Thin client for the RajaOngkir (Komerce) Shipping Cost API:
 *  - destination search      GET  /destination/domestic-destination
 *  - domestic cost           POST /calculate/domestic-cost
 *  - waybill (AWB) tracking  POST /track/waybill
 *
 * Every method degrades gracefully (returns [] / null) so callers can fall back
 * to the static tariff table in ShippingService when the API is down or unconfigured.
 */
class RajaOngkirService
{
    /** Short display names for courier codes returned by the API. */
    protected const COURIER_LABELS = [
        'jne' => 'JNE',
        'jnt' => 'J&T Express',
        'sicepat' => 'SiCepat',
        'anteraja' => 'AnterAja',
        'pos' => 'POS Indonesia',
        'tiki' => 'TIKI',
        'ninja' => 'Ninja Xpress',
        'lion' => 'Lion Parcel',
        'sap' => 'SAP Express',
        'ide' => 'ID Express',
        'wahana' => 'Wahana',
    ];

    public function isConfigured(): bool
    {
        return $this->apiKey() !== '' && $this->originId() > 0;
    }

    public function hasApiKey(): bool
    {
        return $this->apiKey() !== '';
    }

    public function originId(): int
    {
        return (int) config('services.rajaongkir.origin_id');
    }

    protected function apiKey(): string
    {
        return trim((string) config('services.rajaongkir.api_key'));
    }

    protected function http()
    {
        return Http::baseUrl(rtrim((string) config('services.rajaongkir.base_url'), '/'))
            ->withHeaders(['key' => $this->apiKey()])
            ->acceptJson()
            ->timeout((int) config('services.rajaongkir.timeout', 10));
    }

    /**
     * Search domestic destinations by free text (subdistrict, district, city or zip code).
     */
    public function searchDestination(string $keyword, int $limit = 10): array
    {
        $keyword = trim($keyword);
        if ($keyword === '' || !$this->hasApiKey()) {
            return [];
        }

        $cacheKey = 'ro:search:' . md5(mb_strtolower($keyword) . $limit);
        if (($cached = Cache::get($cacheKey)) !== null) {
            return $cached;
        }

        try {
            $response = $this->http()->get('/destination/domestic-destination', [
                'search' => $keyword,
                'limit' => $limit,
                'offset' => 0,
            ]);

            if ($response->successful()) {
                $data = $response->json('data') ?? [];
                if (!empty($data)) {
                    Cache::put($cacheKey, $data, now()->addDays(7));
                }

                return $data;
            }

            Log::warning('RajaOngkir destination search failed: ' . $response->status() . ' ' . $response->body());
        } catch (\Throwable $e) {
            Log::warning('RajaOngkir destination search error: ' . $e->getMessage());
        }

        return [];
    }

    /**
     * Resolve (and cache on the address row) the RajaOngkir destination ID for a saved address.
     */
    public function resolveDestinationId(Address $address): ?int
    {
        if ($address->destination_id) {
            return (int) $address->destination_id;
        }

        $queries = array_values(array_unique(array_filter([
            trim($address->district . ' ' . $address->city),
            trim($address->district),
            trim($address->postal_code),
        ])));

        $norm = fn (?string $v) => trim(preg_replace('/\b(kota|kabupaten|kab|kecamatan|kec|adm)\b\.?/i', '', mb_strtolower((string) $v)));
        $wantCity = $norm($address->city);
        $wantDistrict = $norm($address->district);

        $best = null;
        $bestScore = 0;

        foreach ($queries as $query) {
            foreach ($this->searchDestination($query, 15) as $row) {
                $score = 0;
                if (!empty($row['zip_code']) && (string) $row['zip_code'] === (string) $address->postal_code) {
                    $score += 3;
                }
                if ($wantCity !== '' && $norm($row['city_name'] ?? '') === $wantCity) {
                    $score += 3;
                }
                if ($wantDistrict !== '' && $norm($row['district_name'] ?? '') === $wantDistrict) {
                    $score += 2;
                }
                if ($score > $bestScore) {
                    $bestScore = $score;
                    $best = $row;
                }
            }

            // A city + district (or zip) match is good enough; stop spending API quota.
            if ($bestScore >= 5) {
                break;
            }
        }

        if (!$best || $bestScore < 3) {
            return null;
        }

        $address->forceFill(['destination_id' => (int) $best['id']])->saveQuietly();

        return (int) $best['id'];
    }

    /**
     * Quote domestic shipping cost. Returns normalized options (same shape as ShippingService::getOptions()).
     */
    public function calculateCost(int $origin, int $destination, int $weightGrams, ?string $couriers = null): array
    {
        if (!$this->hasApiKey()) {
            return [];
        }

        $couriers = $couriers ?: (string) config('services.rajaongkir.couriers');
        $weightGrams = max(1, $weightGrams);
        $cacheKey = "ro:cost:{$origin}:{$destination}:{$weightGrams}:{$couriers}";

        $rows = Cache::get($cacheKey);

        if ($rows === null) {
            $rows = [];

            try {
                $response = $this->http()->asForm()->post('/calculate/domestic-cost', [
                    'origin' => $origin,
                    'destination' => $destination,
                    'weight' => $weightGrams,
                    'courier' => $couriers,
                    'price' => 'lowest',
                ]);

                if ($response->successful()) {
                    $rows = $response->json('data') ?? [];
                    if (!empty($rows)) {
                        Cache::put($cacheKey, $rows, now()->addHours(6));
                    }
                } else {
                    Log::warning('RajaOngkir cost failed: ' . $response->status() . ' ' . $response->body());
                }
            } catch (\Throwable $e) {
                Log::warning('RajaOngkir cost error: ' . $e->getMessage());
            }
        }

        return $this->normalizeCostRows($rows);
    }

    protected function normalizeCostRows(array $rows): array
    {
        $options = [];

        foreach ($rows as $row) {
            $cost = (int) ($row['cost'] ?? 0);
            $courierCode = strtolower((string) ($row['code'] ?? ''));
            $service = (string) ($row['service'] ?? '');

            if ($cost <= 0 || $courierCode === '' || $service === '') {
                continue;
            }

            $serviceCode = strtolower(preg_replace('/[^a-z0-9]+/i', '', $service));
            $etd = trim((string) ($row['etd'] ?? ''));
            $etaDays = preg_match_all('/\d+/', $etd, $m) ? (int) max($m[0]) : 99;
            $description = trim((string) ($row['description'] ?? ''));

            $options[] = [
                'code' => $courierCode . '_' . $serviceCode,
                'courier' => self::COURIER_LABELS[$courierCode] ?? strtoupper($courierCode),
                'service' => $description !== '' && strcasecmp($description, $service) !== 0
                    ? "{$service} ({$description})"
                    : $service,
                'service_code' => $serviceCode,
                'eta' => $etd !== '' ? trim(preg_replace('/\bdays?\b/i', 'hari', $etd)) . ' kerja' : 'Estimasi tidak tersedia',
                'eta_days' => $etaDays,
                'fee' => $cost,
                'badge' => '',
            ];
        }

        usort($options, fn ($a, $b) => $a['fee'] <=> $b['fee']);

        if (count($options) > 1) {
            $options[0]['badge'] = 'Termurah';

            // Fastest = smallest known ETA (first one wins on ties); never overwrite the "Termurah" badge.
            $fastestIndex = null;
            foreach ($options as $i => $opt) {
                if ($opt['eta_days'] < 99 && ($fastestIndex === null || $opt['eta_days'] < $options[$fastestIndex]['eta_days'])) {
                    $fastestIndex = $i;
                }
            }
            if ($fastestIndex !== null && $fastestIndex !== 0) {
                $options[$fastestIndex]['badge'] = 'Tercepat';
            }
        }

        return $options;
    }

    /**
     * Track a waybill. Returns the API's `data` block, or null when not found / unavailable.
     */
    public function trackWaybill(string $awb, string $courierCode, ?string $recipientPhone = null): ?array
    {
        if (!$this->hasApiKey() || $awb === '' || $courierCode === '') {
            return null;
        }

        try {
            $query = ['awb' => $awb, 'courier' => $courierCode];

            // JNE (and a few others) require the last 5 digits of the recipient's phone number.
            $digits = preg_replace('/\D+/', '', (string) $recipientPhone);
            if (strlen($digits) >= 5) {
                $query['last_phone_number'] = substr($digits, -5);
            }

            $response = $this->http()->asForm()->post('/track/waybill?' . http_build_query($query), $query);

            if ($response->successful() && is_array($response->json('data'))) {
                return $response->json('data');
            }
        } catch (\Throwable $e) {
            Log::warning('RajaOngkir tracking error: ' . $e->getMessage());
        }

        return null;
    }

    public static function courierCodeFromName(?string $courier): string
    {
        $c = strtoupper((string) $courier);

        return match (true) {
            str_contains($c, 'J&T'), str_contains($c, 'JNT') => 'jnt',
            str_contains($c, 'SICEPAT') => 'sicepat',
            str_contains($c, 'ANTERAJA') => 'anteraja',
            str_contains($c, 'POS') => 'pos',
            str_contains($c, 'TIKI') => 'tiki',
            default => 'jne',
        };
    }
}
