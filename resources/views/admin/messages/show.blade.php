@extends('admin.layout')

@section('title', 'View Message')
@section('heading', 'Contact Message #' . $message->id)

@section('content')
<div class="panel form-grid">
    <div><strong>Name:</strong> {{ $message->name }}</div>
    <div><strong>Email:</strong> {{ $message->email }}</div>
    <div><strong>Phone:</strong> {{ $message->phone ?? '—' }}</div>
    <div><strong>Service / Subject:</strong> {{ $message->subject }}</div>
    <div><strong>IP Address:</strong> {{ $message->ip_address ?? '—' }}</div>
    <div><strong>Received:</strong> {{ $message->created_at?->format('d M Y, h:i A') }}</div>
    <div>
        <strong>Message:</strong>
        <p style="margin-top:6px;padding:14px;background:#f8fafd;border:1px solid var(--line);border-radius:8px;white-space:pre-line;">{{ $message->message }}</p>
    </div>

    <div style="display:flex;gap:10px;">
        <a href="{{ route('admin.messages.index') }}" class="btn outline">← Back to Messages</a>
        <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Delete this message?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn danger">Delete Message</button>
        </form>
    </div>
</div>
@endsection
