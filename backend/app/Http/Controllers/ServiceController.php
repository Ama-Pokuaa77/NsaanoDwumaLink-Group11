<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
  public function index(Request $r)
  {
    return Service::where('is_active', true)->with('artisan.artisanProfile', 'category')
      ->when(
        $r->filled('category_id'),
        fn($q) => $q->where('category_id', $r->category_id)
      )->when(
        $r->filled('search'),
        fn($q) => $q->where('title', 'like', '%' . $r->search . '%')
      )->paginate(12);
  }
  public function store(Request $r)
  {
    abort_unless($r->user()->role === 'artisan', 403);
    $d = $r->validate([
      'category_id' => 'nullable|exists:trade_categories,id',
      'title' => 'required|string|max:180',
      'description' => 'required|string|max:5000',
      'price' => 'required|numeric|min:0|max:99999999',
      'price_type' => 'required|in:fixed,hourly,quote',
      'duration_minutes' => 'required|integer|min:1|max:10080'
    ]);
    return response()->json($r->user()->services()->create($d), 201);
  }
  public function update(Request $r, Service $service)
  {
    abort_unless($r->user()->role === 'artisan' && $service->artisan_id === $r->user()->id, 403);
    $d = $r->validate([
      'category_id' => 'nullable|exists:trade_categories,id',
      'title' => 'sometimes|required|string|max:180',
      'description' => 'sometimes|required|string|max:5000',
      'price' => 'sometimes|required|numeric|min:0',
      'price_type' => 'sometimes|required|in:fixed,hourly,quote',
      'duration_minutes' => 'sometimes|required|integer|min:1|max:10080',
      'is_active' => 'sometimes|boolean'
    ]);
    $service->update($d);
    return response()->json($service);
  }
  public function destroy(Request $r, Service $service)
  {
    abort_unless($r->user()->role === 'artisan' && $service->artisan_id === $r->user()->id, 403);
    $service->delete();
    return response()->json(['message' => 'Service deleted.']);
  }
}
