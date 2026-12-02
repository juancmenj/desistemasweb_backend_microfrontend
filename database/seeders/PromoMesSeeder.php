<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PromoMesSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tbl_promo_mes')->insert([
            [
                'id_promo' => 'DICIEMBRE2026',
                'id_pqt' => 3,
                'descuento_promo' => 50,
                'fecha_inicio_promo' => '2020-08-26 15:36:00',
                'fecha_fin_promo' => '2020-09-30 21:30:47',
            ],
            [
                'id_promo' => 'NAVIDAD2026',
                'id_pqt' => 3,
                'descuento_promo' => 55,
                'fecha_inicio_promo' => '2020-08-26 15:36:00',
                'fecha_fin_promo' => '2020-09-30 21:30:47',
            ]
        ]);
    }
}
