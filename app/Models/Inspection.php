<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inspection extends Model
{
    protected $fillable = [
        'equipment_id',
        'user_id',
        'inspection_date',
        'checklist_result',
        'remarks',
    ];
    protected $casts = [
        'inspection_date' => 'date',
    ];
     public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }
      public function user()
    {
        return $this->belongsTo(User::class);
    }
}
