<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contacto extends Model
{
    protected $table = 'tbl_contacto';
    protected $primaryKey = 'id_contacto';
    public $timestamps = false;

    protected $fillable = [
        'id_pqt',
        'nombre_contacto',
        'email_contacto',
        'telefono_contacto',
        'mensaje_contacto',
        'promo_code',
        'fecha_contacto',
    ];

    public function paquete(): BelongsTo
    {
        return $this->belongsTo(PaqueteWeb::class, 'id_pqt', 'id_pqt');
    }
}
