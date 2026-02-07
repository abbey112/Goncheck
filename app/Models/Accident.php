<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Accident extends Model
{
    protected $fillable = [
        'equipment_id',
        'site_id',
        'reported_by',
        'accident_date',
        'description',
        'injury_level',
    ];
    protected $casts = [
        'accident_date' => 'date'
    ];
      public function equipments()
    {
        return $this->belongsTo(Equipment::class);
    }
      public function site()
    {
        return $this->belongsTo(Site::class);
    }
      public function reporter()
    {
        return $this->belongsTo(User::class, 'reported_by');
    }
}
