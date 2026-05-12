<?php

namespace App\Services;

class FaceRecognitionService
{
    public const MATCH_THRESHOLD = 0.6;
    public const MIN_CONFIDENCE = 70.0;

    public function normalizeDescriptor(array|string|null $descriptor): ?array
    {
        if ($descriptor === null || $descriptor === '') {
            return null;
        }

        if (is_string($descriptor)) {
            $decoded = json_decode($descriptor, true);
            if (!is_array($decoded)) {
                return null;
            }

            $descriptor = $decoded;
        }

        $normalized = array_map(static fn ($value) => (float) $value, $descriptor);

        return count($normalized) === 128 ? $normalized : null;
    }

    public function calculateDistance(array $sourceDescriptor, array $targetDescriptor): float
    {
        $sum = 0.0;

        foreach ($sourceDescriptor as $index => $value) {
            $difference = $value - ($targetDescriptor[$index] ?? 0.0);
            $sum += $difference * $difference;
        }

        return sqrt($sum);
    }

    public function calculateConfidence(float $distance, float $threshold = self::MATCH_THRESHOLD): float
    {
        if ($distance <= 0) {
            return 100.0;
        }

        // Keep the UI-friendly confidence aligned with the configured threshold:
        // a perfect match trends toward 100, while the threshold boundary maps to 80.
        $confidence = 100 - (($distance / $threshold) * 20);

        return round(max(0, min(100, $confidence)), 2);
    }

    public function isMatch(float $distance, float $confidence, float $threshold = self::MATCH_THRESHOLD): bool
    {
        return $distance <= $threshold && $confidence >= self::MIN_CONFIDENCE;
    }
}
