<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Project;

class ProjectController extends Controller
{
    public function show(Project $project)
    {
        abort_unless($project->customer_id === auth()->id(), 404);

        $project->load([
            'payments',
            'versions.items',
            'versions.media',
            'versions.creator',
            'reviews' => fn ($q) => $q->where('customer_id', auth()->id()),
        ]);

        return view('customer.projects.show', compact('project'));
    }
}