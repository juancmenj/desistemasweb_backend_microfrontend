<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_promo_mes', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_spanish_ci';

            $table->string('id_promo', 20)->primary();
            $table->unsignedInteger('id_pqt');
            $table->unsignedTinyInteger('descuento_promo'); // porcentaje
            $table->dateTime('fecha_inicio_promo');
            $table->dateTime('fecha_fin_promo');

            $table->foreign('id_pqt')
                ->references('id_pqt')->on('tbl_paquetes_web')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_promo_mes');
    }
};
