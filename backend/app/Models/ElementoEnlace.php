<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ElementoEnlace extends Model
{
    protected $table = 'elementos_enlace';
    protected $primaryKey = 'idElemento';
    
    protected $fillable = [
        'idEnlace',
        'infraestructura',
        'tipoElemento',
        'direccion',
        'puntoReferencia',
        'latitud',
        'longitud',
        'cableEntrada',
        'abcisaEntrada',
        'bufferEntrada',
        'hiloEntrada',
        'cableSalida',
        'abcisaSalida',
        'bufferSalida',
        'hiloSalida',
        'puertoSW',
        'cantidadCable',
        'orden_secuencia',
        'eliminado',
    ];

    protected $casts = [
        'latitud' => 'double',
        'longitud' => 'double',
        'eliminado' => 'boolean',
    ];

    public function enlace(): BelongsTo
    {
        return $this->belongsTo(Enlace::class, 'idEnlace', 'idEnlace');
    }

    public function actividades(): HasMany
    {
        return $this->hasMany(Actividad::class, 'idElemento', 'idElemento');
    }
}
