<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Usuario extends Authenticatable
{
    use HasFactory;

    protected $table = 'usuarios';
    protected $primaryKey = 'idUsuario';
    
    protected $fillable = [
        'nombre',
        'username',
        'hashedPassword',
        'rolUsuario',
        'estado',
    ];

    protected $hidden = [
        'hashedPassword',
        'remember_token',
    ];

    protected $casts = [
        // hashedPassword no se castea porque ya viene hasheado
    ];

    // Override para usar hashedPassword como password
    public function getAuthPassword()
    {
        return $this->hashedPassword;
    }

    public function setAuthPassword($value)
    {
        $this->hashedPassword = $value;
    }

    public function contratos(): BelongsToMany
    {
        return $this->belongsToMany(Contrato::class, 'usuario_contrato', 'idUsuario', 'idContrato');
    }

    public function ordenes(): HasMany
    {
        return $this->hasMany(Orden::class, 'idUsuario', 'idUsuario');
    }

    public function actividadesRegistradas(): HasMany
    {
        return $this->hasMany(Actividad::class, 'idUsuario', 'idUsuario');
    }

    public function fotosSubidas(): HasMany
    {
        return $this->hasMany(Foto::class, 'idUsuarioSubio', 'idUsuario');
    }

    public function fotosAprobadas(): HasMany
    {
        return $this->hasMany(Foto::class, 'idUsuarioAprobo', 'idUsuario');
    }
}
