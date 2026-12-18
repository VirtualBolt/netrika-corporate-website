<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function __construct(private readonly ImageService $imageService)
    {
    }

    public function index(Request $request): View
    {
        $query = Service::ordered();

        if ($search = trim((string) $request->query('q'))) {
            $query->where('title', 'like', "%{$search}%");
        }

        return view('admin.services.index', [
            'services' => $query->paginate(10)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.services.form', [
            'service' => new Service(['is_active' => true, 'is_featured' => true, 'icon' => 'shield', 'sort_order' => 0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateService($request);

        if ($request->hasFile('image')) {
            $data['image'] = $this->imageService->storeServiceImage($request->file('image'));
        }

        Service::create($data);

        return redirect()->route('admin.services.index')->with('status', 'Service created successfully!');
    }

    public function show(Service $service): View
    {
        return view('admin.services.show', ['service' => $service]);
    }

    public function edit(Service $service): View
    {
        return view('admin.services.form', ['service' => $service]);
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $data = $this->validateService($request, $service);

        if ($request->hasFile('image')) {
            $data['image'] = $this->imageService->storeServiceImage($request->file('image'), $service->image);
        }

        $service->update($data);

        return redirect()->route('admin.services.index')->with('status', 'Service updated successfully!');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $this->imageService->delete($service->image);
        $service->delete();

        return redirect()->route('admin.services.index')->with('status', 'Service deleted.');
    }

    private function validateService(Request $request, ?Service $service = null): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'slug' => [
                'nullable',
                'string',
                'max:160',
                Rule::unique('services', 'slug')->ignore($service?->id),
            ],
            'short_description' => ['required', 'string', 'max:500'],
            'icon' => ['required', 'string', Rule::in(['shield', 'chart', 'search', 'users', 'globe', 'bulb', 'rocket', 'head'])],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $slugSource = ! empty($validated['slug']) ? $validated['slug'] : $validated['title'];
        $slug = Str::slug($slugSource);

        if (! $service && Service::where('slug', $slug)->exists()) {
            $slug .= '-' . Str::lower(Str::random(4));
        }

        return [
            'title' => $validated['title'],
            'slug' => $slug,
            'short_description' => $validated['short_description'],
            'icon' => $validated['icon'],
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ];
    }
}
