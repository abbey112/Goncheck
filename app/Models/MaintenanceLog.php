<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceLog extends Model
{
    protected $fillable = [
        'equipment_id',
        'user_id',
        'maintenance_type',
        'description',
        'cost',
        'maintenance_date',
        'next_service_date',
    ];
    protected $casts = [
         'maintenance_date' => 'date',
        'next_service_date' => 'date',
    ];
     public function equipments()
    {
        return $this->belongsTo(Equipment::class);
    }
     public function user()
    {
        return $this->belongsTo(User::class);
    }
    
}
