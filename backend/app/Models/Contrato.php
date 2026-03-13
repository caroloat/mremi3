<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contrato extends Model
{
    protected $table = 'contratos';
    protected $primaryKey = 'idContrato';
    
    protected $fillable = [
        'numeroContrato',
        'numeroProceso',
        'monto',
        'contratista',
        'urlContrato',
        'urlEstudiosPrevios',
        'urlOfertaEconomica',
        'fechaInicio',
        'fechaFinal',
        'supervisor',
    ];

    protected $casts = [
        'monto' => 'decimal:2',
        'fechaInicio' => 'date',
        'fechaFinal' => 'date',
    ];

    public function presupuestoItems(): HasMany
    {
        return $this->hasMany(PresupuestoItem::class, 'idContrato', 'idContrato');
    }

    public function usuarios(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Usuario::class, 'usuario_contrato', 'idContrato', 'idUsuario');
    }

    public function ordenes(): HasMany
    {
        return $this->hasMany(Orden::class, 'idContrato', 'idContrato');
    }
}
