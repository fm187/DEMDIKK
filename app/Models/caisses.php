<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class caisses extends Model
{
    protected $table = 'caisses';

    protected $fillable = [
        'user_id',
        'section_id',       // ← ajouter
        'montant_ouverture',
        'montant_cloture',
        'net',
        'statut',
        'opened_at',
        'closed_at',
    ];
    protected $casts = [
        'opened_at'  => 'datetime',
        'closed_at'  => 'datetime',
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function section()
    {
        return $this->belongsTo(sections::class, 'section_id');
    }

    public function tickets()
    {
        return $this->hasMany(tickets::class, 'caisse_id');
    }
}