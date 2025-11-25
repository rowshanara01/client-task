<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Location extends Model
{
    protected $fillable = [
        'user_id',
        'latitude', 
        'longitude',
        'speed',
        'recorded_at'
    ];
   public function user()
    {
        return $this->belongsTo(User::class);
    }

}
