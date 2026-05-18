<?php
namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewsController extends Controller
{
    public function index()
{
    if(auth()->user()->role === 'admin') {

        // ADMIN → sab reviews
        $reviews = Review::with(['product.vendor', 'user', 'images'])
            ->latest()
            ->paginate(20);

    } else {

        // VENDOR → sirf apne products ke reviews
        $vendorId = auth()->user()->id;

        $reviews = Review::whereHas('product', function($q) use ($vendorId) {
                $q->where('vendor_id', $vendorId);
            })
            ->with(['product.vendor', 'user', 'images'])
            ->latest()
            ->paginate(20);
    }

    return view('admin.reviews.index', compact('reviews'));
}

    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        $review->delete();
        return back()->with('success', 'Review deleted successfully.');
    }
}