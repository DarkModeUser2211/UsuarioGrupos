<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EtiquetaGrupo extends Model
{
    protected $table = 'etiqueta_grupo';

    protected $fillable = [
        'etiqueta_id',
        'grupo_id',
        'estado',
    ];
}
