<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enlace extends Model
{
    protected $table = 'enlaces';
    protected $primaryKey = 'idEnlace';
    
    protected $fillable = [
        'idprtgEnlace',
        'enlace',
        'tipoEnlace',
        'dirIPEnlace',
        'infoEnlace',
        'distEnlace',
        'switchA',
        'puertoA',
        'dirIPA',
        'switchB',
        'puertoB',
        'dirIPB',
    ];

    protected $casts = [
        'distEnlace' => 'integer',
    ];

    public function switchA(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'switchA', 'idEquipo');
    }

    public function switchB(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'switchB', 'idEquipo');
    }

    public function elementos(): HasMany
    {
        return $this->hasMany(ElementoEnlace::class, 'idEnlace', 'idEnlace')
            ->where('eliminado', 0)
            ->orderBy('orden_secuencia');
    }

    public function todosElementos(): HasMany
    {
        return $this->hasMany(ElementoEnlace::class, 'idEnlace', 'idEnlace')
            ->orderBy('orden_secuencia');
    }

    public function ordenes(): HasMany
    {
        return $this->hasMany(Orden::class, 'idEnlace', 'idEnlace');
    }
}
