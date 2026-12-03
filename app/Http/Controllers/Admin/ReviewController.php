<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with(['customer', 'project'])->latest();

        if ($request->filled('status')) {
            $query->where('is_approved', $request->status === 'displayed');
        }

        $reviews = $query->paginate(15)->withQueryString();

        return view('admin.reviews.index', compact('reviews'));
    }

    /**
     * Ubah status tayang ulasan di landing page.
     */
    public function update(Request $request, Review $review)
    {
        $action = $request->input('action', 'show');
        $isDisplayed = $action === 'show';

        $review->update(['is_approved' => $isDisplayed]);

        $message = $isDisplayed 
            ? 'Ulasan akan ditampilkan di landing page.' 
            : 'Ulasan disembunyikan dari landing page.';

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', $message);
    }

    /**
     * Hapus ulasan.
     */
    public function destroy(Review $review)
    {
        $review->delete();

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Ulasan berhasil dihapus.');
    }
}
