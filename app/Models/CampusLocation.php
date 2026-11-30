<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampusLocation extends Model
{
    protected $fillable = ['name', 'category', 'description', 'lat', 'lng', 'osm_id'];

    protected $casts = ['lat' => 'float', 'lng' => 'float'];
}