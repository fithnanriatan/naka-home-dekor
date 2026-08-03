<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceRequest;
use App\Models\Service;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('order_number')->paginate(15);

        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create', ['service' => null]);
    }

    public function store(ServiceRequest $request)
    {
        $validated = $request->validated();

        $galleryPaths = [];
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $file) {
                if ($file && $file->isValid() && count($galleryPaths) < 4) {
                    $galleryPaths[] = $file->store('services/gallery', 'public');
                }
            }
        }

        Service::create([
            'title' => $validated['title'],
            'category_tag' => $validated['category_tag'] ?? null,
            'subtitle' => $validated['subtitle'] ?? null,
            'description' => $validated['description'] ?? null,
            'full_description' => $validated['full_description'] ?? null,
            'material' => $validated['material'] ?? null,
            'colors' => $validated['colors'] ?? null,
            'finishing' => $validated['finishing'] ?? null,
            'warranty' => $validated['warranty'] ?? null,
            'estimation' => $validated['estimation'] ?? null,
            'image' => $request->hasFile('image') ? $request->file('image')->store('services', 'public') : null,
            'gallery_images' => $galleryPaths,
            'order_number' => $validated['order_number'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(ServiceRequest $request, Service $service)
    {
        $validated = $request->validated();
        $imagePath = $service->image;

        if ($request->hasFile('image')) {
            if ($service->image && !str_starts_with($service->image, 'http')) {
                Storage::disk('public')->delete($service->image);
            }
            $imagePath = $request->file('image')->store('services', 'public');
        } elseif ($request->boolean('image_remove')) {
            if ($service->image && !str_starts_with($service->image, 'http')) {
                Storage::disk('public')->delete($service->image);
            }
            $imagePath = null;
        }

        // Handle gallery images (max 4)
        $existingGallery = $service->gallery_images ?? [];
        if (!is_array($existingGallery)) {
            $existingGallery = [];
        }

        // Remove marked images
        if ($request->has('remove_gallery_images') && is_array($request->input('remove_gallery_images'))) {
            foreach ($request->input('remove_gallery_images') as $indexToRemove) {
                $idx = (int) $indexToRemove;
                if (isset($existingGallery[$idx])) {
                    if (!str_starts_with($existingGallery[$idx], 'http')) {
                        Storage::disk('public')->delete($existingGallery[$idx]);
                    }
                    unset($existingGallery[$idx]);
                }
            }
            $existingGallery = array_values($existingGallery);
        }

        // Upload new gallery files per slot
        if ($request->hasFile('gallery_images')) {
            $uploadedFiles = $request->file('gallery_images');
            foreach ($uploadedFiles as $slot => $file) {
                if ($file && $file->isValid()) {
                    if (isset($existingGallery[$slot]) && !str_starts_with($existingGallery[$slot], 'http')) {
                        Storage::disk('public')->delete($existingGallery[$slot]);
                    }
                    $existingGallery[$slot] = $file->store('services/gallery', 'public');
                }
            }
        }

        ksort($existingGallery);
        $galleryPaths = array_slice(array_values(array_filter($existingGallery)), 0, 4);

        $service->update([
            'title' => $validated['title'],
            'category_tag' => $validated['category_tag'] ?? null,
            'subtitle' => $validated['subtitle'] ?? null,
            'description' => $validated['description'] ?? null,
            'full_description' => $validated['full_description'] ?? null,
            'material' => $validated['material'] ?? null,
            'colors' => $validated['colors'] ?? null,
            'finishing' => $validated['finishing'] ?? null,
            'warranty' => $validated['warranty'] ?? null,
            'estimation' => $validated['estimation'] ?? null,
            'image' => $imagePath,
            'gallery_images' => $galleryPaths,
            'order_number' => $validated['order_number'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        if ($service->image && !str_starts_with($service->image, 'http')) {
            Storage::disk('public')->delete($service->image);
        }

        if (!empty($service->gallery_images) && is_array($service->gallery_images)) {
            foreach ($service->gallery_images as $gImg) {
                if ($gImg && !str_starts_with($gImg, 'http')) {
                    Storage::disk('public')->delete($gImg);
                }
            }
        }

        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil dihapus.');
    }
}