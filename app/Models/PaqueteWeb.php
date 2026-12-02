<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaqueteWeb extends Model
{
    protected $table = 'tbl_paquetes_web';
    protected $primaryKey = 'id_pqt';
    public $timestamps = false;

    protected $fillable = ['nombre_pqt', 'precio_pqt', 'tbl_active'];

    protected $casts = [
        'tbl_active' => 'boolean',
    ];

    /** Solo paquetes activos (tbl_active = true). */
    public function scopeActivos(Builder $query): Builder
    {
        return $query->where('tbl_active', true);
    }

    public function promos(): HasMany
    {
        return $this->hasMany(PromoMes::class, 'id_pqt', 'id_pqt');
    }

    public function contactos(): HasMany
    {
        return $this->hasMany(Contacto::class, 'id_pqt', 'id_pqt');
    }
}
