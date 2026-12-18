# Zoom Attendance Matching - Test Report

**Feature:** Correct student attendance matching from Zoom meeting participants  
**Scenario reported:** AKD joined a class but the attendance report showed AKD absent and Ayansh present.  
**Status:** Automated tests passed; staging/manual verification is still required after deployment.

## What changed

Zoom participants are matched to students using reliable identifiers in this order:

1. Student ID (for example, `VCA0001`) in the Zoom display name or email.
2. Exact student name.
3. Unique registered email.
4. Unique phone number in the Zoom display name.

A participant is assigned to at most one student. If an identifier matches multiple students, the matcher tries the next criterion; if no unique match is found, the participant is left unmatched. Loose first-name and parent-name matching is no longer used because it could mark the wrong student present.

Attendance is marked present only when a matched participant has at least 60 seconds of total meeting duration.

## Automated verification

Run the focused matcher tests from the project root:

```powershell
php artisan test --filter=ZoomAttendanceMatcherTest
```

Run the complete test suite:

```powershell
php artisan test
```

**Result during implementation:** Full suite passed — 6 tests, 12 assertions.

Focused cases covered:

- Exact student name correctly identifies AKD even when AKD and Ayansh share a parent email.
- One Zoom participant is not counted for two students.
- A shared email without another unique identifier does not incorrectly mark either student present.

## Staging verification

Deploy the updated application before running this check. Use a new test class/meeting so that an earlier webhook result does not affect the outcome.

### Setup

- Confirm the Zoom webhook endpoint is configured and can reach the staging application.
- Use a test batch with active students AKD and Ayansh.
- Check that their student IDs, names, email addresses, and phone numbers are accurate.
- Ensure AKD can join Zoom with a display name equal to `AKD` or containing AKD's unique student ID, such as `VCA0001`.

### Test A: Exact student name

1. Schedule and start a test class for the batch.
2. Have AKD join Zoom with the display name `AKD` and remain connected for at least 60 seconds.
3. Have Ayansh not join the meeting.
4. End the Zoom meeting and allow the `meeting.ended` webhook/attendance processing to finish.
5. Open the admin attendance report for the class date.

**Expected:** AKD is Present; Ayansh is Absent. The report must not show Ayansh present based only on a shared email.

### Test B: Student ID match

1. Run another test meeting.
2. Have AKD join with the unique student ID in the Zoom display name (for example, `VCA0001 - AKD`) for at least 60 seconds.
3. End the meeting and check attendance.

**Expected:** The participant is matched to AKD only.

### Test C: Ambiguous shared email

1. Use a Zoom participant whose name does not match either student and whose email is shared by AKD and Ayansh.
2. End the meeting and check attendance.

**Expected:** That participant is not used to mark either student present. Use a unique Zoom display name/student ID in normal classes to avoid this ambiguity.

## Important notes

- Old attendance rows are not automatically recalculated by this code change. Correct the affected historical attendance through the admin attendance page and save it.
- If a student's Zoom account displays a parent's or another student's name, the system may not safely identify the child. Use the child's exact registered name or unique student ID in the Zoom display name.
- If the result is unexpected, check the application log for `Attendance Processed` entries and compare `schedule_id`, `student_id`, `is_present`, and `matched_by`.
- Do not use a real student's account for test meetings unless the academy has approved the test.
