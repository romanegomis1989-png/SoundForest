<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ambiance extends Model
{
    protected $fillable = ['nom', 'description'];

    public function sons()
    {
        return $this->hasMany(Son::class);
    }
}


