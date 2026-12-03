<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $projects = auth()->user()->projects()->with(['items', 'payments'])->latest()->get();

        if ($projects->count() === 1 && ! $request->boolean('list')) {
            return redirect()->route('customer.projects.show', $projects->first());
        }

        return view('customer.dashboard', [
            'projects' => $projects,
            'stats' => [
                'total' => $projects->count(),
                'in_progress' => $projects->where('status', Project::STATUS_IN_PROGRESS)->count(),
                'completed' => $projects->where('status', Project::STATUS_COMPLETED)->count(),
            ],
        ]);
    }
}
