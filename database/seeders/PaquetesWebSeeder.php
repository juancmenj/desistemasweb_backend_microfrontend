<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaquetesWebSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tbl_paquetes_web')->insert([
            ['id_pqt' => 1, 'nombre_pqt' => 'BASICO', 'precio_pqt' => 251,'tbl_active' => true],
            ['id_pqt' => 2, 'nombre_pqt' => 'PROFESIONAL', 'precio_pqt' => 350, 'tbl_active' => true],
            ['id_pqt' => 3, 'nombre_pqt' => 'EMPRESARIAL', 'precio_pqt' => 499, 'tbl_active' => true],
            ['id_pqt' => 4, 'nombre_pqt' => 'PREMIUM', 'precio_pqt' => 599, 'tbl_active' => true],
        ]);
    }
}