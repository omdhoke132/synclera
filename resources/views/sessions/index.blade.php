@extends('layouts.app')
@section('title', 'Class sessions')
@section('section', 'Class sessions')
@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">ATTENDANCE REGISTER <span class="eyebrow-line"></span></div>
        <h1>Class sessions <span>& attendance.</span></h1>
        <p class="page-subtitle">Open a session to mark or correct each student's attendance record.</p>
    </div>
    <div class="heading-actions">
        @if(in_array(auth()->user()->role, ['admin', 'faculty'], true))
            <a class="btn btn-primary" href="{{ route('sessions.create') }}"><span>＋</span> Create session</a>
        @endif
        <span class="count-chip">{{ $sessions->total() }} total sessions</span>
    </div>
</div>

@if(session('status'))
    <div class="cp-flash cp-flash-success" role="status">✓ {{ session('status') }}</div>
@endif
@if($errors->any())
    <div class="cp-flash cp-flash-error" role="alert">Please review the form errors before saving.</div>
@endif

<div class="notice-strip"><span class="notice-spark">✓</span><div><strong>Session-first records</strong><span>Each student has one attendance record per class session. Saving updates an existing record instead of creating a duplicate.</span></div><span class="notice-tag">LIVE RECORDS</span></div>

<section class="panel directory-panel">
    <div class="panel-heading"><div><h2>Class history</h2><p>Newest class sessions appear first.</p></div><span class="subtle-pill">{{ $sessions->count() }} on this page</span></div>
    <div class="table-wrap"><table class="data-table">
        <thead><tr><th>DATE</th><th>SUBJECT</th><th>FACULTY</th><th>TIME</th><th>RECORDS</th><th>STATUS</th><th>ACTION</th></tr></thead>
        <tbody>
        @forelse($sessions as $session)
            <tr>
                <td><strong>{{ $session->session_date->format('d M Y') }}</strong></td>
                <td><div class="session-subject"><strong>{{ $session->subject?->name ?? 'Unknown subject' }}</strong><small>{{ $session->subject?->code ?? '—' }}</small></div></td>
                <td>{{ $session->faculty?->name ?? 'Unassigned' }}</td>
                <td>{{ $session->starts_at ? substr((string) $session->starts_at, 0, 5) : '—' }}</td>
                <td>{{ $session->attendance_records_count }}</td>
                <td><span class="status-badge status-healthy">{{ ucfirst($session->status) }}</span></td>
                <td><a class="btn btn-small btn-primary" href="{{ route('sessions.attendance', $session) }}">Mark attendance <span>→</span></a></td>
            </tr>
        @empty
            <tr><td colspan="7" class="empty-state">No class sessions available yet.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    <div class="pagination-wrap">{{ $sessions->links() }}</div>
</section>
<div class="prototype-warning"><span>ⓘ</span><p><strong>Prototype:</strong> Admins can manage any session. Faculty can manage only sessions assigned to their account. Use fictional sample data until the full security review is complete.</p></div>
@endsection
