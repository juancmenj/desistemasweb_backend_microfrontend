<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsuariosSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tbl_users')->insert([
            [
                'id_users' => 1,
                'email_users' => 'juancmenj@gmail.com',
                // Hash SHA1 heredado del sistema PHP original (no es bcrypt).
                'password_users' => 'fd594017bd3e2c942d50019417794016d8966859',
                'nick_name_users' => 'juancmenj',
                'first_name_users' => 'Juanc',
                'last_name_users' => 'Menj',
                // En el dump original era '0000-00-00 00:00:00' (fecha inválida en MySQL estricto).
                'register_date_users' => null,
            ],
        ]);
    }
}
