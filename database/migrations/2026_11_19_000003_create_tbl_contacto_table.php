<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_contacto', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_spanish_ci';

            $table->increments('id_contacto');
            $table->unsignedInteger('id_pqt');
            $table->string('nombre_contacto', 150);
            $table->string('email_contacto', 150);
            $table->string('telefono_contacto', 24);
            $table->text('mensaje_contacto');
            $table->string('promo_code', 50)->nullable();
            $table->string('fecha_contacto', 20);

            $table->foreign('id_pqt')
                ->references('id_pqt')->on('tbl_paquetes_web')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_contacto');
    }
};
