<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id('idUsuario');
            $table->string('nombre', 64)->notNullable();
            $table->string('username', 64)->notNullable()->unique();
            $table->string('hashedPassword', 255)->notNullable();
            $table->enum('rolUsuario', ['supervisor', 'registrador', 'aprobador'])->notNullable();
            $table->enum('estado', ['activo', 'inactivo'])->notNullable()->default('activo');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
