<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Project;

class DashboardController extends Controller
{
    public function index()
    {
        $projects = auth()->user()->projects()->with('items')->latest()->get();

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