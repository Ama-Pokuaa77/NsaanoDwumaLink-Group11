<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
  protected $fillable = [
    'artisan_id',
    'category_id',
    'title',
    'description',
    'price',
    'price_type',
    'duration_minutes',
    'is_active'
  ];
  protected function casts(): array
  {
    return ['price' => 'decimal:2', 'is_active' => 'boolean'];
  }
  public function artisan()
  {
    return $this->belongsTo(User::class, 'artisan_id');
  }
  public function category()
  {
    return $this->belongsTo(TradeCategory::class, 'category_id');
  }
  public function bookings()
  {
    return $this->hasMany(Booking::class);
  }
}
