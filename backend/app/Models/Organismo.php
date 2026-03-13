<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organismo extends Model
{
    protected $table = 'organismos';
    protected $primaryKey = 'idOrganismo';
    
    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    public function equipos(): HasMany
    {
        return $this->hasMany(Equipo::class, 'idOrganismo', 'idOrganismo');
    }
}
