<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Orden extends Model
{
    protected $table = 'ordenes';
    protected $primaryKey = 'idOrden';
    
    protected $fillable = [
        'idUsuario',
        'idContrato',
        'idEnlace',
        'tipoOrden',
        'estadoOrden',
        'fechaApertura',
        'fechaCierre',
        'kmEjecutados',
        'tipoCierreOrden',
        'costoCalculado',
        'materialesAdicionales',
        'mtsCableAdicional',
        'costoCableAdicional',
        'observaciones',
    ];

    protected $casts = [
        'fechaApertura' => 'date',
        'fechaCierre' => 'date',
        'kmEjecutados' => 'decimal:3',
        'costoCalculado' => 'decimal:2',
        'costoCableAdicional' => 'decimal:2',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'idUsuario', 'idUsuario');
    }

    public function contrato(): BelongsTo
    {
        return $this->belongsTo(Contrato::class, 'idContrato', 'idContrato');
    }

    public function enlace(): BelongsTo
    {
        return $this->belongsTo(Enlace::class, 'idEnlace', 'idEnlace');
    }

    public function actividades(): HasMany
    {
        return $this->hasMany(Actividad::class, 'idOrden', 'idOrden')
            ->orderBy('fechaActividad');
    }

    public function fotos(): HasMany
    {
        return $this->hasManyThrough(Foto::class, Actividad::class, 'idOrden', 'idActividad', 'idOrden', 'idActividad');
    }

    public function tieneTodasFotosAprobadas(): bool
    {
        $fotosPendientes = Foto::join('actividades', 'fotos.idActividad', '=', 'actividades.idActividad')
            ->where('actividades.idOrden', $this->idOrden)
            ->whereNotIn('estadoFoto', ['aprobada'])
            ->count();

        return $fotosPendientes === 0;
    }

    public function tieneActividadCierre(): bool
    {
        return $this->actividades()
            ->where('tipoActividad', 'CIERRE')
            ->exists();
    }
}
