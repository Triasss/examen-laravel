<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Esdeveniments extends Model
{
    protected $fillable = ['nom','descripcio'];
    
    public function inscriptions(){
        return $this->hasMany(Inscription::class);
    }
}
