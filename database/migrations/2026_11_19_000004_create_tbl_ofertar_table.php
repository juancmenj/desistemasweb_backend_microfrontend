<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_ofertar', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_spanish_ci';

            $table->increments('Id_oferta');
            $table->string('Nombre_empresa', 100);
            $table->string('Email_empresa', 100);
            $table->text('Oferta_empresa');
            $table->string('Fecha_oferta', 20);
            $table->string('Recomendado_por', 100);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_ofertar');
    }
};
