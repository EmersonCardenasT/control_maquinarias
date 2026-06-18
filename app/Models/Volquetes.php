<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Volquetes extends Model
{
    use SoftDeletes;
    
    protected $primaryKey = 'id';
    protected $fillable = [
        'placa',
        'color',
        'marca',
        'estado', 
    ];

    public function cargas()
    {
        return $this->hasMany(Carga::class, 'volquete_id');
    }

}
