<?php

namespace Database\Seeders;

use App\Models\AttendanceCorrectionRequest;
use App\Models\AttendanceRecord;
use App\Models\ClassSession;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SyncleraSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = 'omdhoke132@gmail.com';
        $demoPassword = 'omdhokesybcasem3';

        $admin = User::query()->where('email', $adminEmail)->first()
            ?? User::query()->where('email', 'like', 'admin@%.test')->first()
            ?? User::query()->where('role', 'admin')->orderBy('id')->first()
            ?? new User();

        $admin->name = 'Om Dhoke';
        $admin->email = $adminEmail;
        $admin->password = Hash::make($demoPassword);
        $admin->role = 'admin';
        $admin->is_active = true;
        $admin->save();

        $facultyRows = [
            ['email' => 'faculty@synclera.test', 'name' => 'Aarav Kulkarni'],
            ['email' => 'faculty2@synclera.test', 'name' => 'Meera Shah'],
            ['email' => 'faculty3@synclera.test', 'name' => 'Rohan Deshmukh'],
            ['email' => 'faculty4@synclera.test', 'name' => 'Priya Patil'],
            ['email' => 'faculty5@synclera.test', 'name' => 'Neha Joshi'],
            ['email' => 'faculty6@synclera.test', 'name' => 'Sameer Jadhav'],
        ];

        $facultyUsers = collect($facultyRows)->map(function (array $row) use ($demoPassword): User {
            $localPart = strstr($row['email'], '@', true);
            $user = User::query()->where('email', $row['email'])->first()
                ?? User::query()->where('email', 'like', $localPart.'@%.test')->first()
                ?? new User();

            $user->name = $row['name'];
            $user->email = $row['email'];
            $user->role = 'faculty';
            $user->is_active = true;
            $user->password = Hash::make($demoPassword);
            $user->save();

            return $user;
        })->values();

        $subjectRows = [
            ['code' => 'BCA-DSA', 'name' => 'Data Structures and Algorithms'],
            ['code' => 'BCA-DBMS', 'name' => 'Database Management Systems'],
            ['code' => 'BCA-CN', 'name' => 'Computer Networks'],
            ['code' => 'BCA-WEB', 'name' => 'Web Application Development'],
            ['code' => 'BCA-OOP', 'name' => 'Object-Oriented Programming'],
            ['code' => 'BCA-OS', 'name' => 'Operating Systems'],
            ['code' => 'BCA-SE', 'name' => 'Software Engineering'],
            ['code' => 'BCA-PY', 'name' => 'Python Programming'],
        ];

        $subjects = collect($subjectRows)->map(function (array $row) use ($admin): Subject {
            return Subject::query()->updateOrCreate(
                ['code' => $row['code']],
                $row + [
                    'department' => 'BCA',
                    'semester' => 3,
                    'required_attendance_percent' => 75,
                    'is_active' => true,
                    'created_by' => $admin->id,
                ]
            );
        })->values();

        $firstNames = [
            'Aanya', 'Ishaan', 'Saanvi', 'Vivaan', 'Anaya', 'Arjun', 'Myra', 'Advait', 'Kiara', 'Reyansh',
            'Ira', 'Atharv', 'Diya', 'Kabir', 'Tara', 'Rudra', 'Aarohi', 'Neel', 'Riya', 'Omkar',
            'Sneha', 'Vedant', 'Pranav', 'Kavya', 'Aniket', 'Isha', 'Tanvi', 'Yash', 'Nisha', 'Rohan',
            'Pooja', 'Aditya', 'Shruti', 'Sahil', 'Manasi', 'Harsh', 'Aditi', 'Kunal', 'Vaishnavi', 'Sameer',
        ];
        $lastNames = [
            'Sharma', 'Patil', 'Deshmukh', 'Kulkarni', 'Joshi', 'Jadhav', 'Shah', 'More', 'Pawar', 'Kadam',
            'Chavan', 'Bhosale', 'Mane', 'Rane', 'Gaikwad', 'Naik', 'Thakur', 'Mishra', 'Kale', 'Shinde',
            'Kapse', 'Wagh', 'Sawant', 'Salunkhe', 'Pardeshi', 'Gawande', 'Borkar', 'Kapre', 'Suryawanshi', 'Dhoke',
            'Kendre', 'Bhandari', 'Tiwari', 'Singh', 'Shahane', 'Lonkar', 'Raut', 'Kharat', 'Mohite', 'Dandge',
        ];

        $students = collect();
        foreach ($firstNames as $i => $firstName) {
            $number = $i + 1;
            $localPart = 'student'.str_pad((string) $number, 2, '0', STR_PAD_LEFT);
            $email = $localPart.'@synclera.test';
            $user = User::query()->where('email', $email)->first()
                ?? User::query()->where('email', 'like', $localPart.'@%.test')->first()
                ?? new User();

            $user->name = $firstName.' '.$lastNames[$i];
            $user->email = $email;
            $user->role = 'student';
            $user->is_active = true;
            $user->password = Hash::make($demoPassword);
            $user->save();

            $student = Student::query()->updateOrCreate(
                ['student_code' => 'BCA2026'.str_pad((string) $number, 3, '0', STR_PAD_LEFT)],
                [
                    'user_id' => $user->id,
                    'department' => 'BCA',
                    'semester' => 3,
                    'section' => $i % 2 === 0 ? 'A' : 'B',
                    'status' => 'active',
                ]
            );

            $enrollmentTimestamp = now();
            DB::table('subject_enrollments')->insertOrIgnore(
                $subjects->map(fn (Subject $subject): array => [
                    'student_id' => $student->id,
                    'subject_id' => $subject->id,
                    'created_at' => $enrollmentTimestamp,
                    'updated_at' => $enrollmentTimestamp,
                ])->all()
            );
            $students->push($student);
        }

        $baseWeek = now()->startOfWeek()->subWeeks(2);
        $topics = [
            'Core concepts and terminology',
            'Guided examples and discussion',
            'Practical classroom exercise',
            'Review and problem solving',
        ];
        $sessionsBySubjectAndWeek = [];

        foreach ($subjects as $subjectIndex => $subject) {
            foreach (range(0, 3) as $weekIndex) {
                $weekday = ($subjectIndex + $weekIndex) % 5;
                $date = $baseWeek->copy()->addWeeks($weekIndex)->addDays($weekday);
                $startHour = 9 + ($subjectIndex % 5);
                $startsAt = sprintf('%02d:00:00', $startHour);
                $endsAt = sprintf('%02d:00:00', $startHour + 1);
                $isPast = $date->lt(now()->startOfDay());

                $session = ClassSession::query()->updateOrCreate(
                    [
                        'subject_id' => $subject->id,
                        'session_date' => $date->toDateString(),
                        'starts_at' => $startsAt,
                    ],
                    [
                        'faculty_user_id' => $facultyUsers[$subjectIndex % $facultyUsers->count()]->id,
                        'ends_at' => $endsAt,
                        'topic' => $topics[$weekIndex],
                        'status' => $isPast ? 'completed' : 'scheduled',
                    ]
                );

                $sessionsBySubjectAndWeek[$subject->code][$weekIndex] = $session;

                if (! $isPast) {
                    continue;
                }

                foreach ($students as $studentIndex => $student) {
                    $score = ($studentIndex * 3 + $weekIndex * 7 + $subjectIndex * 2) % 10;
                    $status = (($studentIndex % 6 === 0 && $score < 5) || ($studentIndex % 5 === 0 && $score < 3))
                        ? 'absent'
                        : (($score === 7) ? 'late' : 'present');
                    $markedAt = $date->copy()->setTime($startHour, 45);

                    AttendanceRecord::query()->updateOrCreate(
                        ['class_session_id' => $session->id, 'student_id' => $student->id],
                        [
                            'status' => $status,
                            'marked_by' => $session->faculty_user_id,
                            'marked_at' => $markedAt,
                        ]
                    );
                }
            }
        }

        $correctionCases = [
            ['student' => 2, 'subject' => 0, 'week' => 0, 'decision' => 'pending', 'reason' => 'Please review this attendance entry against the class register.'],
            ['student' => 6, 'subject' => 1, 'week' => 1, 'decision' => 'pending', 'reason' => 'I believe this saved mark needs to be checked.'],
            ['student' => 9, 'subject' => 2, 'week' => 0, 'decision' => 'pending', 'reason' => 'Please verify the attendance recorded for this session.'],
            ['student' => 3, 'subject' => 3, 'week' => 0, 'decision' => 'approved', 'reason' => 'Please check the original attendance entry for this session.'],
            ['student' => 7, 'subject' => 4, 'week' => 1, 'decision' => 'approved', 'reason' => 'I would like this attendance mark reviewed.'],
            ['student' => 13, 'subject' => 5, 'week' => 0, 'decision' => 'approved', 'reason' => 'Please verify this entry using the attendance register.'],
            ['student' => 11, 'subject' => 6, 'week' => 0, 'decision' => 'rejected', 'reason' => 'Please review the attendance recorded for this class.'],
            ['student' => 17, 'subject' => 7, 'week' => 1, 'decision' => 'rejected', 'reason' => 'Please double-check this attendance mark.'],
            ['student' => 21, 'subject' => 2, 'week' => 1, 'decision' => 'rejected', 'reason' => 'I am requesting a review of this attendance entry.'],
        ];

        foreach ($correctionCases as $case) {
            $student = $students[$case['student']];
            $subject = $subjects[$case['subject']];
            $session = $sessionsBySubjectAndWeek[$subject->code][$case['week']];
            $record = AttendanceRecord::query()
                ->where('class_session_id', $session->id)
                ->where('student_id', $student->id)
                ->first();

            if (! $record) {
                continue;
            }

            $previousStatus = $record->status;
            $requestedStatus = $previousStatus === 'absent' ? 'present' : 'absent';
            $decision = $case['decision'];
            $reviewerId = $decision === 'pending'
                ? null
                : ($decision === 'approved' ? $admin->id : $session->faculty_user_id);
            $reviewedAt = $decision === 'pending' ? null : now()->subDays(1);
            $reviewNote = match ($decision) {
                'approved' => 'Correction approved after reviewing the class record.',
                'rejected' => 'Original attendance retained after review.',
                default => null,
            };

            if ($decision === 'approved') {
                $record->status = $requestedStatus;
                $record->save();
            }

            AttendanceCorrectionRequest::query()->updateOrCreate(
                [
                    'attendance_record_id' => $record->id,
                    'student_id' => $student->id,
                ],
                [
                    'previous_status' => $previousStatus,
                    'requested_status' => $requestedStatus,
                    'reason' => $case['reason'],
                    'status' => $decision,
                    'reviewed_by' => $reviewerId,
                    'review_note' => $reviewNote,
                    'reviewed_at' => $reviewedAt,
                ]
            );
        }
    }
}
