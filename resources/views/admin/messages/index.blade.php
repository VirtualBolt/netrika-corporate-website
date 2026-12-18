@extends('admin.layout')

@section('title', 'Messages')
@section('heading', 'Contact Submissions')

@section('content')
<div class="panel">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Subject</th>
                <th>Status</th>
                <th>Received</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($messages as $msg)
                <tr>
                    <td><strong>{{ $msg->name }}</strong></td>
                    <td>{{ $msg->email }}</td>
                    <td>{{ $msg->phone ?? '—' }}</td>
                    <td>{{ $msg->subject }}</td>
                    <td>{!! $msg->is_read ? '<span class="badge gray">Read</span>' : '<span class="badge blue">Unread</span>' !!}</td>
                    <td>{{ $msg->created_at?->format('d M Y, H:i') }}</td>
                    <td style="display:flex;gap:6px;">
                        <a href="{{ route('admin.messages.show', $msg) }}" class="btn sm outline">View</a>
                        <form action="{{ route('admin.messages.destroy', $msg) }}" method="POST" onsubmit="return confirm('Delete this message?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn sm danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align:center;color:var(--muted)">No contact submissions yet.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:16px;">{{ $messages->links() }}</div>
</div>
@endsection
