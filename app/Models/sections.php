<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class sections extends Model
{
    protected $fillable = ['ligne_id', 'nom','description', 'prix'];
    public function lignes(){
        return $this->belongsTo(lignes::class, 'ligne_id');
    }
    public function tickets(){
        return $this->hasMany(tickets::class, 'section_id');
    }
}
