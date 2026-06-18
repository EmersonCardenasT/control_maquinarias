<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Carga extends Model
{
    use SoftDeletes;

    protected $table = 'cargas';

    protected $fillable = [
        'volquete_id',
        'fecha_hora',
        'observaciones',
        'material',
    ];

    public function volquete()
    {
        return $this->belongsTo(Volquetes::class, 'volquete_id');
    }
}
