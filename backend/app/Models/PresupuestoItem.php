<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PresupuestoItem extends Model
{
    protected $table = 'presupuesto_items';
    protected $primaryKey = 'idItem';
    
    protected $fillable = [
        'idContrato',
        'tipoCierre',
        'costoUnitario',
        'unidad',
    ];

    protected $casts = [
        'costoUnitario' => 'decimal:2',
    ];

    public function contrato(): BelongsTo
    {
        return $this->belongsTo(Contrato::class, 'idContrato', 'idContrato');
    }
}
