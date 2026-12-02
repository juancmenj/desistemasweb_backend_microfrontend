<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Oferta extends Model
{
    protected $table = 'tbl_ofertar';
    protected $primaryKey = 'Id_oferta';
    public $timestamps = false;

    protected $fillable = [
        'Nombre_empresa',
        'Email_empresa',
        'Oferta_empresa',
        'Fecha_oferta',
        'Recomendado_por',
    ];
}
