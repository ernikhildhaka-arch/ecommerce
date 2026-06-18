@extends('admin.layouts.app')

@section('title', 'Ticket Details #' . $ticket->id)

@section('content')

<div style="margin-bottom: 20px;">
    <a href="{{ route('admin.support.index') }}" style="display: inline-flex; align-items: center; gap: 6px; color: var(--text-muted); text-decoration: none; font-size: 14px; font-weight: 600;">
        <i class="ti ti-arrow-left"></i> Back to Support Tickets
    </a>
</div>

<div class="grid-2">
    
    {{-- Ticket Message Details --}}
    <div class="panel">
        <div style="display: flex; justify-content: space-between; align-items: start; border-bottom: 1px solid var(--border); padding-bottom: 15px; margin-bottom: 20px;">
            <div>
                <h3 style="margin-bottom: 4px;">{{ $ticket->subject }}</h3>
                <p style="color: var(--text-muted); font-size: 12px; font-weight: 600;">
                    From: {{ $ticket->customer->name }} &nbsp;|&nbsp; Received: {{ $ticket->created_at->format('M d, Y — h:i A') }}
                </p>
            </div>
            @php
                $badgeClass = match($ticket->status) {
                    'open' => 'badge-danger',
                    'in-progress' => 'badge-warning',
                    'closed' => 'badge-success',
                    default => 'badge-secondary'
                };
            @endphp
            <span class="badge {{ $badgeClass }}" style="font-size: 12px; padding: 6px 12px;">
                {{ strtoupper(str_replace('-', ' ', $ticket->status)) }}
            </span>
        </div>

        <div style="background: var(--bg); border: 1px solid var(--border); border-radius: 12px; padding: 24px; font-size: 14px; line-height: 1.6; color: var(--text); white-space: pre-line; margin-bottom: 24px;">
            <strong>Ticket Description:</strong>
            {{ $ticket->message }}
        </div>

        {{-- Conversation History --}}
        <div style="margin-top: 30px; margin-bottom: 30px;">
            <h4 style="margin-bottom: 15px; border-bottom: 1px solid var(--border); padding-bottom: 8px;">Conversation History</h4>
            @if($ticket->replies->count() > 0)
                <div style="display: flex; flex-direction: column; gap: 16px;">
                    @foreach($ticket->replies as $reply)
                        @php
                            $isAdmin = $reply->sender_type === 'admin';
                        @endphp
                        <div style="align-self: {{ $isAdmin ? 'flex-end' : 'flex-start' }}; max-width: 80%; background: {{ $isAdmin ? 'rgba(30,77,43,0.1)' : '#f8faf7' }}; color: var(--text); padding: 14px 18px; border-radius: 12px; border-top-right-radius: {{ $isAdmin ? '0' : '12px' }}; border-top-left-radius: {{ !$isAdmin ? '0' : '12px' }}; border: 1px solid {{ $isAdmin ? 'var(--color-primary)' : 'var(--border)' }};">
                            <div style="font-size: 11px; color: var(--text-muted); margin-bottom: 6px; font-weight: 600;">
                                {{ $isAdmin ? 'Admin Support' : $ticket->customer->name }} &bull; {{ $reply->created_at->diffForHumans() }}
                            </div>
                            <div style="font-size: 13.5px; line-height: 1.5; white-space: pre-line;">{{ $reply->message }}</div>
                        </div>
                    @endforeach
                </div>
            @else
                <p style="color: var(--text-muted); font-size: 13px; font-style: italic;">No replies yet.</p>
            @endif
        </div>

        {{-- Post Reply Area --}}
        <div style="border-top: 1px solid var(--border); padding-top: 20px;">
            <h4 style="margin-bottom: 12px;">Post Reply</h4>
            <form action="{{ route('admin.support.reply', $ticket->id) }}" method="POST" style="display: flex; flex-direction: column; gap: 12px;">
                @csrf
                <textarea name="message" class="form-control" rows="5" placeholder="Type your response to the customer here..." required style="resize: vertical; font-family: inherit; font-size: 14px;"></textarea>
                <div style="display: flex; justify-content: flex-end;">
                    <button type="submit" class="btn btn-primary">
                        <i class="ti ti-send"></i> Send Response
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Sender info & Status Controls --}}
    <div>
        {{-- Status controls --}}
        <div class="panel" style="margin-bottom: 20px;">
            <h3>Update Ticket Status</h3>
            <form action="{{ route('admin.support.status', $ticket->id) }}" method="POST" style="margin-top: 15px; display: flex; flex-direction: column; gap: 12px;">
                @csrf
                <div class="form-group">
                    <label for="status">Ticket Status</label>
                    <select name="status" id="status" class="form-control" required>
                        <option value="open" {{ $ticket->status === 'open' ? 'selected' : '' }}>Open</option>
                        <option value="in-progress" {{ $ticket->status === 'in-progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="closed" {{ $ticket->status === 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i class="ti ti-device-floppy"></i> Update Status
                </button>
            </form>
        </div>

        {{-- Sender details panel --}}
        <div class="panel">
            <h3>Customer Details</h3>
            <div style="margin-top: 15px; display: flex; flex-direction: column; gap: 12px; font-size: 13px; font-weight: 600;">
                <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--border); padding-bottom: 8px;">
                    <span style="color: var(--text-muted);">Name</span>
                    <span style="color: var(--text);">{{ $ticket->customer->name }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--border); padding-bottom: 8px;">
                    <span style="color: var(--text-muted);">Email Address</span>
                    <span style="color: var(--text);">{{ $ticket->customer->email }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--border); padding-bottom: 8px;">
                    <span style="color: var(--text-muted);">Customer ID</span>
                    <span style="color: var(--text);">#{{ $ticket->customer_id }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; padding-bottom: 4px;">
                    <span style="color: var(--text-muted);">View Full Profile</span>
                    <span>
                        <a href="{{ route('admin.customers.show', $ticket->customer_id) }}" style="color: var(--color-primary); text-decoration: none;">
                            View Profile <i class="ti ti-chevron-right"></i>
                        </a>
                    </span>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
