<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class AdminReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with(['user', 'product.primaryImage']);

        if ($status = $request->input('status')) {
            if ($status === 'approved') $query->where('is_approved', true);
            if ($status === 'pending') $query->where('is_approved', false);
        }

        $reviews = $query->latest()->paginate(20);
        return view('admin.reviews.index', compact('reviews'));
    }

    public function approve(int $id)
    {
        $review = Review::findOrFail($id);
        $review->is_approved = true;
        $review->save();

        return back()->with('success', 'Review approved and published.');
    }

    public function reject(int $id)
    {
        $review = Review::findOrFail($id);
        $review->is_approved = false;
        $review->save();

        return back()->with('success', 'Review moved to pending/rejected.');
    }

    public function destroy(int $id)
    {
        $review = Review::findOrFail($id);
        $review->delete();

        return back()->with('success', 'Review deleted.');
    }
}
