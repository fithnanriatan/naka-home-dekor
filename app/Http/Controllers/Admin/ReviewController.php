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
            $query->where('is_approved', $request->status === 'approved');
        }

        $reviews = $query->paginate(15)->withQueryString();

        return view('admin.reviews.index', compact('reviews'));
    }

    /**
     * Setujui ulasan agar tampil di landing page.
     */
    public function update(Review $review)
    {
        $review->update(['is_approved' => true]);

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Ulasan berhasil disetujui dan akan tampil di landing page.');
    }

    /**
     * Tolak ulasan — sesuai spek, menolak berarti menghapus (bukan sekadar sembunyikan).
     */
    public function destroy(Review $review)
    {
        $review->delete();

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Ulasan berhasil ditolak dan dihapus.');
    }
}
