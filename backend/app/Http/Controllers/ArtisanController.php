<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ArtisanProfile;
use App\Models\User;
use Illuminate\Http\Request;

class ArtisanController extends Controller
{
  public function index(Request $r)
  {
    $q = User::where('role', 'artisan')->whereHas(
      'artisanProfile',
      fn($p) => $p->where('is_verified', true)->when(
        $r->filled('location'),
        fn($x) => $x->where('location', 'like', '%' . $r->location . '%')
      )->when(
        $r->filled('category_id'),
        fn($x) => $x->where('category_id', $r->category_id)
      )
    )->with('artisanProfile.category')->with('services')->paginate(12);
    return response()->json($q);
  }
  public function show(User $artisan)
  {
    abort_unless($artisan->role === 'artisan', 404);
    return response()->json($artisan->load('artisanProfile.category', 'artisanProfile.portfolioItems', 'services.category'));
  }
  public function update(Request $r)
  {
    $u = $r->user();
    abort_unless($u->role === 'artisan', 403);
    $data = $r->validate([
      'category_id' => 'nullable|exists:trade_categories,id',
      'bio' => 'nullable|string|max:3000',
      'years_experience' => 'nullable|integer|min:0|max:80',
      'location' => 'required|string|max:180',
      'avatar_path' => 'nullable|string|max:2048'
    ]);
    $profile = $u->artisanProfile()->updateOrCreate(['user_id' => $u->id], $data);
    return response()->json($profile->load('category'));
  }
}
