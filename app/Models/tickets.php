<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class tickets extends Model
{
    protected $fillable = ['caisse_id','section_id','prix'];
    public function caisse() {
        return $this->belongsTo(caisses::class, 'caisse_id');
    }
    public function sections() {
        return $this->belongsTo(sections::class,'section_id');
        
    }
}
