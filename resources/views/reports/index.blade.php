@extends('layouts.app')
@section('title', 'Reports & insights')
@section('section', 'Reports & insights')
@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">CLEAR SIGNALS <span class="eyebrow-line"></span></div>
        <h1>Reports <span>&amp; insights.</span></h1>
        <p class="page-subtitle">Explore saved attendance marks by subject and date, then export the same filtered records.</p>
    </div>
</div>

@if($errors->any())
    <div class="cp-flash cp-flash-error" role="alert">
        <strong>Check the report filters.</strong>
        <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<section class="panel report-filter-panel">
    <div class="panel-heading">
        <div><h2>Filter report</h2><p>All summary cards, subject rates, student rows, and CSV exports use these filters.</p></div>
        <a class="btn btn-secondary" href="{{ route('reports.index') }}">Reset</a>
    </div>
    <form method="GET" action="{{ route('reports.index') }}" class="report-filter-form">
        <div class="report-filter-field">
            <label for="report-subject">Subject</label>
            <select id="report-subject" name="subject_id">
                <option value="">All available subjects</option>
                @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}" @selected((string)($filters['subject_id'] ?? '') === (string)$subject->id)>{{ $subject->code }} — {{ $subject->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="report-filter-field">
            <label for="report-from">From date</label>
            <input id="report-from" type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}">
        </div>
        <div class="report-filter-field">
            <label for="report-to">To date</label>
            <input id="report-to" type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}">
        </div>
        <div class="report-filter-actions">
            <button class="btn btn-primary" type="submit">Apply filters <span>→</span></button>
            <a class="btn btn-secondary" href="{{ route('reports.export', request()->query()) }}">Download CSV ↓</a>
        </div>
    </form>
</section>

<section class="stats-grid report-stats">
    <article class="stat-card"><div class="stat-top"><span class="stat-label">Students with marks</span><span class="stat-icon icon-violet">♙</span></div><div class="stat-value">{{ number_format($studentsCount) }}</div><div class="stat-foot"><span class="stat-note">In the selected report scope</span></div></article>
    <article class="stat-card"><div class="stat-top"><span class="stat-label">Class sessions</span><span class="stat-icon icon-blue">▦</span></div><div class="stat-value">{{ number_format($sessionsCount) }}</div><div class="stat-foot"><span class="stat-note">Matching the current filters</span></div></article>
    <article class="stat-card"><div class="stat-top"><span class="stat-label">Recorded marks</span><span class="stat-icon icon-green">✓</span></div><div class="stat-value">{{ number_format($recordCount) }}</div><div class="stat-foot"><span class="stat-note">Present, late, or absent</span></div></article>
    <article class="stat-card"><div class="stat-top"><span class="stat-label">Overall attendance</span><span class="stat-icon icon-amber">◉</span></div><div class="stat-value">{{ $overallRate === null ? '—' : $overallRate . '%' }}</div><div class="stat-foot"><span class="stat-note">Present + late / all counted marks</span></div></article>
</section>

<section class="panel directory-panel report-subject-panel">
    <div class="panel-heading"><div><h2>Subject performance</h2><p>Attendance is calculated from the same saved records used in the student planner.</p></div><span class="subtle-pill">Live records</span></div>
    <div class="table-wrap">
        <table class="data-table report-table">
            <thead><tr><th>SUBJECT</th><th>SESSIONS</th><th>MARKS</th><th>ATTENDANCE</th><th>TARGET</th><th>STATUS</th></tr></thead>
            <tbody>
            @forelse($subjectReports as $report)
                <tr>
                    <td><div class="report-subject-name"><strong>{{ $report['subject']->name }}</strong><small>{{ $report['subject']->code }}</small></div></td>
                    <td>{{ number_format($report['sessions']) }}</td>
                    <td>{{ number_format($report['records']) }}</td>
                    <td>
                        @if($report['rate'] === null)
                            <span class="report-muted">No marks</span>
                        @else
                            <div class="report-rate-cell"><strong>{{ $report['rate'] }}%</strong><span class="report-rate-track"><span style="width:{{ min(100, $report['rate']) }}%;background:{{ $report['rate'] < $report['target'] ? '#e56772' : '#159467' }}"></span></span></div>
                        @endif
                    </td>
                    <td>{{ $report['target'] }}%</td>
                    <td>
                        @if($report['rate'] === null)
                            <span class="status-badge">No data</span>
                        @elseif($report['rate'] < $report['target'])
                            <span class="status-badge status-risk">Needs attention</span>
                        @else
                            <span class="status-badge status-good">On track</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty-state">No subjects are available for this account.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>

<section class="panel directory-panel report-student-panel">
    <div class="panel-heading"><div><h2>Student attendance summary</h2><p>Students are ordered from the lowest attendance rate upward. The warning label uses a 75% review threshold.</p></div><span class="subtle-pill">{{ $atRiskCount }} need attention</span></div>
    <div class="table-wrap">
        <table class="data-table report-table">
            <thead><tr><th>STUDENT</th><th>SUBJECTS IN SCOPE</th><th>MARKS</th><th>ATTENDANCE</th><th>STATUS</th></tr></thead>
            <tbody>
            @forelse($studentRows as $row)
                <tr>
                    <td><div class="report-subject-name"><strong>{{ $row['name'] }}</strong><small>{{ $row['code'] }}</small></div></td>
                    <td class="report-subjects-cell">{{ $row['subjects'] }}</td>
                    <td>{{ $row['records'] }}</td>
                    <td><div class="report-rate-cell"><strong>{{ $row['rate'] }}%</strong><span class="report-rate-track"><span style="width:{{ min(100, $row['rate']) }}%;background:{{ $row['rate'] < 75 ? '#e56772' : '#159467' }}"></span></span></div></td>
                    <td>@if($row['rate'] < 75)<span class="status-badge status-risk">Needs attention</span>@else<span class="status-badge status-good">On track</span>@endif</td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty-state">No attendance marks match these filters. Try a wider date range or another subject.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>

<div class="prototype-warning"><span>ⓘ</span><p><strong>Calculation note:</strong> present and late count as attended; absent counts as not attended. Records without one of these statuses are excluded. The 75% student warning is a review aid; each subject's displayed target follows its configured policy.</p></div>
@endsection
