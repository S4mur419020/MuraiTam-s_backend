<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class esemenyek extends Model
{
    /** @use HasFactory<\Database\Factories\EsemenyekFactory> */
    use HasFactory;
    protected $table='esemenyeks';
    public function kategoriak(){
        return $this->belongTo(kategoriak::class,'kategoria_id');
    }
}
