<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class vehicules extends Model
{
    protected $fillable = ['immatriculation', 'capacite', 'etat', 'ligne_id'];
    public function lignes()  {
        return $this->belongsTo(lignes::class);
    }
}
