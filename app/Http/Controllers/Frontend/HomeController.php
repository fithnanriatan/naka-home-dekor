<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Service;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::where('is_active', true)
            ->orderBy('order_number')
            ->get();

        $reviews = Review::with(['customer', 'project'])
            ->where('is_approved', true)
            ->latest()
            ->get();

        return view('frontend.index', compact('services', 'reviews'));
    }
}
