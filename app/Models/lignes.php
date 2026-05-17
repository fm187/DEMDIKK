<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class lignes extends Model
{
    protected $fillable = ['nom', 'ville_depart', 'ville_arrivee'];


    public function sections() {
        return $this->hasMany(sections::class, 'ligne_id');
    }

    public function vehicules(){
        return $this->hasMany(vehicules::class, 'ligne_id');
    }
}
