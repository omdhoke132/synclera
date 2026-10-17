@extends('layouts.app')
@section('title', 'Administrator access')
@section('section', 'Administrator access')
@section('content')
<div class="page-heading">
    <div><div class="eyebrow">SYNCLERA · ACCESS CONTROL <span class="eyebrow-line"></span></div><h1>Administrator <span>access.</span></h1><p class="page-subtitle">Add trusted administrators and manage access without changing existing academic records.</p></div>
    <div class="heading-actions"><a class="btn btn-primary" href="{{ route('admin.administrators.create') }}"><span>＋</span> Add administrator</a></div>
</div>
@if(session('success'))<div class="cp-flash cp-flash-success" role="status">{{ session('success') }}</div>@endif
@if(session('error'))<div class="cp-flash cp-flash-error" role="alert">{{ session('error') }}</div>@endif
@if($errors->any())<div class="cp-flash cp-flash-error" role="alert"><strong>Please review the issue.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<section class="faculty-metrics-grid" aria-label="Administrator account summary">
    <article class="faculty-metric-card"><span class="faculty-metric-icon faculty-metric-blue">♙</span><span class="faculty-metric-label">Total administrators</span><strong>{{ number_format($totalCount) }}</strong><small>All accounts</small></article>
    <article class="faculty-metric-card"><span class="faculty-metric-icon faculty-metric-green">✓</span><span class="faculty-metric-label">Active</span><strong>{{ number_format($activeCount) }}</strong><small>Can sign in</small></article>
    <article class="faculty-metric-card"><span class="faculty-metric-icon faculty-metric-amber">⊘</span><span class="faculty-metric-label">Inactive</span><strong>{{ number_format($inactiveCount) }}</strong><small>Access disabled</small></article>
</section>
<section class="panel faculty-table-panel">
    <div class="panel-heading faculty-toolbar"><div><h2>Admin directory</h2><p>Only an authenticated administrator can manage this list.</p></div>
        <form class="faculty-search-form" action="{{ route('admin.administrators.index') }}" method="get"><input type="search" name="q" value="{{ $search }}" placeholder="Search name or email" aria-label="Search administrators"><select name="status" aria-label="Account status"><option value="all" @selected($status === 'all')>All accounts</option><option value="active" @selected($status === 'active')>Active</option><option value="inactive" @selected($status === 'inactive')>Inactive</option></select><button class="btn btn-secondary" type="submit">Filter</button></form>
    </div>
    <div class="table-wrap"><table class="data-table faculty-table"><thead><tr><th>ADMINISTRATOR</th><th>ACCESS</th><th>STATUS</th><th>ACTIONS</th></tr></thead><tbody>
    @forelse($admins as $administrator)
        <tr><td><div class="faculty-person-cell"><span class="faculty-avatar">{{ collect(explode(' ', $administrator->name))->map(fn($part) => mb_substr($part,0,1))->take(2)->implode('') }}</span><span><strong>{{ $administrator->name }} @if((int)$administrator->id === (int)auth()->id())<small>(You)</small>@endif</strong><small>{{ $administrator->email }}</small></span></div></td>
        <td><span class="subject-code-pill">Administrator</span></td>
        <td><span class="faculty-status {{ $administrator->is_active ? 'faculty-status-active' : 'faculty-status-inactive' }}"><i></i>{{ $administrator->is_active ? 'Active' : 'Inactive' }}</span></td>
        <td><div class="faculty-row-actions"><a class="btn btn-secondary btn-small" href="{{ route('admin.administrators.edit', $administrator) }}">Edit / reset password</a>
            @if((int)$administrator->id !== (int)auth()->id())<form method="post" action="{{ route('admin.administrators.status', $administrator) }}" onsubmit="return confirm('Are you sure you want to {{ $administrator->is_active ? 'deactivate' : 'reactivate' }} this administrator?');">@csrf @method('PATCH')<button class="btn btn-small {{ $administrator->is_active ? 'btn-warning-soft' : 'btn-secondary' }}" type="submit">{{ $administrator->is_active ? 'Deactivate' : 'Reactivate' }}</button></form>@endif
        </div></td></tr>
    @empty <tr><td colspan="4" class="empty-state">No administrators match this filter.</td></tr>@endforelse
    </tbody></table></div><div class="pagination-wrap">{{ $admins->links() }}</div>
</section>
<div class="faculty-tip"><span class="faculty-tip-icon">ⓘ</span><p><strong>Access safety:</strong> Use administrator privileges only for trusted staff. You cannot deactivate your own account or the last active administrator. Existing class and attendance records are retained.</p></div>
@endsection
