<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Vignette extends Model
{
    use HasFactory;

    protected $fillable = ['vehicle_id', 'type', 'category', 'region', 'year', 'valid_form', 'valid_to'];
    protected $casts = ['valid_from' => 'date', 'valid_to' => 'date'];

    // n:1 kapcsolat
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}
