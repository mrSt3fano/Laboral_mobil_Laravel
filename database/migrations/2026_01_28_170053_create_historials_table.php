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
        Schema::create('historial', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('perfil_id')->nullable();

            $table->string('empresa', 100)->nullable();
            $table->string('cargo', 100)->nullable();
            $table->string('sector', 50)->nullable();
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_fin')->nullable();
            $table->unsignedTinyInteger('añosExperienciaEspecifica')->nullable();

            $table->timestamps();

            $table->foreign('perfil_id')
                ->references('id')
                ->on('perfil')
                ->cascadeOnDelete();//necesario para cuando se elimina el usuario y el perfil se elimina
                                    //sus historiales
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historials');
    }
};
