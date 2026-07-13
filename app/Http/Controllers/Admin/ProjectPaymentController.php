<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaymentRequest;
use App\Models\Project;

class ProjectPaymentController extends Controller
{
    public function store(StorePaymentRequest $request, Project $project)
    {
        $project->payments()->create($request->validated());

        return redirect()
            ->route('admin.projects.show', $project)
            ->with('success', 'Pembayaran berhasil dicatat.');
    }
}