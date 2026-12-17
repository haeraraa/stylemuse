<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
    protected $fillable = [
        'user_id',
        'recipient_name',
        'phone',
        'province',
        'city',
        'district',
        'postal_code',
        'destination_id',
        'full_address',
        'delivery_notes',
        'is_default',
    ];

    protected function casts(): array
    {
        return [
            'is_default' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        // If the location changes, the cached RajaOngkir destination ID is no longer valid.
        static::updating(function (Address $address) {
            if ($address->isDirty(['province', 'city', 'district', 'postal_code']) && !$address->isDirty('destination_id')) {
                $address->destination_id = null;
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
