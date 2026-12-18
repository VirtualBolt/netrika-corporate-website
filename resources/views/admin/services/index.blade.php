@extends('admin.layout')

@section('title', 'Services')
@section('heading', 'Manage Services')

@section('content')
<div class="panel">
    <div class="panel-head">
        <form method="GET" action="{{ route('admin.services.index') }}" style="display:flex;gap:8px;">
            <input type="text" name="q" value="{{ $search }}" placeholder="Search services..." style="padding:7px 12px;border:1px solid var(--line);border-radius:8px;">
            <button type="submit" class="btn sm outline">Search</button>
        </form>
        <a href="{{ route('admin.services.create') }}" class="btn sm">+ Add Service</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Order</th>
                <th>Title</th>
                <th>Slug</th>
                <th>Featured</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($services as $svc)
                <tr>
                    <td>{{ $svc->sort_order }}</td>
                    <td><strong>{{ $svc->title }}</strong></td>
                    <td><code>{{ $svc->slug }}</code></td>
                    <td>{!! $svc->is_featured ? '<span class="badge blue">Featured</span>' : '<span class="badge gray">Standard</span>' !!}</td>
                    <td>{!! $svc->is_active ? '<span class="badge green">Active</span>' : '<span class="badge gray">Inactive</span>' !!}</td>
                    <td style="display:flex;gap:6px;">
                        <a href="{{ route('admin.services.show', $svc) }}" class="btn sm outline">View</a>
                        <a href="{{ route('admin.services.edit', $svc) }}" class="btn sm">Edit</a>
                        <form action="{{ route('admin.services.destroy', $svc) }}" method="POST" onsubmit="return confirm('Delete this service?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn sm danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center;color:var(--muted)">No services found.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:16px;">{{ $services->links() }}</div>
</div>
@endsection
