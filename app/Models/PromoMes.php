<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PromoMes extends Model
{
    protected $table = 'tbl_promo_mes';
    protected $primaryKey = 'id_promo';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id_promo',
        'id_pqt',
        'descuento_promo',
        'fecha_inicio_promo',
        'fecha_fin_promo',
    ];

    protected $casts = [
        'fecha_inicio_promo' => 'datetime',
        'fecha_fin_promo' => 'datetime',
    ];

    public function paquete(): BelongsTo
    {
        return $this->belongsTo(PaqueteWeb::class, 'id_pqt', 'id_pqt');
    }
}
