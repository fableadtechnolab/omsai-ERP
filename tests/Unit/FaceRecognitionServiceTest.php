<?php

namespace Tests\Unit;

use App\Services\FaceRecognitionService;
use PHPUnit\Framework\TestCase;

class FaceRecognitionServiceTest extends TestCase
{
    public function test_it_accepts_a_clear_best_match(): void
    {
        $service = new FaceRecognitionService();
        $probe = $this->descriptorWithOffset(0.10);

        $result = $service->resolveLoginMatch($probe, [
            ['id' => 1, 'name' => 'Clear Match', 'face_descriptor' => $this->descriptorWithOffset(0.00)],
            ['id' => 2, 'name' => 'Farther Match', 'face_descriptor' => $this->descriptorWithOffset(0.40)],
        ]);

        $this->assertSame('matched', $result['reason']);
        $this->assertNotNull($result['match']);
        $this->assertSame(1, $result['match']['user']['id']);
    }

    public function test_it_rejects_ambiguous_matches_that_are_too_close_together(): void
    {
        $service = new FaceRecognitionService();
        $probe = $this->descriptorWithOffset(0.21);

        $result = $service->resolveLoginMatch($probe, [
            ['id' => 1, 'name' => 'Staff One', 'face_descriptor' => $this->descriptorWithOffset(0.20)],
            ['id' => 2, 'name' => 'Staff Two', 'face_descriptor' => $this->descriptorWithOffset(0.22)],
        ]);

        $this->assertSame('ambiguous_match', $result['reason']);
        $this->assertNull($result['match']);
    }

    public function test_it_flags_duplicate_face_registrations(): void
    {
        $service = new FaceRecognitionService();
        $probe = $this->descriptorWithOffset(0.19);

        $duplicate = $service->findDuplicateFace($probe, [
            ['id' => 1, 'name' => 'Existing Staff', 'face_descriptor' => $this->descriptorWithOffset(0.00)],
            ['id' => 2, 'name' => 'Different Staff', 'face_descriptor' => $this->descriptorWithOffset(0.50)],
        ]);

        $this->assertNotNull($duplicate);
        $this->assertSame(1, $duplicate['user']['id']);
    }

    protected function descriptorWithOffset(float $offset): array
    {
        $descriptor = array_fill(0, 128, 0.0);
        $descriptor[0] = $offset;

        return $descriptor;
    }
}
