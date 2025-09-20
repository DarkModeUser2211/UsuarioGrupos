<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    // Especificamos el nombre de la tabla si es diferente al nombre del modelo plural
    protected $table = 'clientes';

    // Definimos las columnas que pueden ser asignadas masivamente
    protected $fillable = [
        'tipo_documento',
        'nro_documento',
        'apellido_paterno',
        'apellido_materno',
        'digitoVerificador',
        'nombre',
        'email',
        'numero',
        'numero_compras',
        'numero_devoluciones',
        'direccion',
        'departamento',
        'provincia',
        'distrito',
        'empresas_id',
        'estado',
    ];

    // Si estamos usando timestamps personalizados, podemos definir las columnas
    // de created_at y updated_at si es necesario, en caso de que no se utilicen las predeterminadas
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    public function grupos(){
        return $this->belongsToMany(Grupo::class, 'cliente_grupo')
            ->withPivot('estado');
    }

    // Relación con la tabla 'empresas'
    public function empresa()
    {
        return $this->belongsTo(Empresa::class, 'empresas_id', 'id');
    }    
}
