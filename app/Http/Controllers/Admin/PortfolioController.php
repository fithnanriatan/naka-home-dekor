<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PortfolioRequest;
use App\Models\Portfolio;
use App\Models\PortfolioImage;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller
{
    public function index(Request $request)
    {
        $query = Portfolio::with(['project', 'coverImage'])->withCount('images')->orderBy('order_number');

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where('title', 'like', "%{$search}%");
        }

        $portfolios = $query->paginate(15)->withQueryString();

        return view('admin.portfolios.index', compact('portfolios'));
    }

    public function create(Request $request)
    {
        $prefillProject = $request->filled('project_id')
            ? Project::with('customer')->find($request->integer('project_id'))
            : null;

        return view('admin.portfolios.create', [
            'completedProjects' => $this->completedProjectsWithMedia(),
            'portfolio' => null,
            'prefillProject' => $prefillProject,
        ]);
    }

    public function store(PortfolioRequest $request)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $request) {
            $portfolio = Portfolio::create([
                'project_id' => $validated['project_id'] ?? null,
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'client_name' => $validated['client_name'] ?? null,
                'location' => $validated['location'] ?? null,
                'completed_at' => $validated['completed_at'] ?? null,
                'category' => $validated['category'] ?? null,
                'is_featured' => $request->boolean('is_featured'),
                'is_active' => $request->boolean('is_active'),
                'order_number' => $validated['order_number'] ?? 0,
            ]);

            $this->syncImages($portfolio, $request);
        });

        return redirect()
            ->route('admin.portfolios.index')
            ->with('success', 'Portofolio berhasil ditambahkan.');
    }

    public function edit(Portfolio $portfolio)
    {
        $portfolio->load('images');

        return view('admin.portfolios.edit', [
            'portfolio' => $portfolio,
            'completedProjects' => $this->completedProjectsWithMedia(),
        ]);
    }

    public function update(PortfolioRequest $request, Portfolio $portfolio)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $request, $portfolio) {
            $portfolio->update([
                'project_id' => $validated['project_id'] ?? null,
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'client_name' => $validated['client_name'] ?? null,
                'location' => $validated['location'] ?? null,
                'completed_at' => $validated['completed_at'] ?? null,
                'category' => $validated['category'] ?? null,
                'is_featured' => $request->boolean('is_featured'),
                'is_active' => $request->boolean('is_active'),
                'order_number' => $validated['order_number'] ?? 0,
            ]);

            $this->syncImages($portfolio, $request);
        });

        return redirect()
            ->route('admin.portfolios.index')
            ->with('success', 'Portofolio berhasil diperbarui.');
    }

    public function destroy(Portfolio $portfolio)
    {
        foreach ($portfolio->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $portfolio->delete();

        return redirect()
            ->route('admin.portfolios.index')
            ->with('success', 'Portofolio berhasil dihapus.');
    }

    /**
     * Sinkronkan baris-baris gambar dari form (existing yang diupdate/dihapus,
     * dan gambar baru dari upload manual atau pilihan galeri progres proyek).
     */
    private function syncImages(Portfolio $portfolio, Request $request): void
    {
        $rows = $request->input('images', []);
        $files = $request->file('images', []);
        $coverIndex = (string) $request->input('cover_index');

        $allIndexes = array_unique(array_merge(array_keys($rows), array_keys($files)));

        foreach ($allIndexes as $index) {
            $row = $rows[$index] ?? [];
            $remove = ! empty($row['remove']);
            $type = in_array($row['type'] ?? null, ['before', 'after'], true) ? $row['type'] : null;
            $isCover = (string) $index === $coverIndex;

            if (! empty($row['existing_id'])) {
                $image = $portfolio->images()->find($row['existing_id']);

                if (! $image) {
                    continue;
                }

                if ($remove) {
                    Storage::disk('public')->delete($image->image_path);
                    $image->delete();
                    continue;
                }

                $image->update([
                    'type' => $type,
                    'is_cover' => $isCover,
                    'order_number' => $index,
                ]);

                continue;
            }

            if ($remove) {
                continue;
            }

            $path = null;
            $file = $files[$index]['file'] ?? null;

            if ($file instanceof \Illuminate\Http\UploadedFile) {
                $path = $file->store('portfolios', 'public');
            } elseif (! empty($row['gallery_path'])) {
                $path = $row['gallery_path'];
            }

            if (! $path) {
                continue;
            }

            $portfolio->images()->create([
                'image_path' => $path,
                'type' => $type,
                'is_cover' => $isCover,
                'order_number' => $index,
            ]);
        }

        // Safety net: pastikan selalu ada tepat 1 cover meski cover_index yang dipilih ternyata dihapus.
        if (! $portfolio->images()->where('is_cover', true)->exists()) {
            $portfolio->images()->orderBy('order_number')->first()?->update(['is_cover' => true]);
        }
    }

    private function completedProjectsWithMedia()
    {
        return Project::where('status', Project::STATUS_COMPLETED)
            ->with(['versions' => fn ($q) => $q->orderBy('version_number'), 'versions.media'])
            ->orderBy('name')
            ->get()
            ->map(fn ($project) => [
                'id' => $project->id,
                'name' => $project->name,
                'photos' => $project->versions
                    ->flatMap(fn ($version) => $version->media->map(fn ($media) => [
                        'path' => $media->file_path,
                        'url' => Storage::url($media->file_path),
                        'version_number' => $version->version_number,
                    ]))
                    ->values(),
            ]);
    }
}