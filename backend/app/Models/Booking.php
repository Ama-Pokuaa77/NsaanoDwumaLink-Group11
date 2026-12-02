<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
  protected $fillable = [
    '
  customer_id',
    'artisan_id',
    'service_id',
    'requested_start',
    'requested_end',
    'address',
    'customer_note',
    'status',
    'artisan_response'
  ];
  protected function casts(): array
  {
    return ['requested_start' => 'datetime', 'requested_end' => 'datetime'];
  }
  public function customer()
  {
    return $this->belongsTo(User::class, 'customer_id');
  }
  public function artisan()
  {
    return $this->belongsTo(User::class, 'artisan_id');
  }
  public function service()
  {
    return $this->belongsTo(Service::class);
  }
  public function review()
  {
    return $this->hasOne(Review::class);
  }
}
