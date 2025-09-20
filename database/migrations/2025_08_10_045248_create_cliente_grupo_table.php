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
        Schema::create('cliente_grupo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')
                ->nullable()
                ->constrained('clientes')
                ->cascadeOnUpdate()
                ->nullOnDelete();
            $table->foreignId('grupo_id')
                ->nullable()
                ->constrained('grupos')
                ->cascadeOnUpdate()
                ->nullOnDelete();
            $table->tinyInteger('estado')->default(1);
            $table->timestamps();
            $table->unique(['cliente_id', 'grupo_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cliente_grupo');
    }
};
