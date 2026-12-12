<?php

namespace App\Services;

use App\Models\Product;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class RecommendationService
{
    /**
     * Weights for different fashion profile attributes.
     */
    protected array $attributeWeights = [
        'body_shape' => 3.0,
        'undertone' => 1.0,
        'skin_tone' => 2.0,
        'torso' => 1.0,
        'preferred_styles' => 2.0,
        'favorite_colors' => 1.0,
    ];

    /**
     * Map synonymous values for relaxed matching (e.g. Triangle <-> Pear).
     */
    protected array $synonyms = [
        'triangle' => ['triangle', 'pear'],
        'pear' => ['triangle', 'pear'],
        'inverted triangle' => ['inverted triangle', 'inverted_triangle'],
        'inverted_triangle' => ['inverted triangle', 'inverted_triangle'],
        'long torso' => ['long', 'long torso'],
        'short torso' => ['short', 'short torso'],
        'fair' => ['fair', 'light'],
        'tan' => ['tan', 'medium', 'brown'],
        'deep' => ['deep', 'dark', 'brown'],
    ];

    /**
     * Normalize string for comparison.
     */
    protected function normalize(string $val): string
    {
        return strtolower(trim(str_replace(['_', '-'], ' ', $val)));
    }

    /**
     * Check if product tag value matches user profile value.
     */
    protected function matches(string $tagValue, string $userValue): bool
    {
        $normTag = $this->normalize($tagValue);
        $normUser = $this->normalize($userValue);

        if ($normTag === $normUser) {
            return true;
        }

        if (isset($this->synonyms[$normUser]) && in_array($normTag, $this->synonyms[$normUser], true)) {
            return true;
        }

        if (isset($this->synonyms[$normTag]) && in_array($normUser, $this->synonyms[$normTag], true)) {
            return true;
        }

        return false;
    }

    /**
     * Compute similarity score and match breakdown for a product against a user profile.
     */
    public function computeMatch(Product $product, ?UserProfile $profile): array
    {
        if (!$profile) {
            return [
                'score' => 0,
                'percentage' => 0,
                'matched_reasons' => [],
                'is_recommended' => false,
            ];
        }

        $score = 0.0;
        $maxScore = 0.0;
        $matchedReasons = [];

        // Group product tags by attribute_type
        $productTags = $product->tags ?? collect();
        $tagsByType = [];
        foreach ($productTags as $tag) {
            $type = strtolower(trim($tag->attribute_type));
            $tagsByType[$type][] = $tag->attribute_value;
        }

        // 1. Body Shape
        if (!empty($profile->body_shape)) {
            $w = $this->attributeWeights['body_shape'];
            $maxScore += $w;
            $userVal = $profile->body_shape;
            if (isset($tagsByType['body_shape'])) {
                foreach ($tagsByType['body_shape'] as $tagVal) {
                    if ($this->matches($tagVal, $userVal)) {
                        $score += $w;
                        $matchedReasons[] = "Siluet cocok untuk bentuk tubuh {$userVal}";
                        break;
                    }
                }
            }
        }

        // 2. Undertone
        if (!empty($profile->undertone)) {
            $w = $this->attributeWeights['undertone'];
            $maxScore += $w;
            $userVal = $profile->undertone;
            if (isset($tagsByType['undertone'])) {
                foreach ($tagsByType['undertone'] as $tagVal) {
                    if ($this->matches($tagVal, $userVal)) {
                        $score += $w;
                        $matchedReasons[] = "Palet warna melengkapi {$userVal} undertone";
                        break;
                    }
                }
            }
        }

        // 3. Skin Tone
        if (!empty($profile->skin_tone)) {
            $w = $this->attributeWeights['skin_tone'];
            $maxScore += $w;
            $userVal = $profile->skin_tone;
            if (isset($tagsByType['skin_tone'])) {
                foreach ($tagsByType['skin_tone'] as $tagVal) {
                    if ($this->matches($tagVal, $userVal)) {
                        $score += $w;
                        $matchedReasons[] = "Harmonis dengan warna kulit {$userVal}";
                        break;
                    }
                }
            }
        }

        // 4. Torso Length
        if (!empty($profile->torso)) {
            $w = $this->attributeWeights['torso'];
            $maxScore += $w;
            $userVal = $profile->torso;
            if (isset($tagsByType['torso'])) {
                foreach ($tagsByType['torso'] as $tagVal) {
                    if ($this->matches($tagVal, $userVal)) {
                        $score += $w;
                        $matchedReasons[] = "Proporsional untuk torso {$userVal}";
                        break;
                    }
                }
            }
        }

        // 5. Preferred Styles (multi-value)
        $userStyles = is_array($profile->preferred_styles) ? $profile->preferred_styles : [];
        if (!empty($userStyles)) {
            $w = $this->attributeWeights['preferred_styles'];
            $maxScore += $w;
            $matchedStyles = [];
            if (isset($tagsByType['preferred_styles'])) {
                foreach ($userStyles as $style) {
                    foreach ($tagsByType['preferred_styles'] as $tagVal) {
                        if ($this->matches($tagVal, $style)) {
                            $matchedStyles[] = ucfirst($style);
                            break;
                        }
                    }
                }
            }
            if (!empty($matchedStyles)) {
                $styleRatio = min(1.0, count($matchedStyles) / max(1, count($userStyles)));
                $score += $w * $styleRatio;
                $matchedReasons[] = "Sesuai preferensi gaya: " . implode(', ', array_unique($matchedStyles));
            }
        }

        // 6. Favorite Colors (multi-value)
        $userColors = is_array($profile->favorite_colors) ? $profile->favorite_colors : [];
        if (!empty($userColors)) {
            $w = $this->attributeWeights['favorite_colors'];
            $maxScore += $w;
            $matchedColors = [];
            if (isset($tagsByType['favorite_colors'])) {
                foreach ($userColors as $color) {
                    foreach ($tagsByType['favorite_colors'] as $tagVal) {
                        if ($this->matches($tagVal, $color)) {
                            $matchedColors[] = ucfirst($color);
                            break;
                        }
                    }
                }
            }
            if (!empty($matchedColors)) {
                $colorRatio = min(1.0, count($matchedColors) / max(1, count($userColors)));
                $score += $w * $colorRatio;
                $matchedReasons[] = "Warna favorit Anda: " . implode(', ', array_unique($matchedColors));
            }
        }

        $percentage = $maxScore > 0 ? (int) round(($score / $maxScore) * 100) : 0;

        return [
            'score' => round($score, 2),
            'percentage' => $percentage,
            'matched_reasons' => array_unique($matchedReasons),
            'is_recommended' => $percentage >= 50,
        ];
    }

    /**
     * Attach similarity metrics to a collection of products.
     */
    public function enrichWithRecommendation($products, User|UserProfile|null $userOrProfile)
    {
        $profile = $userOrProfile instanceof User ? $userOrProfile->userProfile : $userOrProfile;

        foreach ($products as $product) {
            $match = $this->computeMatch($product, $profile);
            $product->match_score = $match['score'];
            $product->match_percentage = $match['percentage'];
            $product->matched_reasons = $match['matched_reasons'];
            $product->is_recommended = $match['is_recommended'];
        }

        return $products;
    }

    /**
     * Get top curated recommended products for a user.
     */
    public function getCuratedRecommendations(User|UserProfile|null $userOrProfile, int $limit = 6)
    {
        $profile = $userOrProfile instanceof User ? $userOrProfile->userProfile : $userOrProfile;

        $products = Product::with(['category', 'variants', 'tags'])
            ->where('status', 'active')
            ->get();

        $enriched = $this->enrichWithRecommendation($products, $profile);

        if ($profile) {
            // Sort by match_score DESC, then created_at DESC
            $sorted = $enriched->sort(function ($a, $b) {
                if ($b->match_score == $a->match_score) {
                    return $b->created_at <=> $a->created_at;
                }
                return $b->match_score <=> $a->match_score;
            })->values();

            return $sorted->take($limit);
        }

        // Fallback for users without profile: latest active
        return $enriched->sortByDesc('created_at')->values()->take($limit);
    }
}
