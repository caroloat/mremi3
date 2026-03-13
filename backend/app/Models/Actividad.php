<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Actividad extends Model
{
    protected $table = 'actividades';
    protected $primaryKey = 'idActividad';
    
    protected $fillable = [
        'idOrden',
        'idElemento',
        'tipoActividad',
        'causaFalla',
        'fuenteFalla',
        'descripcion',
        'fechaActividad',
        'idUsuario',
    ];

    protected $casts = [
        'fechaActividad' => 'datetime',
    ];

    public function orden(): BelongsTo
    {
        return $this->belongsTo(Orden::class, 'idOrden', 'idOrden');
    }

    public function elemento(): BelongsTo
    {
        return $this->belongsTo(ElementoEnlace::class, 'idElemento', 'idElemento');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'idUsuario', 'idUsuario');
    }

    public function fotos(): HasMany
    {
        return $this->hasMany(Foto::class, 'idActividad', 'idActividad')
            ->orderBy('created_at');
    }
}
