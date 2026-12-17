<?php

namespace App\Support;

/**
 * Pairs a product name with the best-looking image file name, e.g.
 * "Rok Plisket Pleated A-Line Midi" -> "Rok  Pleated A-Line Midi pink.jpg".
 * Plain PHP on purpose (no framework dependencies) so it is trivial to test.
 */
class ProductImageMatcher
{
    /** @return string[] unique lowercase word tokens */
    public static function tokens(string $text): array
    {
        $text = mb_strtolower($text);
        $text = preg_replace('/[^a-z0-9]+/u', ' ', $text);

        return array_values(array_unique(array_filter(explode(' ', trim($text)))));
    }

    /**
     * @param  string[]  $files  file names (with extension)
     * @return string|null best file name, or null if nothing resembles the product
     */
    public static function bestMatch(string $productName, array $files, float $threshold = 0.6): ?string
    {
        $wanted = self::tokens($productName);
        if (empty($wanted)) {
            return null;
        }

        $best = null;
        $bestScore = 0.0;
        $bestExtra = PHP_INT_MAX;

        sort($files, SORT_STRING);

        foreach ($files as $file) {
            $have = self::tokens(pathinfo($file, PATHINFO_FILENAME));
            $overlap = count(array_intersect($wanted, $have));
            $score = $overlap / count($wanted);
            $extra = count($have) - $overlap;

            if ($score > $bestScore || ($score === $bestScore && $extra < $bestExtra)) {
                $best = $file;
                $bestScore = $score;
                $bestExtra = $extra;
            }
        }

        return $bestScore >= $threshold ? $best : null;
    }
}
