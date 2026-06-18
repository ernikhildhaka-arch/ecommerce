@extends('admin.layouts.app')

@section('title', 'Customers Management')

@section('content')

<div class="panel">
    <div class="panel-header">
        <h3>Customers</h3>
    </div>

    @if($users->count() > 0)
        <table style="margin-top: 20px;">
            <thead>
                <tr>
                    <th>Avatar</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Join Date</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>
                            <div style="width: 40px; height: 40px; border-radius: 50%; background-color: var(--color-primary-rgb) ? 'rgba(30,77,43,0.1)' : '#e2e8e3'; color: var(--color-primary); display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 14px;">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                        </td>
                        <td style="font-weight: 600;">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->created_at->format('M d, Y') }}</td>
                        <td style="text-align: right; display: flex; justify-content: flex-end; gap: 6px;">
                            <a href="{{ route('admin.customers.show', $user->id) }}" class="btn btn-primary btn-sm" title="View Details">
                                <i class="ti ti-eye"></i>
                            </a>
                            <form action="{{ route('admin.customers.destroy', $user->id) }}" method="POST" onsubmit="return confirmDelete(event, 'customer')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Remove Customer">
                                    <i class="ti ti-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination-wrapper">
            {{ $users->links() }}
        </div>
    @else
        <p style="color: var(--text-muted); font-size: 14px; margin-top: 15px;">No customers found in database.</p>
    @endif
</div>

@endsection