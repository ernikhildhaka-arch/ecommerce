@extends('admin.layouts.app')

@section('title', 'Support Tickets Management')

@section('content')

<div class="panel">
    <div class="panel-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
        <h3>Customer Support Tickets</h3>
        
        {{-- Search and filters --}}
        <form action="{{ route('admin.support.index') }}" method="GET" style="display: flex; gap: 10px; align-items: center;">
            <select name="status" class="form-control" onchange="this.form.submit()" style="width: auto; padding: 6px 12px; height: 38px;">
                <option value="">All Statuses</option>
                <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Open</option>
                <option value="in-progress" {{ request('status') === 'in-progress' ? 'selected' : '' }}>In Progress</option>
                <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
            </select>
            <input type="text" name="search" class="form-control" placeholder="Search sender or subject..." value="{{ request('search') }}" style="width: 220px; height: 38px;">
            <button type="submit" class="btn btn-primary btn-sm" style="height: 38px; padding: 0 15px;">
                <i class="ti ti-search"></i>
            </button>
            @if(request()->anyFilled(['status', 'search']))
                <a href="{{ route('admin.support.index') }}" class="btn btn-secondary btn-sm" style="height: 38px; display: flex; align-items: center; padding: 0 15px;">
                    Clear
                </a>
            @endif
        </form>
    </div>

    @if($tickets->count() > 0)
        <table style="margin-top: 20px; width: 100%;">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Email Address</th>
                    <th>Subject</th>
                    <th>Date Received</th>
                    <th>Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tickets as $ticket)
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 32px; height: 32px; border-radius: 50%; background: #1e4620; color: white; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700;">
                                    {{ strtoupper(substr($ticket->customer->name ?? 'C', 0, 2)) }}
                                </div>
                                <span>{{ $ticket->customer->name ?? 'Guest' }}</span>
                            </div>
                        </td>
                        <td>{{ $ticket->customer->email ?? 'N/A' }}</td>
                        <td>
                            <a href="{{ route('admin.support.show', $ticket->id) }}" style="color: var(--color-primary); text-decoration: none; font-weight: 600;">
                                {{ $ticket->subject }}
                            </a>
                        </td>
                        <td>{{ $ticket->created_at->format('M d, Y — h:i A') }}</td>
                        <td>
                            @php
                                $badgeClass = match($ticket->status) {
                                    'open' => 'badge-danger',
                                    'in-progress' => 'badge-warning',
                                    'closed' => 'badge-success',
                                    default => 'badge-secondary'
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }}">
                                {{ strtoupper(str_replace('-', ' ', $ticket->status)) }}
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: inline-flex; gap: 6px;">
                                <a href="{{ route('admin.support.show', $ticket->id) }}" class="btn btn-primary btn-sm" title="View & Reply">
                                    <i class="ti ti-eye"></i>
                                </a>
                                <form action="{{ route('admin.support.destroy', $ticket->id) }}" method="POST" onsubmit="return confirmDelete(event, 'support ticket')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination-wrapper" style="margin-top: 20px;">
            {{ $tickets->links() }}
        </div>
    @else
        <div style="text-align: center; padding: 40px; color: var(--text-muted);">
            <i class="ti ti-help-circle" style="font-size: 48px; display: block; margin-bottom: 12px; opacity: 0.5;"></i>
            No support tickets or queries found in the system.
        </div>
    @endif
</div>

@endsection
