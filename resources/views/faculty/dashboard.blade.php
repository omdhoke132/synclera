@extends('layouts.app')
@section('title','Faculty workspace')
@section('section','Faculty workspace')
@section('content')
<div class="page-heading"><div><div class="eyebrow">FACULTY WORKSPACE</div><h1>Welcome, <span>{{ auth()->user()->name }}.</span></h1><p class="page-subtitle">Your teaching schedule, attendance registers and students who may need support.</p></div><div class="heading-actions"><a class="btn btn-primary" href="{{ route('sessions.create') }}">＋ Schedule a class</a><a class="btn btn-secondary" href="{{ route('corrections.index') }}">Correction requests</a></div></div>
<div class="notice-strip"><span class="notice-spark">✦</span><div><strong>Make every class count.</strong><span>Open a session to take attendance, or follow up with students below 75% in recorded marks.</span></div><span class="notice-tag">FACULTY</span></div>
<section class="stats-grid">
<article class="stat-card"><div class="stat-top"><span class="stat-label">Your class sessions</span></div><div class="stat-value">{{ number_format($sessionsCount) }}</div><div class="stat-foot"><span class="stat-note">Assigned to your account</span></div></article>
<article class="stat-card"><div class="stat-top"><span class="stat-label">Students recorded</span></div><div class="stat-value">{{ number_format($studentCount) }}</div><div class="stat-foot"><span class="stat-note">Across your sessions</span></div></article>
<article class="stat-card"><div class="stat-top"><span class="stat-label">Attendance rate</span></div><div class="stat-value">{{ $averageAttendance===null?'—':$averageAttendance.'%' }}</div><div class="stat-foot"><span class="stat-note">Present and late count as attended</span></div></article>
<article class="stat-card"><div class="stat-top"><span class="stat-label">Students to follow up</span></div><div class="stat-value">{{ $attendanceRows->count() }}</div><div class="stat-foot"><span class="stat-note">Below 75% in your registers</span></div></article>
</section>
<section class="panel upcoming-sessions-panel"><div class="panel-heading"><div><h2>Upcoming classes</h2><p>Your next scheduled sessions.</p></div><a class="text-link" href="{{ route('sessions.index') }}">All sessions →</a></div>
@if($upcomingSessions->isEmpty())<div class="empty-state">No upcoming sessions. Create a class to add it to your timetable.</div>
@else<div class="table-wrap"><table class="data-table"><thead><tr><th>DATE</th><th>SUBJECT</th><th>TIME</th><th>TOPIC</th><th>ACTION</th></tr></thead><tbody>
@foreach($upcomingSessions as $session)<tr><td>{{ $session->session_date->format('D, d M Y') }}</td><td>{{ $session->subject?->name??'Unknown subject' }}</td><td>{{ substr((string)$session->starts_at,0,5) }}@if($session->ends_at)–{{ substr((string)$session->ends_at,0,5) }}@endif</td><td>{{ $session->topic?:'—' }}</td><td><a class="btn btn-primary btn-small" href="{{ route('sessions.attendance',$session) }}">Open register</a></td></tr>@endforeach
</tbody></table></div>@endif</section>
<div class="bottom-grid"><section class="panel directory-panel"><div class="panel-heading"><div><h2>Attendance follow-up</h2><p>Students below the 75% reference target across recorded sessions.</p></div></div>
@if($attendanceRows->isEmpty())<div class="empty-state">No students currently fall below the reference threshold.</div>
@else<div class="table-wrap"><table class="data-table"><thead><tr><th>STUDENT</th><th>ATTENDED</th><th>RATE</th></tr></thead><tbody>
@foreach($attendanceRows as $row)<tr><td>{{ $row['student']->user?->name??'Unnamed student' }}<small class="table-subline">{{ $row['student']->student_code }} · Sem {{ $row['student']->semester }}</small></td><td>{{ $row['attended'] }}/{{ $row['total'] }}</td><td><span class="status-badge status-risk">{{ $row['rate'] }}%</span></td></tr>@endforeach
</tbody></table></div>@endif</section>
<section class="panel directory-panel"><div class="panel-heading"><div><h2>Recent sessions</h2><p>Latest sessions assigned to your account.</p></div></div><div class="table-wrap"><table class="data-table"><thead><tr><th>DATE</th><th>SUBJECT</th><th>RECORDS</th><th>ACTION</th></tr></thead><tbody>
@forelse($sessions as $session)<tr><td>{{ $session->session_date->format('d M Y') }}</td><td>{{ $session->subject?->name??'Unknown subject' }}</td><td>{{ $session->attendance_records_count }}</td><td><a class="btn btn-secondary btn-small" href="{{ route('sessions.attendance',$session) }}">Open register</a></td></tr>@empty<tr><td colspan="4" class="empty-state">No sessions assigned yet.</td></tr>@endforelse
</tbody></table></div></section></div>
@endsection