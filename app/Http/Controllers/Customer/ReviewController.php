<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReviewRequest;
use App\Models\Project;

class ReviewController extends Controller
{
    public function store(StoreReviewRequest $request, Project $project)
    {
        abort_unless($project->customer_id === auth()->id(), 404);

        if ($project->status !== Project::STATUS_COMPLETED) {
            return back()->with('error', 'Ulasan hanya bisa diberikan untuk proyek yang sudah selesai.');
        }

        if ($project->reviews()->where('customer_id', auth()->id())->exists()) {
            return back()->with('error', 'Anda sudah memberikan ulasan untuk proyek ini.');
        }

        $project->reviews()->create([
            'customer_id' => auth()->id(),
            'rating' => $request->validated()['rating'],
            'comment' => $request->validated()['comment'],
        ]);

        return redirect()
            ->route('customer.projects.show', $project)
            ->with('success', 'Terima kasih atas ulasan Anda!');
    }
}