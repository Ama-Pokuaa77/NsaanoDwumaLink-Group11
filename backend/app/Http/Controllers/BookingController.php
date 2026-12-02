<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
  public function index(Request $r)
  {
    $u = $r->user();
    $q = Booking::with('service', 'customer', 'artisan')->when($u->role === 'customer', fn($x) => $x->where('customer_id', $u->id))->when(
      $u->role === 'artisan',
      fn($x) => $x->where('artisan_id', $u->id)
    )->when($u->role === 'admin', fn($x) => $x);
    abort_unless(in_array($u->role, ['customer', 'artisan', 'admin']), 403);
    return $q->latest()->paginate(15);
  }
  public function store(Request $r)
  {
    abort_unless($r->user()->role === 'customer', 403);
    $d = $r->validate([
      'service_id' => 'required|exists:services,id',
      'requested_start' => 'required|date|after:now',
      'requested_end' => 'required|date|after:requested_start',
      'address' => 'required|string|max:500',
      'customer_note' => 'nullable|string|max:2000'
    ]);
    $s = Service::where('is_active', true)->findOrFail($d['service_id']);
    if ($s->artisan_id === $r->user()->id) {
      throw ValidationException::withMessages(['service_id' => 'You cannot book your own service.']);
    }
    $b = Booking::create([
      'customer_id' => $r->user()->id,
      'artisan_id' => $s->artisan_id,
      'service_id' => $s->id,
      'requested_start' => $d['requested_start'],
      'requested_end' => $d['requested_end'],
      'address' => $d['address'],
      'customer_note' => $d['customer_note'] ?? null
    ]);
    return response()->json($b->load('service', 'artisan'), 201);
  }
  public function respond(Request $r, Booking $booking)
  {
    abort_unless($r->user()->role === 'artisan' && $booking->artisan_id === $r->user()->id, 403);
    $d = $r->validate([
      'action' => 'required|in:accept,reject',
      'artisan_response' => 'nullable|string|max:2000'
    ]);
    return DB::transaction(function () use ($r, $booking, $d) {
      $b = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();
      if ($b->status !== 'pending') {
        return response()->json(['message' => 'Only pending bookings can be accepted or rejected.'], 409);
      }
      if ($d['action'] === 'accept') {
        $conflict = Booking::where('artisan_id', $b->artisan_id)->where('status', 'accepted')->where('requested_start', '<', $b->requested_end)->where('requested_end', '>', $b->requested_start)->exists();
        if ($conflict) return response()->json(['message' => 'Artisan is already booked during this time.'], 409);
        $b->status = 'accepted';
      } else {
        $b->status = 'rejected';
      }
      $b->artisan_response = $d['artisan_response'] ?? null;
      $b->save();
      return response()->json($b->load('service', 'customer'));
    });
  }
  public function cancel(Request $r, Booking $booking)
  {
    abort_unless($r->user()->role === 'customer' && $booking->customer_id === $r->user()->id, 403);
    if (!in_array($booking->status, ['pending', 'accepted'])) {
      return response()->json(['message' => 'This booking cannot be cancelled.'], 409);
    }
    $booking->update(['status' => 'cancelled']);
    return response()->json($booking);
  }
  public function complete(Request $r, Booking $booking)
  {
    abort_unless($r->user()->role === 'artisan' && $booking->artisan_id === $r->user()->id, 403);
    if ($booking->status !== 'accepted') {
      return response()->json(['message' => 'Only accepted bookings can be completed.'], 409);
    }
    $booking->update(['status' => 'completed']);
    return response()->json($booking);
  }
}
