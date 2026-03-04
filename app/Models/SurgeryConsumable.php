<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurgeryConsumable extends Model
{
    use HasFactory;

    protected $fillable = [
        'surgery_id',
        'item_name',
        'quantity',
        'unit_cost',
        'total_cost',
        'recorded_by',
    ];

    public function surgery()
    {
        return $this->belongsTo(Surgery::class);
    }
}
