<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_users', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_spanish_ci';

            $table->increments('id_users');
            $table->string('email_users', 128);
            $table->string('password_users', 255);
            $table->string('nick_name_users', 128);
            $table->string('first_name_users', 128);
            $table->string('last_name_users', 128);
            $table->dateTime('register_date_users')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_users');
    }
};
