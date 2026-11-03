@extends('admin.layout')
@section('title', 'Security log')
@section('pretitle', 'Security')

@section('content')
<div class="row row-cards mb-3">
    <div class="col-sm-4"><div class="card card-sm"><div class="card-body"><div class="text-secondary small">Events, last 24 hours</div><div class="h2 m-0">{{ number_format($stats['events']) }}</div></div></div></div>
    <div class="col-sm-4"><div class="card card-sm"><div class="card-body"><div class="text-secondary small">Auto blocks, last 24 hours</div><div class="h2 m-0">{{ number_format($stats['blocked']) }}</div></div></div></div>
    <div class="col-sm-4"><div class="card card-sm"><div class="card-body"><div class="text-secondary small">Active blocks</div><div class="h2 m-0"><a href="{{ route('admin.blocks.index') }}">{{ number_format($stats['active_blocks']) }}</a></div></div></div></div>
</div>

<div class="card">
    <div class="card-body border-bottom py-3">
        <form class="d-flex flex-wrap gap-3 align-items-center" method="GET">
            <div class="input-icon" style="min-width:240px">
                <span class="input-icon-addon">{!! icon('search') !!}</span>
                <input type="text" class="form-control" name="q" value="{{ $q }}" placeholder="IP, phone or device ID">
            </div>
            <select name="type" class="form-select w-auto" onchange="this.form.submit()">
                <option value="">All types</option>
                @foreach (\App\Models\SecurityEvent::TYPES as $key => $label)
                    <option value="{{ $key }}" @selected($type === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <a href="{{ route('admin.settings', 'security') }}" class="btn btn-outline-secondary ms-auto">Security settings</a>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead><tr><th>When</th><th>Type</th><th>Visitor</th><th>Detail</th><th>Action</th></tr></thead>
            <tbody>
            @forelse ($events as $e)
                <tr>
                    <td class="small text-secondary text-nowrap">{{ dhaka_time($e->created_at) }}</td>
                    <td><span class="badge {{ $e->severity === 'high' ? 'bg-red-lt' : ($e->severity === 'low' ? 'bg-secondary-lt' : 'bg-orange-lt') }}">{{ $e->type_label }}</span></td>
                    <td class="small"><div>{{ $e->ip }}</div>@if ($e->phone)<div class="text-secondary">{{ $e->phone }}</div>@endif</td>
                    <td class="small text-secondary" style="max-width:420px;word-break:break-word">{{ \Illuminate\Support\Str::limit($e->detail, 160) }}<div class="text-muted">{{ $e->path }}</div></td>
                    <td>@if ($e->action === 'blocked')<span class="badge bg-red-lt">Blocked</span>@else<span class="text-secondary small">Logged</span>@endif</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-secondary py-5">No security events. That is good news.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($events->hasPages())
        <div class="card-footer">{{ $events->links() }}</div>
    @endif
</div>
@endsection
