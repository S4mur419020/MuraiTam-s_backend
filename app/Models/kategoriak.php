<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class kategoriak extends Model
{
    /** @use HasFactory<\Database\Factories\KategoriakFactory> */
    use HasFactory;
    protected $table='kategoriaks';
    public function esemenyeks(){
        return $this->hasMany(esemenyek::class,'kategoria_id');
    }
}
