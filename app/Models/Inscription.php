<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inscription extends Model
{
    protected $table = 'inscription';
    protected $fillable = ['nom','email', 'fitxer', 'id_esdeveniment'];
    
    public function esdeveniments(){
        return $this->belongsTo(Esdeveniments::class, 'id_esdeveniment');
    }
}
