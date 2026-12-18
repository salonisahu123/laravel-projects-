<?php

namespace Tests\Unit;

use App\Services\ZoomAttendanceMatcher;
use PHPUnit\Framework\TestCase;

class ZoomAttendanceMatcherTest extends TestCase
{
    public function test_exact_student_name_beats_a_shared_email_and_participant_is_assigned_once(): void
    {
        $students = [
            (object) [
                'id' => 1,
                'student_id' => 'VCA0001',
                'name' => 'AKD',
                'email' => 'parent@example.com',
                'phone_no' => null,
            ],
            (object) [
                'id' => 2,
                'student_id' => 'VCA0002',
                'name' => 'Ayansh',
                'email' => 'parent@example.com',
                'phone_no' => null,
            ],
        ];

        $matches = (new ZoomAttendanceMatcher())->matchParticipants($students, [
            ['name' => 'AKD', 'user_email' => 'parent@example.com', 'duration' => 120],
        ]);

        $this->assertCount(1, $matches[1]['participants']);
        $this->assertSame('full_name', $matches[1]['matched_by']);
        $this->assertSame([], $matches[2]['participants']);
    }

    public function test_ambiguous_shared_email_does_not_mark_a_student_present(): void
    {
        $students = [
            (object) ['id' => 1, 'student_id' => 'VCA0001', 'name' => 'AKD', 'email' => 'parent@example.com', 'phone_no' => null],
            (object) ['id' => 2, 'student_id' => 'VCA0002', 'name' => 'Ayansh', 'email' => 'parent@example.com', 'phone_no' => null],
        ];

        $matches = (new ZoomAttendanceMatcher())->matchParticipants($students, [
            ['name' => 'Unknown Device', 'user_email' => 'parent@example.com', 'duration' => 120],
        ]);

        $this->assertSame([], $matches[1]['participants']);
        $this->assertSame([], $matches[2]['participants']);
    }
}
