<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Site extends Model
{
    protected $fillable = [
        'site_name',
        'location',
        'description',
    ];

    public function equipments() 
    {
        return $this->hasMany(Equipment::class);

    }
    public function accidents()
    {
        return $this->hasMany(Accident::class);
    }
}
