<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClienteGrupo extends Model
{
    protected $table = 'cliente_grupo';

    protected $fillable = [
        'cliente_id',
        'grupo_id',
        'estado',
    ];
}
