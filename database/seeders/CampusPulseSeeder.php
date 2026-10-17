<?php

namespace Database\Seeders;

use App\Models\AttendanceRecord;
use App\Models\ClassSession;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CampusPulseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@campuspulse.test'],
            ['name' => 'CampusPulse Admin', 'role' => 'admin', 'password' => Hash::make('ChangeMe123!')]
        );
        $faculty = User::query()->updateOrCreate(
            ['email' => 'faculty@campuspulse.test'],
            ['name' => 'Aarav Kulkarni', 'role' => 'faculty', 'password' => Hash::make('ChangeMe123!')]
        );
        $facultyTwo = User::query()->updateOrCreate(
            ['email' => 'faculty2@campuspulse.test'],
            ['name' => 'Meera Shah', 'role' => 'faculty', 'password' => Hash::make('ChangeMe123!')]
        );

        $subjectRows = [
            ['code' => 'BCA-DSA', 'name' => 'Data Structures & Algorithms', 'semester' => 3, 'required_attendance_percent' => 75],
            ['code' => 'BCA-DBMS', 'name' => 'Database Management Systems', 'semester' => 3, 'required_attendance_percent' => 75],
            ['code' => 'BCA-CN', 'name' => 'Computer Networks', 'semester' => 3, 'required_attendance_percent' => 75],
            ['code' => 'BCA-WEB', 'name' => 'Web Application Development', 'semester' => 3, 'required_attendance_percent' => 75],
        ];
        $subjects = collect($subjectRows)->map(fn ($row) => Subject::query()->updateOrCreate(['code' => $row['code']], $row + ['department' => 'BCA', 'is_active' => true]));

        $firstNames = ['Aanya','Ishaan','Saanvi','Vivaan','Anaya','Arjun','Myra','Advait','Kiara','Reyansh','Ira','Atharv','Diya','Kabir','Tara','Rudra','Aarohi','Neel','Riya','Omkar'];
        $lastNames = ['Sharma','Patil','Deshmukh','Kulkarni','Joshi','Jadhav','Shah','More','Pawar','Kadam','Chavan','Bhosale','Mane','Rane','Gaikwad','Naik','Thakur','Kulkarni','Mishra','Kale'];
        $students = collect();
        foreach ($firstNames as $i => $first) {
            $email = 'student'.str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT).'@campuspulse.test';
            $user = User::query()->updateOrCreate(
                ['email' => $email],
                ['name' => $first.' '.$lastNames[$i], 'role' => 'student', 'password' => Hash::make('ChangeMe123!')]
            );
            $student = Student::query()->updateOrCreate(
                ['student_code' => 'BCA2026'.str_pad((string)($i + 1), 3, '0', STR_PAD_LEFT)],
                ['user_id' => $user->id, 'department' => 'BCA', 'semester' => 3, 'section' => $i % 2 === 0 ? 'A' : 'B', 'status' => 'active']
            );
            $student->subjects()->syncWithoutDetaching($subjects->pluck('id')->all());
            $students->push($student);
        }

        $dayOffsets = [1, 3, 5, 7, 9, 12, 14, 16, 19, 21];
        foreach ($subjects->values() as $subjectIndex => $subject) {
            foreach ($dayOffsets as $sessionIndex => $offset) {
                $date = now()->startOfDay()->subDays($offset);
                if ($date->isWeekend()) { continue; }
                $startsAt = sprintf('%02d:00:00', 9 + ($subjectIndex * 2));
                $session = ClassSession::query()->updateOrCreate(
                    ['subject_id' => $subject->id, 'session_date' => $date->toDateString(), 'starts_at' => $startsAt],
                    [
                        'faculty_user_id' => $subjectIndex % 2 === 0 ? $faculty->id : $facultyTwo->id,
                        'ends_at' => sprintf('%02d:00:00', 10 + ($subjectIndex * 2)),
                        'topic' => ['Introduction and concepts', 'Worked examples', 'Practical exercise', 'Review and discussion'][$sessionIndex % 4],
                        'status' => 'completed',
                    ]
                );
                foreach ($students as $studentIndex => $student) {
                    // Deterministic variation gives the demo both healthy and at-risk attendance patterns.
                    $score = ($studentIndex * 3 + $sessionIndex * 7 + $subjectIndex * 2) % 10;
                    $status = ($studentIndex % 6 === 0 && $score < 5) || ($studentIndex % 5 === 0 && $score < 3)
                        ? 'absent'
                        : (($score === 7) ? 'late' : 'present');
                    AttendanceRecord::query()->updateOrCreate(
                        ['class_session_id' => $session->id, 'student_id' => $student->id],
                        ['status' => $status, 'marked_by' => $session->faculty_user_id, 'marked_at' => $date->copy()->setTime(10, 15)]
                    );
                }
            }
        }
    }
}
