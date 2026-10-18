@extends('layouts.app')
@section('title', 'My attendance')
@section('section', 'My attendance')
@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">YOUR LEARNING PULSE <span class="eyebrow-line"></span></div>
        <h1>Hey, <span>{{ auth()->user()->name }}.</span></h1>
        <p class="page-subtitle">Your attendance at a glance, plus a realistic plan for your next step.</p>
    </div>
    <div class="heading-actions"><span class="date-chip">{{ now()->format('D, d M Y') }}</span><a class="btn btn-secondary" href="{{ route('student.corrections.index') }}">Correction requests @if($pendingCorrectionCount>0)({{ $pendingCorrectionCount }} pending)@endif</a></div>
</div>
<div class="notice-strip"><span class="notice-spark">✦</span><div><strong>Your next class is a fresh start.</strong><span>Check each subject's attendance and use the recovery planner when you need a clear target.</span></div><span class="notice-tag">MY SPACE</span></div>
<section class="stats-grid">
    <article class="stat-card"><div class="stat-top"><span class="stat-label">Overall attendance</span><span class="stat-icon icon-green">◉</span></div><div class="stat-value">{{ $overallRate === null ? '—' : $overallRate.'%' }}</div><div class="stat-foot"><span class="stat-note">Across your recorded classes</span></div><div class="stat-mini-bar bar-green"><span style="width:{{ $overallRate ?? 0 }}%"></span></div></article>
    <article class="stat-card"><div class="stat-top"><span class="stat-label">Classes attended</span><span class="stat-icon icon-violet">✓</span></div><div class="stat-value">{{ number_format($attendedCount) }}</div><div class="stat-foot"><span class="stat-note">Present and late marks</span></div><div class="stat-mini-bar"><span style="width:72%"></span></div></article>
    <article class="stat-card"><div class="stat-top"><span class="stat-label">Recorded classes</span><span class="stat-icon icon-blue">▦</span></div><div class="stat-value">{{ number_format($countedCount) }}</div><div class="stat-foot"><span class="stat-note">Present, late, and absent</span></div><div class="stat-mini-bar bar-blue"><span style="width:80%"></span></div></article>
    <article class="stat-card"><div class="stat-top"><span class="stat-label">Subjects needing attention</span><span class="stat-icon icon-amber">⌁</span></div><div class="stat-value">{{ number_format($atRiskCount) }}</div><div class="stat-foot"><span class="stat-note">Below each subject's target</span></div><div class="stat-mini-bar bar-amber"><span style="width:{{ count($subjectRows) ? min(100, $atRiskCount / count($subjectRows) * 100) : 0 }}%"></span></div></article>
</section>
<div class="dashboard-grid">
    <section class="panel directory-panel">
        <div class="panel-heading"><div><h2>My subject attendance</h2><p>Attendance rate is calculated from your recorded marks.</p></div></div>
        <div class="table-wrap"><table class="data-table"><thead><tr><th>SUBJECT</th><th>ATTENDED</th><th>RATE</th><th>TARGET</th><th>PLAN</th></tr></thead><tbody>
        @forelse($subjectRows as $row)
            <tr><td><div><strong>{{ $row['subject']->name }}</strong><small class="muted-cell">{{ $row['subject']->code }}</small></div></td><td>{{ $row['attended'] }}/{{ $row['total'] }}</td><td><div class="attendance-cell"><strong>{{ $row['rate'] === null ? '—' : $row['rate'].'%' }}</strong><span class="progress-track"><span class="{{ $row['rate'] !== null && $row['rate'] < $row['target'] ? 'progress-risk' : '' }}" style="width:{{ $row['rate'] ?? 0 }}%"></span></span></div></td><td>{{ $row['target'] }}%</td><td>@if($row['rate'] === null)<span class="status-badge status-neutral">No records</span>@elseif($row['rate'] >= $row['target'])<span class="status-badge status-healthy">On track</span>@else<span class="status-badge status-risk">Attend next {{ $row['needed'] }}</span>@endif</td></tr>
        @empty<tr><td colspan="5" class="empty-state">No subjects are linked to your student profile yet.</td></tr>@endforelse
        </tbody></table></div>
    </section>
    <section class="panel recovery-panel">
        @php($firstSubjectRow = $subjectRows->first())
        <div class="panel-heading">
            <div><h2>Recovery planner</h2><p>Live subject data from your saved attendance records.</p></div>
            <span class="planner-icon">↗</span>
        </div>

        <div class="planner-callout">
            <span class="planner-stars">✦</span>
            <div><strong>Plan your comeback</strong><p>Choose a subject to see your real attendance and recovery target.</p></div>
        </div>

        <form class="recovery-form" data-subject-recovery-form>
            <label for="recovery-subject">Subject</label>
            <select id="recovery-subject" name="subject_id" data-recovery-subject required {{ $subjectRows->isEmpty() ? 'disabled' : '' }}>
                @forelse($subjectRows as $row)
                    <option value="{{ $row['subject']->id }}"
                        data-attended="{{ $row['attended'] }}"
                        data-total="{{ $row['total'] }}"
                        data-target="{{ $row['target'] }}"
                        data-rate="{{ $row['rate'] ?? '' }}"
                        @selected($firstSubjectRow && $firstSubjectRow['subject']->id === $row['subject']->id)>
                        {{ $row['subject']->code }} — {{ $row['subject']->name }}
                    </option>
                @empty
                    <option value="">No enrolled subjects found</option>
                @endforelse
            </select>

            <div class="recovery-count-grid">
                <div>
                    <label for="recovery-attended">Classes attended</label>
                    <input id="recovery-attended" name="attended" type="number" min="0" step="1" value="{{ $firstSubjectRow['attended'] ?? 0 }}" readonly>
                </div>
                <div>
                    <label for="recovery-total">Classes recorded</label>
                    <input id="recovery-total" name="conducted" type="number" min="0" step="1" value="{{ $firstSubjectRow['total'] ?? 0 }}" readonly>
                </div>
            </div>

            <label for="recovery-target">Required attendance (%)</label>
            <input id="recovery-target" name="target" type="number" min="1" max="99" step="1" value="{{ $firstSubjectRow['target'] ?? 75 }}" required>

            <button type="submit" class="btn btn-primary planner-submit">Calculate recovery plan <span>→</span></button>

            <div class="planner-result" data-recovery-result aria-live="polite">
                <span class="result-label">Current subject attendance</span>
                <strong data-subject-current-rate>{{ $firstSubjectRow && $firstSubjectRow['rate'] !== null ? $firstSubjectRow['rate'].'%' : '—' }}</strong>
                <span data-subject-plan-message>
                    @if(!$firstSubjectRow)
                        Link a subject to your student profile to start.
                    @elseif($firstSubjectRow['total'] === 0)
                        No attendance records for this subject yet. Check again after a class register is saved.
                    @elseif($firstSubjectRow['rate'] >= $firstSubjectRow['target'])
                        You're at or above the {{ $firstSubjectRow['target'] }}% target. Keep attending to maintain your buffer.
                    @else
                        Attend the next {{ $firstSubjectRow['needed'] }} consecutive classes to reach {{ $firstSubjectRow['target'] }}%.
                    @endif
                </span>
            </div>
        </form>

        <p class="tiny-note">Present and late marks count as attended. The estimate assumes every future class is attended; your college's official rules take precedence.</p>
    </section>
</div>
<section class="panel upcoming-sessions-panel"><div class="panel-heading"><div><h2>Upcoming classes</h2><p>Scheduled sessions from your enrolled subjects.</p></div><span class="subtle-pill">{{ $upcomingSessions->count() }} upcoming</span></div>
@if($upcomingSessions->isEmpty())<div class="empty-state">No upcoming classes are scheduled for your enrolled subjects.</div>
@else<div class="table-wrap"><table class="data-table"><thead><tr><th>DATE</th><th>SUBJECT</th><th>TIME</th><th>FACULTY</th></tr></thead><tbody>
@foreach($upcomingSessions as $session)<tr><td><strong>{{ $session->session_date->format('D, d M') }}</strong></td><td>{{ $session->subject?->name??'Unknown subject' }}</td><td>{{ substr((string)$session->starts_at,0,5) }}@if($session->ends_at)–{{ substr((string)$session->ends_at,0,5) }}@endif</td><td>{{ $session->faculty?->name??'To be assigned' }}</td></tr>@endforeach
</tbody></table></div>@endif</section>
<section class="panel directory-panel"><div class="panel-heading"><div><h2>Recent attendance history</h2><p>Your saved marks. Request a correction if a mark looks incorrect.</p></div><a class="text-link" href="{{ route('student.corrections.index') }}">My requests →</a></div>
<div class="table-wrap"><table class="data-table"><thead><tr><th>DATE</th><th>SUBJECT</th><th>STATUS</th><th>MARKED AT</th><th>ACTION</th></tr></thead><tbody>
@forelse($recentRecords as $record)<tr><td>{{ $record->classSession?->session_date?->format('d M Y')??'—' }}</td><td>{{ $record->classSession?->subject?->name??'Unknown subject' }}</td><td>{{ ucfirst($record->status) }}</td><td>{{ $record->marked_at?->format('d M, H:i')??'—' }}</td><td><a class="btn btn-secondary btn-small" href="{{ route('student.corrections.create',$record) }}">Request correction</a></td></tr>
@empty<tr><td colspan="5" class="empty-state">No attendance history available yet.</td></tr>@endforelse
</tbody></table></div></section>
<div class="prototype-warning"><span>ⓘ</span><p><strong>Demo mode:</strong> these are sample records. If you believe a mark is incorrect, contact your faculty; a formal correction workflow is planned for a later phase.</p></div>
@endsection
