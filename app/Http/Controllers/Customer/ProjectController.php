<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Barryvdh\DomPDF\Facade\Pdf;

class ProjectController extends Controller
{
    public function show(Project $project)
    {
        abort_unless($project->customer_id === auth()->id(), 404);

        $project->load([
            'items',
            'payments',
            'versions.items',
            'versions.media',
            'versions.creator',
            'reviews' => fn ($q) => $q->where('customer_id', auth()->id()),
        ]);

        $hasMultipleProjects = auth()->user()->projects()->count() > 1;

        return view('customer.projects.show', compact('project', 'hasMultipleProjects'));
    }

    public function invoice(Project $project)
    {
        abort_unless($project->customer_id === auth()->id(), 404);

        $project->load(['customer', 'items', 'payments']);

        $invoiceNumber = $project->created_at->format('Ymd') . '/NHD/' . str_pad($project->id, 3, '0', STR_PAD_LEFT);
        $invoiceDate = $project->created_at->locale('id')->translatedFormat('d F Y');

        $pdf = Pdf::loadView('admin.projects.invoice', compact('project', 'invoiceNumber', 'invoiceDate'))
            ->setPaper('a4', 'portrait');

        $filename = 'invoice-' . str_replace(['/', ' '], ['-', '_'], $invoiceNumber) . '.pdf';

        return $pdf->download($filename);
    }
}
