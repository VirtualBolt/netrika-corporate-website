@extends('admin.layout')

@section('title', $service->exists ? 'Edit Service' : 'Add Service')
@section('heading', $service->exists ? 'Edit Service: ' . $service->title : 'Add New Service')

@section('content')
<div class="panel">
    <form action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" method="POST" enctype="multipart/form-data" class="form-grid">
        @csrf
        @if($service->exists)
            @method('PUT')
        @endif

        <div class="form-2col">
            <div class="field">
                <label>Service Title *</label>
                <input type="text" name="title" id="svcTitle" value="{{ old('title', $service->title) }}" required>
            </div>
            <div class="field">
                <label>Slug (auto-generated if empty)</label>
                <input type="text" name="slug" id="svcSlug" value="{{ old('slug', $service->slug) }}">
            </div>
        </div>

        <div class="field">
            <label>Short Description *</label>
            <textarea name="short_description" rows="2" required>{{ old('short_description', $service->short_description) }}</textarea>
        </div>

        <div class="form-2col">
            <div class="field">
                <label>Icon *</label>
                <select name="icon">
                    @foreach(['shield' => 'Shield (Cyber Security)', 'chart' => 'Chart (Risk & Compliance)', 'search' => 'Search (Forensics)', 'users' => 'Users (Training)', 'globe' => 'Globe (Global Advisory)', 'bulb' => 'Bulb (Digital)', 'rocket' => 'Rocket (Brand)', 'head' => 'Headset (Support)'] as $val => $label)
                        <option value="{{ $val }}" @selected(old('icon', $service->icon) === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label>Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $service->sort_order ?? 0) }}" min="0">
            </div>
        </div>

        <div class="field">
            <label>Service Image (JPG/PNG/WebP, max 2MB, optional)</label>
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
            @if($service->image_url)
                <div style="margin-top:8px;">
                    <img src="{{ $service->image_url }}" alt="{{ $service->title }}" style="width:90px;height:64px;object-fit:cover;border-radius:8px;border:1px solid var(--line);">
                </div>
            @endif
        </div>

        <div class="checkbox-row">
            <label><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $service->is_featured))> Show on Homepage (Featured)</label>
            <label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active ?? true))> Active</label>
        </div>

        <div style="display:flex;gap:10px;">
            <button type="submit" class="btn">{{ $service->exists ? 'Update Service' : 'Create Service' }}</button>
            <a href="{{ route('admin.services.index') }}" class="btn outline">Cancel</a>
        </div>
    </form>
</div>

<script>
document.getElementById('svcTitle')?.addEventListener('input', function () {
    const slugEl = document.getElementById('svcSlug');
    if (slugEl && !slugEl.dataset.touched) {
        slugEl.value = this.value.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
    }
});
document.getElementById('svcSlug')?.addEventListener('input', function () {
    this.dataset.touched = '1';
});
</script>
@endsection
