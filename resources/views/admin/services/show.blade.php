@extends('admin.layout')

@section('title', $service->title)
@section('heading', 'Service Details')

@section('content')
<div class="panel form-grid">
    <div><strong>Title:</strong> {{ $service->title }}</div>
    <div><strong>Slug:</strong> <code>{{ $service->slug }}</code></div>
    <div><strong>Short Description:</strong> {{ $service->short_description }}</div>
    <div><strong>Icon:</strong> {{ $service->icon }}</div>
    <div><strong>Status:</strong> {{ $service->is_active ? 'Active' : 'Inactive' }} | {{ $service->is_featured ? 'Featured on Homepage' : 'Dropdown Only' }}</div>

    @if($service->image_url)
        <div>
            <strong>Image:</strong><br>
            <img src="{{ $service->image_url }}" alt="{{ $service->title }}" style="max-width:260px;border-radius:10px;margin-top:8px;">
        </div>
    @endif

    <div style="display:flex;gap:10px;margin-top:8px;">
        <a href="{{ route('admin.services.edit', $service) }}" class="btn">Edit Service</a>
        <a href="{{ route('admin.services.index') }}" class="btn outline">Back to List</a>
    </div>
</div>
@endsection
