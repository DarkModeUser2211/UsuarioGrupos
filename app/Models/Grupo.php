<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grupo extends Model
{
    use HasFactory;

    protected $table = 'grupos';

    protected $fillable = [
        'imagen',
        'nombre',
        'estado',
    ];

    public function clientes(){
        return $this->belongsToMany(Cliente::class, 'cliente_grupo')
            ->withPivot('estado');
    }

    public function etiquetas(){
        return $this->belongsToMany(Etiqueta::class, 'etiqueta_grupo')
            ->withPivot('estado');
    }
}
