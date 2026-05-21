<?php

namespace App\Services;

class FaceRecognitionService
{
    public const MATCH_THRESHOLD = 0.38;
    public const MIN_CONFIDENCE = 80.0;
    public const AMBIGUOUS_MATCH_MARGIN = 0.05;
    public const AMBIGUOUS_MATCH_RATIO = 1.12;
    public const DUPLICATE_FACE_THRESHOLD = 0.20;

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

        $normalized = [];

        foreach ($descriptor as $value) {
            if (!is_numeric($value)) {
                return null;
            }

            $floatValue = (float) $value;

            if (is_infinite($floatValue) || is_nan($floatValue)) {
                return null;
            }

            $normalized[] = $floatValue;
        }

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

    public function resolveLoginMatch(array $probeDescriptor, iterable $candidates): array
    {
        $matches = $this->rankMatches($probeDescriptor, $candidates);
        $bestMatch = $matches[0] ?? null;
        $secondBestMatch = $matches[1] ?? null;

        if (!$bestMatch) {
            return [
                'match' => null,
                'matches' => [],
                'reason' => 'no_registered_faces',
            ];
        }

        if (!$this->isMatch($bestMatch['distance'], $bestMatch['confidence'])) {
            return [
                'match' => null,
                'matches' => $matches,
                'reason' => 'below_threshold',
            ];
        }

        if ($this->isAmbiguousMatch($bestMatch, $secondBestMatch)) {
            return [
                'match' => null,
                'matches' => $matches,
                'reason' => 'ambiguous_match',
            ];
        }

        return [
            'match' => $bestMatch,
            'matches' => $matches,
            'reason' => 'matched',
        ];
    }

    public function findDuplicateFace(array $probeDescriptor, iterable $candidates, ?int $excludeUserId = null): ?array
    {
        $matches = $this->rankMatches($probeDescriptor, $candidates, $excludeUserId);
        $bestMatch = $matches[0] ?? null;

        if (!$bestMatch || $bestMatch['distance'] > self::DUPLICATE_FACE_THRESHOLD) {
            return null;
        }

        return $bestMatch;
    }

    protected function rankMatches(array $probeDescriptor, iterable $candidates, ?int $excludeUserId = null): array
    {
        $matches = [];

        foreach ($candidates as $candidate) {
            $candidateId = $this->candidateValue($candidate, 'id');

            if ($excludeUserId !== null && (int) $candidateId === $excludeUserId) {
                continue;
            }

            $storedDescriptor = $this->normalizeDescriptor($this->candidateValue($candidate, 'face_descriptor'));

            if (!$storedDescriptor) {
                continue;
            }

            $distance = $this->calculateDistance($probeDescriptor, $storedDescriptor);
            $matches[] = [
                'user' => $candidate,
                'distance' => $distance,
                'confidence' => $this->calculateConfidence($distance),
            ];
        }

        usort($matches, static fn (array $left, array $right) => $left['distance'] <=> $right['distance']);

        return $matches;
    }

    protected function isAmbiguousMatch(array $bestMatch, ?array $secondBestMatch): bool
    {
        if (!$secondBestMatch) {
            return false;
        }

        if (!$this->isMatch($secondBestMatch['distance'], $secondBestMatch['confidence'])) {
            return false;
        }

        $distanceGap = abs($secondBestMatch['distance'] - $bestMatch['distance']);
        if ($distanceGap < self::AMBIGUOUS_MATCH_MARGIN) {
            return true;
        }

        if ($bestMatch['distance'] <= 0) {
            return false;
        }

        return ($secondBestMatch['distance'] / $bestMatch['distance']) < self::AMBIGUOUS_MATCH_RATIO;
    }

    protected function candidateValue(mixed $candidate, string $key): mixed
    {
        if (is_array($candidate)) {
            return $candidate[$key] ?? null;
        }

        if (is_object($candidate)) {
            return $candidate->{$key} ?? null;
        }

        return null;
    }
}
