@extends('admin.layout')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <span>Total Services</span>
        <b>{{ $servicesCount }}</b>
    </div>
    <div class="stat-card">
        <span>Unread Messages</span>
        <b>{{ $unreadCount }}</b>
    </div>
    <div class="stat-card">
        <span>Total Contact Inquiries</span>
        <b>{{ $messagesCount }}</b>
    </div>
</div>

<div class="panel">
    <div class="panel-head">
        <h2>Latest Contact Submissions</h2>
        <a href="{{ route('admin.messages.index') }}" class="btn sm outline">View All</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Subject / Service</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($latestMessages as $msg)
                <tr>
                    <td><strong>{{ $msg->name }}</strong></td>
                    <td>{{ $msg->email }}</td>
                    <td>{{ $msg->subject }}</td>
                    <td>
                        @if($msg->is_read)
                            <span class="badge gray">Read</span>
                        @else
                            <span class="badge blue">Unread</span>
                        @endif
                    </td>
                    <td>{{ $msg->created_at?->format('d M Y') }}</td>
                    <td><a href="{{ route('admin.messages.show', $msg) }}" class="btn sm outline">View</a></td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center;color:var(--muted)">No contact messages yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
