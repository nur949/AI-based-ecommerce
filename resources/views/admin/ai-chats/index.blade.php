@extends('admin.layout')
@section('title', 'AI sales chat')
@section('pretitle', 'Customers')

@section('content')
@unless (setting('ai_enabled') === '1' && \App\Services\Ai\AiModel::configured())
    <div class="alert alert-warning">
        The AI beauty advisor is switched off. Add a Gemini or OpenAI API key and switch it on in
        <a href="{{ route('admin.settings', 'ai') }}">Settings &gt; AI sales chat</a>.
    </div>
@endunless
@if ($exhausted = cache(\App\Services\Ai\GeminiClient::EXHAUSTED_AT))
    <div class="alert alert-warning">
        Gemini ran out of its free daily quota at {{ \Illuminate\Support\Carbon::parse($exhausted)->timezone('Asia/Dhaka')->format('d M Y, h:i A') }}.
        Quick answers still work; other questions get the hotline until the quota resets (midnight Pacific time, 1 or 2 PM in Dhaka).
        You can add more free models or change the provider in <a href="{{ route('admin.settings', 'ai') }}">Settings &gt; AI sales chat</a>.
    </div>
@endif

<div class="row row-cards mb-3">
    <div class="col-sm-4"><div class="card card-sm"><div class="card-body"><div class="text-secondary small">Chats today</div><div class="h2 m-0">{{ number_format($stats['today']) }}</div></div></div></div>
    <div class="col-sm-4"><div class="card card-sm"><div class="card-body"><div class="text-secondary small">Orders from chat, 30 days</div><div class="h2 m-0">{{ number_format($stats['orders']) }}</div></div></div></div>
    <div class="col-sm-4"><div class="card card-sm"><div class="card-body"><div class="text-secondary small">Chats blocked, 30 days</div><div class="h2 m-0">{{ number_format($stats['blocked']) }}</div></div></div></div>
</div>

<div class="card">
    <div class="card-body border-bottom py-3">
        <form class="d-flex flex-wrap gap-3 align-items-center" method="GET">
            <div class="input-icon" style="min-width:260px">
                <span class="input-icon-addon">{!! icon('search') !!}</span>
                <input type="text" class="form-control" name="q" value="{{ $q }}" placeholder="Search messages or IP">
            </div>
            <div class="filter-chips">
                <a href="{{ request()->fullUrlWithQuery(['status' => null]) }}" class="btn {{ $status ? '' : 'active' }}">All</a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'ordered']) }}" class="btn {{ $status === 'ordered' ? 'active' : '' }}">Ordered</a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'open']) }}" class="btn {{ $status === 'open' ? 'active' : '' }}">Open</a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'blocked']) }}" class="btn {{ $status === 'blocked' ? 'active' : '' }}">Blocked</a>
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table table-hover">
            <thead><tr><th>Chat</th><th class="text-end">Messages</th><th>Order</th><th>Status</th><th>Last message</th></tr></thead>
            <tbody>
            @forelse ($conversations as $c)
                <tr>
                    <td><a href="{{ route('admin.ai-chats.show', $c) }}" class="fw-semibold">#{{ $c->id }}</a><div class="small text-secondary">{{ $c->ip }}</div></td>
                    <td class="text-end">{{ $c->user_messages }}</td>
                    <td>@if ($c->order)<a href="{{ route('admin.orders.show', $c->order_id) }}">{{ $c->order->order_number }}</a> <span class="small text-secondary">{{ money($c->order->total) }}</span>@else<span class="text-secondary">None</span>@endif</td>
                    <td>
                        @if ($c->status === 'blocked')
                            <span class="badge bg-red-lt">Blocked</span>
                        @elseif ($c->strikes > 0)
                            <span class="badge bg-warning-lt">{{ $c->strikes }} {{ \Illuminate\Support\Str::plural('strike', $c->strikes) }}</span>
                        @else
                            <span class="badge bg-green-lt">Open</span>
                        @endif
                    </td>
                    <td class="small text-secondary">{{ $c->last_message_at ? dhaka_time($c->last_message_at) : '' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-secondary py-5">No chats yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($conversations->hasPages())
        <div class="card-footer">{{ $conversations->links() }}</div>
    @endif
</div>
@endsection
