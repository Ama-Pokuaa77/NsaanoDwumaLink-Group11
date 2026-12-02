<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
  public function index(Request $r)
  {
    return Review::where('is_visible', true)->with('customer:id,name')->where('artisan_id', $r->route('artisan'))->latest()->paginate(10);
  }
  public function store(Request $r, Booking $booking)
  {
    abort_unless($r->user()->role === 'customer' && $booking->customer_id === $r->user()->id, 403);
    if ($booking->status !== 'completed') return response()->json(['message' => 'Only completed bookings can be reviewed.'], 409);
    $d = $r->validate(['rating' => 'required|integer|min:1|max:5', 'comment' => 'nullable|string|max:3000']);
    if ($booking->review()->exists()) return response()->json(['message' => 'This booking already has a review.'], 409);
    $review = Review::create(['booking_id' => $booking->id, 'customer_id' => $r->user()->id, 'artisan_id' => $booking->artisan_id, 'rating' => $d['rating'], 'comment' => $d['comment'] ?? null]);
    return response()->json($review, 201);
  }
}
