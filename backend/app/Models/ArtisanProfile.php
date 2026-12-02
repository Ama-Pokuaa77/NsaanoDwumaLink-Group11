<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArtisanProfile extends Model
{
  protected $fillable = [
    'user_id',
    'category_id',
    'bio',
    'years_experience',
    'location',
    'is_verified',
    'avatar_path'
  ];
  protected function casts(): array
  {
    return ['is_verified' => 'boolean'];
  }
  public function user()
  {
    return $this->belongsTo(User::class);
  }
  public function category()
  {
    return $this->belongsTo(TradeCategory::class, 'category_id');
  }
  public function portfolioItems()
  {
    return $this->hasMany(PortfolioItem::class);
  }
}
