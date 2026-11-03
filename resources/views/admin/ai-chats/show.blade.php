@extends('admin.layout')
@section('title', 'Chat #'.$conversation->id)
@section('pretitle', 'AI sales chat')

@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Conversation</h3></div>
            <div class="card-body chat-transcript">
                @foreach ($conversation->messages as $m)
                    @if ($m->role === 'tool')
                        <details class="small text-secondary mb-2">
                            <summary>Tool: {{ $m->tool }} <span class="text-muted">{{ dhaka_time($m->created_at, 'h:i A') }}</span></summary>
                            <pre class="small mt-1 mb-0" style="white-space:pre-wrap;word-break:break-word">{{ json_encode($m->payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
                        </details>
                    @else
                        <div class="mb-3 {{ $m->role === 'user' ? 'text-end' : '' }}">
                            <div class="d-inline-block text-start px-3 py-2 rounded {{ $m->role === 'user' ? 'bg-primary text-white' : 'bg-light' }} {{ $m->flagged ? 'border border-danger' : '' }}" style="max-width:85%;white-space:pre-wrap;word-break:break-word">{{ $m->content }}</div>
                            <div class="small text-secondary mt-1">{{ $m->role === 'user' ? 'Shopper' : 'Assistant' }} &middot; {{ dhaka_time($m->created_at, 'd M, h:i A') }}@if ($m->flagged) &middot; <span class="text-danger">flagged</span>@endif</div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-body">
                <dl class="row mb-0 small">
                    <dt class="col-5">Status</dt><dd class="col-7">{{ ucfirst($conversation->status) }}@if ($conversation->flag_reason) <div class="text-danger">{{ $conversation->flag_reason }}</div>@endif</dd>
                    <dt class="col-5">Strikes</dt><dd class="col-7">{{ $conversation->strikes }}</dd>
                    <dt class="col-5">Order</dt><dd class="col-7">@if ($conversation->order)<a href="{{ route('admin.orders.show', $conversation->order_id) }}">{{ $conversation->order->order_number }}</a>@else None @endif</dd>
                    <dt class="col-5">Customer</dt><dd class="col-7">{{ $conversation->customer?->name ?? 'Guest' }}</dd>
                    <dt class="col-5">IP</dt><dd class="col-7">{{ $conversation->ip }}</dd>
                    <dt class="col-5">Device</dt><dd class="col-7" style="word-break:break-all">{{ $conversation->device_id }}</dd>
                    <dt class="col-5">Browser</dt><dd class="col-7" style="word-break:break-word">{{ \Illuminate\Support\Str::limit($conversation->user_agent, 90) }}</dd>
                    <dt class="col-5">Started</dt><dd class="col-7">{{ dhaka_time($conversation->created_at) }}</dd>
                </dl>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><h3 class="card-title">Security events for this visitor</h3></div>
            <div class="list-group list-group-flush">
                @forelse ($events as $e)
                    <div class="list-group-item small">
                        <div class="d-flex justify-content-between"><strong>{{ $e->type_label }}</strong><span class="badge {{ $e->action === 'blocked' ? 'bg-red-lt' : 'bg-secondary-lt' }}">{{ $e->action }}</span></div>
                        <div class="text-secondary" style="word-break:break-word">{{ \Illuminate\Support\Str::limit($e->detail, 120) }}</div>
                        <div class="text-muted">{{ dhaka_time($e->created_at) }}</div>
                    </div>
                @empty
                    <div class="list-group-item small text-secondary">Nothing recorded.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
