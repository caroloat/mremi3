<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipo extends Model
{
    protected $table = 'equipos';
    protected $primaryKey = 'idEquipo';
    
    protected $fillable = [
        'marcaModelo',
        'edificio',
        'tipo',
        'capa',
        'direccion',
        'latitud',
        'longitud',
        'idOrganismo',
        'estado',
    ];

    protected $casts = [
        'latitud' => 'double',
        'longitud' => 'double',
    ];

    public function organismo(): BelongsTo
    {
        return $this->belongsTo(Organismo::class, 'idOrganismo', 'idOrganismo');
    }

    public function enlacesComoSwitchA(): HasMany
    {
        return $this->hasMany(Enlace::class, 'switchA', 'idEquipo');
    }

    public function enlacesComoSwitchB(): HasMany
    {
        return $this->hasMany(Enlace::class, 'switchB', 'idEquipo');
    }

    public function todosLosEnlaces(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->enlacesComoSwitchA->merge($this->enlacesComoSwitchB);
    }
}
