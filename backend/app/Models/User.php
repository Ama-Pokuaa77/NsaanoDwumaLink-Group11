<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
  use HasApiTokens, HasFactory, Notifiable;
  protected $fillable = ['name', 'email', 'password', 'role', 'phone'];
  protected $hidden = ['password', 'remember_token'];
  protected function casts(): array
  {
    return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
  }
  public function artisanProfile()
  {
    return $this->hasOne(ArtisanProfile::class, 'user_id');
  }
  public function services()
  {
    return $this->hasMany(Service::class, 'artisan_id');
  }
  public function customerBookings()
  {
    return $this->hasMany(Booking::class, 'customer_id');
  }
  public function artisanBookings()
  {
    return $this->hasMany(Booking::class, 'artisan_id');
  }
  public function reviews()
  {
    return $this->hasMany(Review::class, 'customer_id');
  }
}
