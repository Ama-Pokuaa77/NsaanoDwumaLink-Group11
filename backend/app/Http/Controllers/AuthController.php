<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
  public function register(Request $r)
  {
    $validator = Validator::make($r->all(), [
      'name' => 'required|string|max:120',
      'email' => 'required|email|max:255|unique:users',
      'phone' => 'nullable|string|max:30',
      'password' => ['required', 'confirmed', Password::min(8)],
      'role' => 'required|in:customer,artisan'
    ]);
    if ($validator->fails()) {
      return response()->json([
        'message' => 'Validation failed.',
        'errors' => $validator->errors()
      ], 422);
    }
    $data = $validator->validated();
    $data['password'] = Hash::make($data['password']);
    $user = User::create($data);
    if ($user->role === 'artisan') $user->artisanProfile()->create(['location' => 'Not specified']);
    return response()->json([
      'user' => $user,
      'token' => $user->createToken('api')->plainTextToken
    ], 201);
  }
  public function login(Request $r)
  {
    $validator = Validator::make($r->all(), [
      'email' => 'required|email',
      'password' => 'required|string'
    ]);
    if ($validator->fails()) {
      return response()->json([
        'message' => 'Validation failed.',
        'errors' => $validator->errors()
      ], 422);
    }
    $data = $validator->validated();
    $user = User::where('email', $data['email'])->first();
    if (!$user || !Hash::check($data['password'], $user->password)) return response()->json(['message' => 'Invalid credentials.'], 422);
    return response()->json([
      'user' => $user,
      'token' => $user->createToken('api')->plainTextToken
    ]);
  }
  public function logout(Request $r)
  {
    $r->user()->currentAccessToken()?->delete();
    return response()->json(['message' => 'Logged out.']);
  }
  public function me(Request $r)
  {
    return response()->json([
      'user' => $r->user()->load('artisanProfile.category')
    ]);
  }
}
