<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    protected $fillable = [
        'name',
        'category',
        'condition',
        'status',
        'site_id',
    ];
    public function site()
    {
        return $this->belongsTo(Site::class);
    }
     public function maintenanceLogs()
    {
        return $this->hasMany(MaintenanceLog::class);
    }
     public function inspections()
    {
        return $this->hasMany(Inspection::class);
    }
     public function accidents()
    {
        return $this->hasMany(Accident::class);
    }
}
