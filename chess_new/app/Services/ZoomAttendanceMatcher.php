<?php

namespace App\Services;

use Illuminate\Support\Collection;

class ZoomAttendanceMatcher
{
    public function matchParticipants(iterable $students, array $participants): array
    {
        $students = collect($students)->values();
        $matches = [];

        foreach ($students as $student) {
            $matches[$student->id] = [
                'participants' => [],
                'matched_by' => null,
            ];
        }

        foreach ($participants as $participant) {
            [$studentId, $matchedBy] = $this->findStudent($students, $participant);

            if ($studentId !== null) {
                $matches[$studentId]['participants'][] = $participant;
                $matches[$studentId]['matched_by'] ??= $matchedBy;
            }
        }

        return $matches;
    }

    private function findStudent(Collection $students, array $participant): array
    {
        $participantName = trim($participant['name'] ?? '');
        $participantEmail = strtolower(trim($participant['user_email'] ?? ''));
        $participantDigits = preg_replace('/[^0-9]/', '', $participantName);

        $criteria = [
            'student_id' => function ($student) use ($participantName, $participantEmail) {
                $studentId = trim($student->student_id ?? '');
                if ($studentId === '') {
                    return false;
                }

                $pattern = '/(?<![A-Z0-9])' . preg_quote($studentId, '/') . '(?![A-Z0-9])/i';
                return preg_match($pattern, $participantName . ' ' . $participantEmail) === 1;
            },
            'full_name' => function ($student) use ($participantName) {
                $studentName = trim($student->name ?? '');
                return $studentName !== ''
                    && strtolower($studentName) === strtolower($participantName);
            },
            'email' => function ($student) use ($participantEmail) {
                $studentEmail = strtolower(trim($student->email ?? ''));
                return $studentEmail !== '' && $studentEmail === $participantEmail;
            },
            'phone' => function ($student) use ($participantDigits) {
                $studentPhone = preg_replace('/[^0-9]/', '', $student->phone_no ?? '');
                return strlen($studentPhone) >= 10
                    && strlen($participantDigits) >= 10
                    && str_contains($participantDigits, substr($studentPhone, -10));
            },
        ];

        foreach ($criteria as $matchedBy => $matchesStudent) {
            $candidates = $students->filter($matchesStudent);
            if ($candidates->count() === 1) {
                return [(int) $candidates->first()->id, $matchedBy];
            }
        }

        return [null, null];
    }
}
