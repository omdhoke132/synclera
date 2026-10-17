<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\ClassSession;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;

class ReportsController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->validatedFilters($request);
        $user = $request->user();

        $subjectQuery = Subject::query()->where('is_active', true);
        if ($user->role === 'faculty') {
            $assignedSubjectIds = ClassSession::query()
                ->where('faculty_user_id', $user->id)
                ->select('subject_id')->distinct();
            $subjectQuery->whereIn('id', $assignedSubjectIds);
        }
        // Keep all permitted subjects in the filter dropdown. The report table itself
        // narrows to the selected subject when one is chosen.
        $subjects = $subjectQuery->orderBy('name')->get();

        $sessionsQuery = ClassSession::query();
        $this->applySessionFilters($sessionsQuery, $filters, $user);
        $sessionsCount = (clone $sessionsQuery)->count();
        $sessionCounts = (clone $sessionsQuery)
            ->selectRaw('subject_id, COUNT(*) AS sessions_count')
            ->groupBy('subject_id')
            ->pluck('sessions_count', 'subject_id');

        $records = $this->recordQuery($filters, $user)->get();
        $recordCount = $records->count();
        $attendedCount = $records->whereIn('status', ['present', 'late'])->count();
        $overallRate = $recordCount > 0 ? round($attendedCount / $recordCount * 100, 1) : null;

        $reportSubjects = ! empty($filters['subject_id'])
            ? $subjects->where('id', (int) $filters['subject_id'])->values()
            : $subjects;
        $subjectReports = $reportSubjects->map(function (Subject $subject) use ($records, $sessionCounts): array {
            $subjectRecords = $records->filter(
                fn (AttendanceRecord $record): bool => (int) $record->classSession?->subject_id === (int) $subject->id
            );
            $total = $subjectRecords->count();
            $attended = $subjectRecords->whereIn('status', ['present', 'late'])->count();
            $rate = $total > 0 ? round($attended / $total * 100, 1) : null;

            return [
                'subject' => $subject,
                'sessions' => (int) $sessionCounts->get($subject->id, 0),
                'records' => $total,
                'attended' => $attended,
                'rate' => $rate,
                'target' => (int) $subject->required_attendance_percent,
            ];
        })->values();

        $studentRows = $records->groupBy('student_id')->map(function (Collection $studentRecords): array {
            /** @var AttendanceRecord|null $first */
            $first = $studentRecords->first();
            $student = $first?->student;
            $total = $studentRecords->count();
            $attended = $studentRecords->whereIn('status', ['present', 'late'])->count();
            $rate = $total > 0 ? round($attended / $total * 100, 1) : null;
            $subjectNames = $studentRecords
                ->map(fn (AttendanceRecord $record) => $record->classSession?->subject?->name)
                ->filter()->unique()->values()->implode(', ');

            return [
                'name' => $student?->user?->name ?? 'Unknown student',
                'code' => $student?->student_code ?? '—',
                'subjects' => $subjectNames ?: '—',
                'records' => $total,
                'attended' => $attended,
                'rate' => $rate,
                'status' => $rate !== null && $rate < 75 ? 'Needs attention' : 'On track',
            ];
        })->sortBy('rate')->values();

        $studentsCount = $studentRows->count();
        $atRiskCount = $studentRows->filter(fn (array $row): bool => $row['rate'] !== null && $row['rate'] < 75)->count();

        return view('reports.index', compact(
            'filters', 'subjects', 'studentsCount', 'sessionsCount', 'recordCount',
            'attendedCount', 'overallRate', 'subjectReports', 'studentRows', 'atRiskCount'
        ));
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->validatedFilters($request);
        $records = $this->recordQuery($filters, $request->user())
            ->orderByDesc('class_session_id')
            ->orderBy('student_id')
            ->get();

        $filename = 'campuspulse-attendance-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($records): void {
            $output = fopen('php://output', 'w');
            if ($output === false) {
                return;
            }
            // UTF-8 BOM helps spreadsheet apps display names correctly.
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, [
                'Session date', 'Start time', 'Subject code', 'Subject', 'Topic',
                'Student ID', 'Student name', 'Attendance status', 'Marked by', 'Marked at', 'Note',
            ]);

            foreach ($records as $record) {
                $session = $record->classSession;
                $student = $record->student;
                $row = [
                    $session?->session_date?->format('Y-m-d') ?? '',
                    $session?->starts_at ? substr((string) $session->starts_at, 0, 8) : '',
                    $session?->subject?->code ?? '',
                    $session?->subject?->name ?? '',
                    $session?->topic ?? '',
                    $student?->student_code ?? '',
                    $student?->user?->name ?? '',
                    ucfirst((string) $record->status),
                    $record->marker?->name ?? '',
                    $record->marked_at?->format('Y-m-d H:i:s') ?? '',
                    $record->note ?? '',
                ];
                fputcsv($output, array_map(static fn ($value): string => self::csvSafe((string) $value), $row));
            }
            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function validatedFilters(Request $request): array
    {
        $filters = $request->validate([
            'subject_id' => ['nullable', 'integer', 'exists:subjects,id'],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d'],
        ]);

        if (! empty($filters['date_from']) && ! empty($filters['date_to'])
            && $filters['date_to'] < $filters['date_from']) {
            throw ValidationException::withMessages([
                'date_to' => 'The to-date must be the same as or later than the from-date.',
            ]);
        }

        return $filters;
    }

    private function recordQuery(array $filters, User $user): Builder
    {
        return AttendanceRecord::query()
            ->with(['student.user', 'classSession.subject', 'marker'])
            ->whereIn('status', ['present', 'late', 'absent'])
            ->whereHas('classSession', function (Builder $query) use ($filters, $user): void {
                $this->applySessionFilters($query, $filters, $user);
            });
    }

    private function applySessionFilters(Builder $query, array $filters, User $user): void
    {
        if ($user->role === 'faculty') {
            $query->where('faculty_user_id', $user->id);
        }
        if (! empty($filters['subject_id'])) {
            $query->where('subject_id', (int) $filters['subject_id']);
        }
        if (! empty($filters['date_from'])) {
            $query->whereDate('session_date', '>=', $filters['date_from']);
        }
        if (! empty($filters['date_to'])) {
            $query->whereDate('session_date', '<=', $filters['date_to']);
        }
    }

    private static function csvSafe(string $value): string
    {
        // Reduce spreadsheet formula injection risk in exported user-controlled text.
        return preg_match('/^[\s]*[=+\-@]/u', $value) === 1 ? "'" . $value : $value;
    }
}
