<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
  protected $fillable = [
    'booking_id',
    'customer_id',
    'artisan_id',
    'rating',
    'comment',
    'is_visible'
  ];
  protected function casts(): array
  {
    return ['rating' => 'integer', 'is_visible' => 'boolean'];
  }
  public function booking()
  {
    return $this->belongsTo(Booking::class);
  }
  public function customer()
  {
    return $this->belongsTo(User::class, 'customer_id');
  }
  public function artisan()
  {
    return $this->belongsTo(User::class, 'artisan_id');
  }
}
