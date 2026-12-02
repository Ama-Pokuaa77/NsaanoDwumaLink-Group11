<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioItem extends Model
{
  protected $fillable = [
    'artisan_profile_id',
    'title',
    'description',
    'image_path'
  ];
  public function profile()
  {
    return $this->belongsTo(ArtisanProfile::class, 'artisan_profile_id');
  }
}
