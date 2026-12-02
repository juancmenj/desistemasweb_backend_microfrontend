<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_paquetes_web', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_spanish_ci';

            $table->increments('id_pqt');
            $table->string('nombre_pqt', 150);
            $table->decimal('precio_pqt', 10, 0);
            $table->boolean('tbl_active')->default(true);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_paquetes_web');
    }
};
