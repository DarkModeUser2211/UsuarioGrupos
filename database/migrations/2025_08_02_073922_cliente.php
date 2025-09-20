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
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->enum('tipo_documento', ['RUC', 'DNI', 'PASAPORTE', 'CARNET EXTRANJERIA']);
            $table->string('nro_documento', 30);
            $table->text('apellido_paterno')->nullable();
            $table->text('apellido_materno')->nullable();
            $table->text('digitoVerificador')->nullable();
            $table->string('nombre', 180);
            $table->string('email', 180)->nullable();
            $table->string('numero', 50)->nullable();
            $table->integer('numero_compras');
            $table->integer('numero_devoluciones');
            $table->text('direccion')->nullable();
            $table->string('departamento', 150)->nullable();
            $table->string('provincia', 150)->nullable();
            $table->string('distrito', 150)->nullable();
            $table->bigInteger('empresas_id', false, true);
            $table->tinyInteger('estado')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
