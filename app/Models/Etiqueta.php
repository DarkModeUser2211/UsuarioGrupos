<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Etiqueta extends Model
{
    use HasFactory;

    protected $table = 'etiquetas';

    protected $fillable = [
        'nombre',
        'codigo',
        'empresas_id',
    ];

    public function grupos(){
        return $this->belongsToMany(Grupo::class, 'etiqueta_grupo')
            ->withPivot('estado');
    }
}
