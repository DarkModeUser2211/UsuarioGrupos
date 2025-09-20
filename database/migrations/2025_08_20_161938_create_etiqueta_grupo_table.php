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
        Schema::create('etiqueta_grupo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('etiqueta_id')
                ->nullable()
                ->constrained('etiquetas')
                ->cascadeOnUpdate()
                ->nullOnDelete();
            $table->foreignId('grupo_id')
                ->nullable()
                ->constrained('grupos')
                ->cascadeOnUpdate()
                ->nullOnDelete();
            $table->tinyInteger('estado')->default(1);
            $table->timestamps();
            $table->unique(['etiqueta_id', 'grupo_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('etiqueta_grupo');
    }
};
