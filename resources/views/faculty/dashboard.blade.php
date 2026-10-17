@extends('layouts.app')
@section('title', 'Faculty workspace')
@section('section', 'Faculty workspace')
@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">FACULTY WORKSPACE <span class="eyebrow-line"></span></div>
        <h1>Welcome, <span>{{ auth()->user()->name }}.</span></h1>
        <p class="page-subtitle">Your classes, your attendance records, and the students you support.</p>
    </div>
    <div class="heading-actions"><a class="btn btn-primary" href="{{ route('sessions.index') }}">View class sessions <span>→</span></a></div>
</div>
<div class="notice-strip"><span class="notice-spark">✦</span><div><strong>Make every class count.</strong><span>Review session records and spot attendance patterns early.</span></div><span class="notice-tag">FACULTY</span></div>
<section class="stats-grid">
    <article class="stat-card"><div class="stat-top"><span class="stat-label">Your class sessions</span><span class="stat-icon icon-green">▦</span></div><div class="stat-value">{{ number_format($sessionsCount) }}</div><div class="stat-foot"><span class="stat-note">Assigned to your account</span></div><div class="stat-mini-bar bar-green"><span style="width:70%"></span></div></article>
    <article class="stat-card"><div class="stat-top"><span class="stat-label">Students recorded</span><span class="stat-icon icon-violet">♙</span></div><div class="stat-value">{{ number_format($studentCount) }}</div><div class="stat-foot"><span class="stat-note">Across your sessions</span></div><div class="stat-mini-bar"><span style="width:78%"></span></div></article>
    <article class="stat-card"><div class="stat-top"><span class="stat-label">Attendance rate</span><span class="stat-icon icon-blue">◉</span></div><div class="stat-value">{{ $averageAttendance === null ? '—' : $averageAttendance.'%' }}</div><div class="stat-foot"><span class="stat-note">Present and late marks count as attended</span></div><div class="stat-mini-bar bar-blue"><span style="width:{{ $averageAttendance ?? 0 }}%"></span></div></article>
    <article class="stat-card"><div class="stat-top"><span class="stat-label">Your role</span><span class="stat-icon icon-amber">✓</span></div><div class="stat-value" style="font-size:21px">Faculty</div><div class="stat-foot"><span class="stat-note">Session workspace access</span></div><div class="stat-mini-bar bar-amber"><span style="width:55%"></span></div></article>
</section>
<section class="panel directory-panel">
    <div class="panel-heading"><div><h2>Your recent class sessions</h2><p>Only sessions assigned to your faculty account are shown here.</p></div><a class="text-link" href="{{ route('sessions.index') }}">Browse sessions →</a></div>
    <div class="table-wrap"><table class="data-table"><thead><tr><th>DATE</th><th>SUBJECT</th><th>TIME</th><th>ATTENDANCE RECORDS</th><th>STATUS</th></tr></thead><tbody>
    @forelse($sessions as $session)
        <tr><td>{{ $session->session_date->format('d M Y') }}</td><td><strong>{{ $session->subject?->name ?? 'Unknown subject' }}</strong></td><td>{{ substr((string) $session->starts_at, 0, 5) }}</td><td>{{ $session->attendance_records_count }}</td><td><span class="status-badge status-healthy">{{ ucfirst($session->status) }}</span></td></tr>
    @empty<tr><td colspan="5" class="empty-state">No sessions are assigned to your account yet.</td></tr>@endforelse
    </tbody></table></div>
</section>
<div class="prototype-warning"><span>ⓘ</span><p><strong>Demo mode:</strong> attendance editing is not enabled in this milestone. Use fictional sample records only.</p></div>
@endsection
