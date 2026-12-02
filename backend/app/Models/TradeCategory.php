<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TradeCategory extends Model
{
  protected $fillable = [
    'name',
    'slug',
    'description'
  ];
  public function artisans()
  {
    return $this->hasMany(ArtisanProfile::class, 'category_id');
  }
  public function services()
  {
    return $this->hasMany(Service::class, 'category_id');
  }
}
