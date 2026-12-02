<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Review;
use Illuminate\Http\Request;

class AdminController extends Controller
{
  public function users()
  {
    return User::latest()->paginate(20);
  }
  public function verify(Request $r, User $user)
  {
    abort_unless($user->role === 'artisan', 422);
    $profile = $user->artisanProfile;
    if (!$profile) return response()->json(['message' => 'Artisan profile not found.'], 404);
    $profile->update(['is_verified' => true]);
    return response()->json($profile);
  }
  public function reviewVisibility(Request $r, Review $review)
  {
    $d = $r->validate(['is_visible' => 'required|boolean']);
    $review->update($d);
    return response()->json($review);
  }
}
