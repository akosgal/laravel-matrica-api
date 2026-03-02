<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Vehicle extends Model
{
    use Hasfactory;

    protected $fillable = ['country_code', 'plate_number'];

    // 1:n kapcsolat
    public function vignettes()
    {
        return $this->hasMany(Vignette::class);
    }
}