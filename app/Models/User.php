<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable , HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    
    // Especificar la tabla que se usará
    protected $table = 'usuarios';

    // Relación con la tabla roles, usando el campo role_id de la tabla usuarios
    public function role()
    {
        return $this->belongsTo(Role::class, 'roles_id'); // Suponiendo que el campo se llama roles_id en la tabla usuarios
    }

    // app/Models/User.php
    public function tiendas()
    {
        return $this->hasMany(Tienda::class, 'empresas_id', 'empresas_id');
    }
    
    // Relaci��n espec��fica a tiendas de mercado libre
    public function tiendas_mercado_libre()
    {
        return $this->hasMany(TiendaMercadoLibre::class, 'empresas_id', 'empresas_id');
    }    
    
    protected $fillable = [
        'name',
        'email',
        'password',
        'roles_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
