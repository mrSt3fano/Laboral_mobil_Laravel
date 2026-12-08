<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detalles_trabajo', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('trabajo_id')->unique()->nullable();

            $table->enum('modalidad', ['presencial', 'remoto', 'hibrido'])->nullable();
            $table->enum('jornada', ['tiempo_completo', 'medio_tiempo'])->nullable();
            $table->dateTime('fechaPublicacion')->nullable();

            $table->timestamps();

            $table->foreign('trabajo_id')
                ->references('id')
                ->on('trabajo')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalles_trabajo');
    }
};