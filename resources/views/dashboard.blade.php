@extends('layouts.app')

@section('title', 'Overview')
@section('section', 'Overview')

@section('content')

<div class="page-heading">
    <div>
        <div class="eyebrow">
            {{ strtoupper(now()->format('l')) }} MOMENTUM
            <span class="eyebrow-line"></span>
        </div>

        <h1>Good morning, <span>Synclera.</span></h1>

        <p class="page-subtitle">
            A clearer picture of attendance. A better next step for every student.
        </p>
    </div>

    <div class="heading-actions">
        <span class="date-chip">
            ◷ &nbsp; {{ now()->format('D, d M Y') }}
        </span>

        <a class="btn btn-primary" href="{{ route('sessions.index') }}">
            <span>＋</span> View class sessions
        </a>
    </div>
</div>

<div class="notice-strip">
    <span class="notice-spark">✦</span>

    <div>
        <strong>Small signals. Earlier support.</strong>
        <span>
            Use attendance patterns to identify who needs attention
            before the gap gets bigger.
        </span>
    </div>

    <span class="notice-tag">EARLY SUPPORT</span>
</div>

<section class="stats-grid" aria-label="Attendance metrics">

    <article class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Active students</span>
            <span class="stat-icon icon-violet">♙</span>
        </div>

        <div class="stat-value">{{ number_format($studentsCount) }}</div>

        <div class="stat-foot">
            <span class="stat-note">Currently enrolled</span>
        </div>

        <div class="stat-mini-bar">
            <span style="width:76%"></span>
        </div>
    </article>

    <article class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Average attendance</span>
            <span class="stat-icon icon-green">◉</span>
        </div>

        <div class="stat-value">
            {{ $averageAttendance === null ? '—' : $averageAttendance . '%' }}
        </div>

        <div class="stat-foot">
            <span class="stat-note">Across recorded attendance</span>
        </div>

        <div class="stat-mini-bar bar-green">
            <span style="width:{{ $averageAttendance ?? 0 }}%"></span>
        </div>
    </article>

    <article class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Classes this month</span>
            <span class="stat-icon icon-blue">▦</span>
        </div>

        <div class="stat-value">{{ number_format($classesThisMonth) }}</div>

        <div class="stat-foot">
            <span class="stat-note">Completed sessions</span>
        </div>

        <div class="stat-mini-bar bar-blue">
            <span style="width:64%"></span>
        </div>
    </article>

    <article class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Need attention</span>
            <span class="stat-icon icon-amber">⌁</span>
        </div>

        <div class="stat-value">{{ number_format($atRiskCount) }}</div>

        <div class="stat-foot">
            <span class="risk-text">
                <span class="risk-dot"></span>
                Below 75% attendance
            </span>
        </div>

        <div class="stat-mini-bar bar-amber">
            <span style="width:{{ $studentsCount ? min(100, $atRiskCount / $studentsCount * 100) : 0 }}%"></span>
        </div>
    </article>

</section>

<div class="dashboard-grid">

    <section class="panel trend-panel">

        <div class="panel-heading">
            <div>
                <h2>Attendance pulse</h2>
                <p>Daily attendance across recorded class sessions</p>
            </div>

            <span class="subtle-pill">Last 7 days</span>
        </div>

        @php
            $todayTrend = $weeklyTrend->last();
        @endphp

        <div class="trend-summary">

            <div>
                <span class="trend-label">Today's recorded rate</span>

                <strong>
                    {{ $todayTrend && $todayTrend['has_data']
                        ? $todayTrend['rate'] . '%'
                        : 'No sessions' }}
                </strong>
            </div>

            <div class="trend-legend">
                <span>
                    <i class="legend-dot legend-emerald"></i>
                    Attendance rate
                </span>
            </div>

        </div>

        <div
            class="bar-chart"
            role="img"
            aria-label="Attendance rate for the last seven days"
        >

            <div class="chart-grid-lines">
                <span>100%</span>
                <span>75%</span>
                <span>50%</span>
                <span>25%</span>
                <span>0%</span>
            </div>

            <div class="chart-bars">

                @foreach($weeklyTrend as $day)

                    <div class="chart-bar-col">

                        <div class="chart-bar-track">

                            <div
                                class="chart-bar {{ $loop->last ? 'chart-bar-current' : '' }}"
                                style="height:{{ $day['has_data'] ? max(4, $day['rate']) : 3 }}%"
                                title="{{ $day['has_data'] ? $day['rate'] . '%' : 'No recorded class' }}"
                            ></div>

                        </div>

                        <span class="chart-day">{{ $day['label'] }}</span>

                    </div>

                @endforeach

            </div>
        </div>

        <div class="chart-footnote">
            <span class="footnote-dot"></span>
            Only sessions with recorded attendance are included.
            Blank days have no recorded session.
        </div>

    </section>

    <section class="panel recovery-panel">

        <div class="panel-heading">
            <div>
                <h2>Recovery planner</h2>
                <p>Turn a percentage into a practical plan</p>
            </div>

            <span class="planner-icon">↗</span>
        </div>

        <div class="planner-callout">
            <span class="planner-stars">✦</span>

            <div>
                <strong>Plan your comeback</strong>
                <p>See how many classes you need to attend in a row.</p>
            </div>
        </div>

        <form class="recovery-form" data-recovery-form>

            <label for="attended">Classes attended</label>
            <input
                id="attended"
                name="attended"
                type="number"
                min="0"
                step="1"
                value="18"
                required
            >

            <label for="conducted">Total classes conducted</label>
            <input
                id="conducted"
                name="conducted"
                type="number"
                min="1"
                step="1"
                value="28"
                required
            >

            <label for="target">Required attendance</label>
            <select id="target" name="target">
                <option value="75" selected>75% — default target</option>
                <option value="70">70%</option>
                <option value="80">80%</option>
                <option value="85">85%</option>
                <option value="90">90%</option>
            </select>

            <button type="submit" class="btn btn-primary planner-submit">
                Calculate recovery plan <span>→</span>
            </button>

            <div class="planner-result" data-recovery-result aria-live="polite">

                <span class="result-label">Your current attendance</span>

                <strong data-current-rate>64.3%</strong>

                <span data-plan-message>
                    Attend the next 12 classes to reach 75%.
                </span>

            </div>

        </form>

        <p class="tiny-note">
            Assumes every upcoming class is attended and the target policy
            applies to this subject.
        </p>

    </section>

</div>

<div class="bottom-grid">

    <section class="panel at-risk-panel">

        <div class="panel-heading">
            <div>
                <h2>Students to check in with</h2>
                <p>Lowest attendance first · sample risk threshold 75%</p>
            </div>

            <a class="text-link" href="{{ route('students.index') }}">
                View all students <span>→</span>
            </a>
        </div>

        <div class="table-wrap">

            <table class="data-table">

                <thead>
                    <tr>
                        <th>STUDENT</th>
                        <th>STUDENT ID</th>
                        <th>ATTENDANCE</th>
                        <th>STATUS</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($atRiskStudents as $student)

                        <tr>

                            <td>
                                <div class="person-cell">

                                    <span class="person-avatar avatar-{{ $loop->index % 4 }}">
                                        {{ $student->user
                                            ? collect(explode(' ', $student->user->name))
                                                ->map(fn($part) => mb_substr($part, 0, 1))
                                                ->take(2)
                                                ->implode('')
                                            : 'ST' }}
                                    </span>

                                    <span>
                                        <strong>
                                            {{ $student->user?->name ?? 'Unnamed student' }}
                                        </strong>

                                        <small>
                                            {{ $student->department }} · Sem {{ $student->semester }}
                                        </small>
                                    </span>

                                </div>
                            </td>

                            <td class="muted-cell">{{ $student->student_code }}</td>

                            <td>
                                <div class="attendance-cell">

                                    <strong>{{ $student->attendance_percent }}%</strong>

                                    <span class="progress-track">
                                        <span style="width:{{ $student->attendance_percent }}%"></span>
                                    </span>

                                </div>
                            </td>

                            <td>
                                <span class="status-badge status-risk">
                                    Needs support
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="empty-state">
                                No at-risk records yet. Add class sessions and
                                attendance to populate this list.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

    <section class="panel recent-panel">

        <div class="panel-heading">
            <div>
                <h2>Recent sessions</h2>
                <p>Latest completed classes</p>
            </div>

            <a
                class="icon-link"
                href="{{ route('sessions.index') }}"
                aria-label="View all sessions"
            >↗</a>
        </div>

        <div class="session-list">

            @forelse($recentSessions as $session)

                <div class="session-row">

                    <div class="session-date">
                        <strong>{{ $session->session_date->format('d') }}</strong>
                        <span>{{ $session->session_date->format('M') }}</span>
                    </div>

                    <div class="session-info">

                        <strong>
                            {{ $session->subject?->name ?? 'Unknown subject' }}
                        </strong>

                        <span>
                            {{ $session->starts_at
                                ? substr((string) $session->starts_at, 0, 5)
                                : 'Time not set' }}
                            ·
                            {{ $session->faculty?->name ?? 'Faculty unassigned' }}
                        </span>

                    </div>

                    <span class="session-attendance">
                        {{ $session->attendance_records_count }}
                        <small>records</small>
                    </span>

                </div>

            @empty

                <div class="empty-state">
                    No classes yet. Seed demo data or add sessions in a later phase.
                </div>

            @endforelse

        </div>

        <a class="panel-bottom-link" href="{{ route('sessions.index') }}">
            Explore class history <span>→</span>
        </a>

    </section>

</div>

<div class="prototype-warning">

    <span>ⓘ</span>

    <p>
        <strong>Prototype notice:</strong>
        this first milestone uses local sample records and does not yet
        include login permissions or attendance editing. Do not enter
        real student data.
    </p>

</div>

@endsection

@extends('layouts.app')
@section('title', 'Overview')
@section('section', 'Overview')
@section('content')
<div class="page-heading"><div><div class="eyebrow">MONDAY MOMENTUM <span class="eyebrow-line"></span></div><h1>Good morning, <span>Synclera.</span></h1><p class="page-subtitle">A clearer picture of attendance. A better next step for every student.</p></div><div class="heading-actions"><span class="date-chip">◷ &nbsp; {{ now()->format('D, d M Y') }}</span><a class="btn btn-primary" href="{{ route('sessions.index') }}"><span>＋</span> View class sessions</a><a class="btn btn-primary" href="https://drive.google.com/file/d/1JHz7e1kIQsVrQsearZWlHEHpydXd8fnW/view?usp=sharing" target="_blank" rel="noopener noreferrer" aria-label="Open the Synclera project report in a new tab"><span>↗</span> Project Report</a></div></div>
<div class="notice-strip"><span class="notice-spark">✦</span><div><strong>Small signals. Earlier support.</strong><span>Use attendance patterns to identify who needs attention before the gap gets bigger.</span></div><span class="notice-tag">EARLY SUPPORT</span></div>
<section class="stats-grid" aria-label="Attendance metrics">
    <article class="stat-card"><div class="stat-top"><span class="stat-label">Active students</span><span class="stat-icon icon-violet">♙</span></div><div class="stat-value">{{ number_format($studentsCount) }}</div><div class="stat-foot"><span class="stat-note">Currently enrolled</span></div><div class="stat-mini-bar"><span style="width:76%"></span></div></article>
    <article class="stat-card"><div class="stat-top"><span class="stat-label">Average attendance</span><span class="stat-icon icon-green">◉</span></div><div class="stat-value">{{ $averageAttendance === null ? '—' : $averageAttendance.'%' }}</div><div class="stat-foot"><span class="stat-note">Across recorded attendance</span></div><div class="stat-mini-bar bar-green"><span style="width:{{ $averageAttendance ?? 0 }}%"></span></div></article>
    <article class="stat-card"><div class="stat-top"><span class="stat-label">Classes this month</span><span class="stat-icon icon-blue">▦</span></div><div class="stat-value">{{ number_format($classesThisMonth) }}</div><div class="stat-foot"><span class="stat-note">Completed sessions</span></div><div class="stat-mini-bar bar-blue"><span style="width:64%"></span></div></article>
    <article class="stat-card"><div class="stat-top"><span class="stat-label">Need attention</span><span class="stat-icon icon-amber">⌁</span></div><div class="stat-value">{{ number_format($atRiskCount) }}</div><div class="stat-foot"><span class="risk-text"><span class="risk-dot"></span> Below 75% attendance</span></div><div class="stat-mini-bar bar-amber"><span style="width:{{ $studentsCount ? min(100, $atRiskCount / $studentsCount * 100) : 0 }}%"></span></div></article>
</section>
<div class="dashboard-grid">
    <section class="panel trend-panel"><div class="panel-heading"><div><h2>Attendance pulse</h2><p>Daily attendance across recorded class sessions</p></div><span class="subtle-pill">Last 7 days</span></div><div class="trend-summary"><div><span class="trend-label">Today’s recorded rate</span><strong>{{ optional($weeklyTrend->last())['has_data'] ?? false ? $weeklyTrend->last()['rate'].'%' : 'No sessions' }}</strong></div><div class="trend-legend"><span><i class="legend-dot legend-emerald"></i>Attendance rate</span></div></div><div class="bar-chart" role="img" aria-label="Attendance rate for the last seven days"><div class="chart-grid-lines"><span>100%</span><span>75%</span><span>50%</span><span>25%</span><span>0%</span></div><div class="chart-bars">@foreach($weeklyTrend as $day)<div class="chart-bar-col"><div class="chart-bar-track"><div class="chart-bar {{ $loop->last ? 'chart-bar-current' : '' }}" style="height:{{ $day['has_data'] ? max(4, $day['rate']) : 3 }}%" title="{{ $day['has_data'] ? $day['rate'].'%' : 'No recorded class' }}"></div></div><span class="chart-day">{{ $day['label'] }}</span></div>@endforeach</div></div><div class="chart-footnote"><span class="footnote-dot"></span>Only sessions with recorded attendance are included. Blank days have no recorded session.</div></section>
    <section class="panel recovery-panel"><div class="panel-heading"><div><h2>Recovery planner</h2><p>Turn a percentage into a practical plan</p></div><span class="planner-icon">↗</span></div><div class="planner-callout"><span class="planner-stars">✦</span><div><strong>Plan your comeback</strong><p>See how many classes you need to attend in a row.</p></div></div><form class="recovery-form" data-recovery-form><label for="attended">Classes attended</label><input id="attended" name="attended" type="number" min="0" step="1" value="18" required><label for="conducted">Total classes conducted</label><input id="conducted" name="conducted" type="number" min="1" step="1" value="28" required><label for="target">Required attendance</label><select id="target" name="target"><option value="75" selected>75% — default target</option><option value="70">70%</option><option value="80">80%</option><option value="85">85%</option><option value="90">90%</option></select><button type="submit" class="btn btn-primary planner-submit">Calculate recovery plan <span>→</span></button><div class="planner-result" data-recovery-result aria-live="polite"><span class="result-label">Your current attendance</span><strong data-current-rate>64.3%</strong><span data-plan-message>Attend the next 12 classes to reach 75%.</span></div></form><p class="tiny-note">Assumes every upcoming class is attended and the target policy applies to this subject.</p></section>
</div>
<div class="bottom-grid"><section class="panel at-risk-panel"><div class="panel-heading"><div><h2>Students to check in with</h2><p>Lowest attendance first · sample risk threshold 75%</p></div><a class="text-link" href="{{ route('students.index') }}">View all students <span>→</span></a></div><div class="table-wrap"><table class="data-table"><thead><tr><th>STUDENT</th><th>STUDENT ID</th><th>ATTENDANCE</th><th>STATUS</th></tr></thead><tbody>@forelse($atRiskStudents as $student)<tr><td><div class="person-cell"><span class="person-avatar avatar-{{ $loop->index % 4 }}">{{ $student->user ? collect(explode(' ', $student->user->name))->map(fn($part)=>mb_substr($part,0,1))->take(2)->implode('') : 'ST' }}</span><span><strong>{{ $student->user?->name ?? 'Unnamed student' }}</strong><small>{{ $student->department }} · Sem {{ $student->semester }}</small></span></div></td><td class="muted-cell">{{ $student->student_code }}</td><td><div class="attendance-cell"><strong>{{ $student->attendance_percent }}%</strong><span class="progress-track"><span style="width:{{ $student->attendance_percent }}%"></span></span></div></td><td><span class="status-badge status-risk">Needs support</span></td></tr>@empty<tr><td colspan="4" class="empty-state">No at-risk records yet. Add class sessions and attendance to populate this list.</td></tr>@endforelse</tbody></table></div></section>
<section class="panel recent-panel"><div class="panel-heading"><div><h2>Recent sessions</h2><p>Latest completed classes</p></div><a class="icon-link" href="{{ route('sessions.index') }}" aria-label="View all sessions">↗</a></div><div class="session-list">@forelse($recentSessions as $session)<div class="session-row"><div class="session-date"><strong>{{ $session->session_date->format('d') }}</strong><span>{{ $session->session_date->format('M') }}</span></div><div class="session-info"><strong>{{ $session->subject?->name ?? 'Unknown subject' }}</strong><span>{{ $session->starts_at ? substr((string)$session->starts_at,0,5) : 'Time not set' }} · {{ $session->faculty?->name ?? 'Faculty unassigned' }}</span></div><span class="session-attendance">{{ $session->attendance_records_count }} <small>records</small></span></div>@empty<div class="empty-state">No classes yet. Seed demo data or add sessions in a later phase.</div>@endforelse</div><a class="panel-bottom-link" href="{{ route('sessions.index') }}">Explore class history <span>→</span></a></section></div>
<div class="prototype-warning"><span>ⓘ</span><p><strong>Prototype notice:</strong> this first milestone uses local sample records and does not yet include login permissions or attendance editing. Do not enter real student data.</p></div>
@endsection
