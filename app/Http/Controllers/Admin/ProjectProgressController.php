<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProgressRequest;
use App\Models\Project;
use App\Models\ProjectVersion;
use Illuminate\Support\Facades\DB;

class ProjectProgressController extends Controller
{
    public function create(Project $project)
    {
        $project->load('items');

        $nextVersionNumber = ProjectVersion::nextVersionNumber($project->id);

        return view('admin.projects.progress.create', compact('project', 'nextVersionNumber'));
    }

    public function store(UpdateProgressRequest $request, Project $project)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $project, $request) {
            // 1. Update status tiap item pekerjaan sesuai input admin.
            $itemsById = $project->items()->get()->keyBy('id');

            foreach ($validated['items'] as $itemInput) {
                $item = $itemsById->get((int) $itemInput['id']);

                if ($item) {
                    $item->update(['status' => $itemInput['status']]);
                }
            }

            // 2. Buat versi progres baru.
            $version = ProjectVersion::create([
                'project_id' => $project->id,
                'version_number' => ProjectVersion::nextVersionNumber($project->id),
                'notes' => $validated['notes'] ?? null,
                'created_by' => auth()->id(),
            ]);

            // 3. Snapshot seluruh item (dengan status terbaru) ke project_version_items.
            $freshItems = $project->items()->orderBy('order_number')->get();

            foreach ($freshItems as $item) {
                $version->items()->create([
                    'project_item_id' => $item->id,
                    'description' => $item->description,
                    'quantity' => $item->quantity,
                    'unit' => $item->unit,
                    'unit_price' => $item->unit_price,
                    'amount' => $item->amount,
                    'status' => $item->status,
                    'order_number' => $item->order_number,
                ]);
            }

            // 4. Simpan foto dokumentasi (kalau ada), terkait ke versi ini.
            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $photo) {
                    $path = $photo->store('project-progress', 'public');

                    $version->media()->create([
                        'file_path' => $path,
                        'file_type' => $photo->getClientMimeType(),
                    ]);
                }
            }
        });

        return redirect()
            ->route('admin.projects.show', $project)
            ->with('success', 'Progres proyek berhasil diperbarui.');
    }
}