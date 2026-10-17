@extends('layouts.app')
@section('title', 'Mark attendance')
@section('section', 'Mark attendance')
@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">SESSION REGISTER <span class="eyebrow-line"></span></div>
        <h1>Mark attendance <span>& roll call.</span></h1>
        <p class="page-subtitle">Choose one status for every enrolled student, then save the register.</p>
    </div>
    <div class="heading-actions"><a class="btn btn-secondary" href="{{ route('sessions.index') }}">← Back to sessions</a></div>
</div>

@if(session('status'))
    <div class="cp-flash cp-flash-success" role="status">✓ {{ session('status') }}</div>
@endif
@if($errors->any())
    <div class="cp-flash cp-flash-error" role="alert">
        <strong>Attendance wasn't saved.</strong>
        <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<section class="panel session-detail-card">
    <div class="session-detail-main">
        <span class="stat-icon icon-green">▦</span>
        <div>
            <span class="detail-kicker">{{ $session->subject?->code ?? 'SUBJECT' }} · {{ $session->subject?->department ?? 'BCA' }}</span>
            <h2>{{ $session->subject?->name ?? 'Unknown subject' }}</h2>
            <p>{{ $session->topic ?: 'Class session' }}</p>
        </div>
    </div>
    <div class="session-detail-meta">
        <div><span>Date</span><strong>{{ $session->session_date->format('D, d M Y') }}</strong></div>
        <div><span>Time</span><strong>{{ substr((string) $session->starts_at, 0, 5) }}@if($session->ends_at) – {{ substr((string) $session->ends_at, 0, 5) }}@endif</strong></div>
        <div><span>Faculty</span><strong>{{ $session->faculty?->name ?? 'Unassigned' }}</strong></div>
        <div><span>Enrolled students</span><strong>{{ $students->count() }}</strong></div>
    </div>
</section>

<section class="panel attendance-register-panel">
    <div class="panel-heading register-heading">
        <div><h2>Student register</h2><p>Existing attendance marks are preselected. Saving changes updates the original record.</p></div>
        <button type="button" class="btn btn-secondary" data-attendance-mark-all="present">Set all Present</button>
    </div>

    @if($students->isEmpty())
        <div class="empty-state">No students are enrolled in this subject. Enroll students before taking attendance.</div>
    @else
        <form method="POST" action="{{ route('sessions.attendance.update', $session) }}" class="attendance-form">
            @csrf
            @method('PUT')
            <div class="table-wrap">
                <table class="data-table attendance-table">
                    <thead><tr><th>#</th><th>STUDENT</th><th>STUDENT ID</th><th>PREVIOUS MARK</th><th>SET STATUS</th></tr></thead>
                    <tbody>
                    @foreach($students as $student)
                        @php $record = $recordsByStudent->get($student->id); @endphp
                        <tr>
                            <td class="muted-cell">{{ $loop->iteration }}</td>
                            <td><div class="person-cell"><span class="person-avatar avatar-{{ $loop->index % 4 }}">{{ $student->user ? collect(explode(' ', $student->user->name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('') : 'ST' }}</span><span><strong>{{ $student->user?->name ?? 'Unnamed student' }}</strong><small>{{ $student->department }} · Sem {{ $student->semester }} · Section {{ $student->section }}</small></span></div></td>
                            <td class="muted-cell">{{ $student->student_code }}</td>
                            <td>
                                @if($record)
                                    <span class="status-badge {{ in_array($record->status, ['present', 'late'], true) ? 'status-healthy' : 'status-risk' }}">{{ ucfirst($record->status) }}</span>
                                @else
                                    <span class="status-badge status-neutral">Not marked</span>
                                @endif
                            </td>
                            <td><select class="attendance-status-select" name="attendance[{{ $student->id }}]" aria-label="Attendance status for {{ $student->user?->name ?? $student->student_code }}" required>
                                <option value="" disabled {{ !$record ? 'selected' : '' }}>Choose status</option>
                                <option value="present" {{ $record?->status === 'present' ? 'selected' : '' }}>Present</option>
                                <option value="late" {{ $record?->status === 'late' ? 'selected' : '' }}>Late</option>
                                <option value="absent" {{ $record?->status === 'absent' ? 'selected' : '' }}>Absent</option>
                            </select></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="attendance-form-footer">
                <p><strong>{{ $students->count() }} students</strong><span>All students must have a status before saving.</span></p>
                <button type="submit" class="btn btn-primary attendance-save-btn">Save attendance <span>→</span></button>
            </div>
        </form>
    @endif
</section>
<div class="prototype-warning"><span>ⓘ</span><p>Every change records the signed-in user and time. Present and Late count as attended; Absent does not. Only the assigned faculty member or an admin may save this register.</p></div>
@endsection
