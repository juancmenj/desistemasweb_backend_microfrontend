<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OfertasSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tbl_ofertar')->insert([
            [
                'Id_oferta' => 1,
                'Nombre_empresa' => 'Expression Media WEb',
                'Email_empresa' => 'herbert.palacios@gmail.com',
                'Oferta_empresa' => 'Aqui deberia de ir toda la oferta que el vas a hacer al cliente',
                'Fecha_oferta' => '19-05-2016 - 12:35:3',
                'Recomendado_por' => 'Gerson Rodriguez',
            ],
        ]);
    }
}
