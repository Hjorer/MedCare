<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['specialty_id', 'name', 'price'];

    public function specialty()
    {
        return $this->belongsTo(Specialty::class);
    }
}
