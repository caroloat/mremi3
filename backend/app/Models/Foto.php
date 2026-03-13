<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Foto extends Model
{
    protected $table = 'fotos';
    protected $primaryKey = 'idFoto';
    
    protected $fillable = [
        'idActividad',
        'nombreFoto',
        'tipoFoto',
        'urlFoto',
        'estadoFoto',
        'comentarioRechazo',
        'fechaSubida',
        'idUsuarioSubio',
        'fechaAprobado',
        'idUsuarioAprobo',
    ];

    protected $casts = [
        'fechaSubida' => 'datetime',
        'fechaAprobado' => 'datetime',
    ];

    public function actividad(): BelongsTo
    {
        return $this->belongsTo(Actividad::class, 'idActividad', 'idActividad');
    }

    public function usuarioSubio(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'idUsuarioSubio', 'idUsuario');
    }

    public function usuarioAprobo(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'idUsuarioAprobo', 'idUsuario');
    }

    public function getUrlFotoAttribute($value)
    {
        if ($value) {
            return asset('storage/fotos/' . $value);
        }
        return null;
    }
}
