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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->nullable();
            $table->unsignedBigInteger('id_ubicacion')->unique()->nullable();//hacemos que se comporte como 1:1
            $table->string('name')->nullable();
            $table->string('apellidos')->nullable();
            $table->string('email')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->integer('rol')->default(3); // 1-SuperAdmin | 2-Admin | 3-Normal
            $table->string('pdf')->nullable();
            $table->date('fecha_referencia')->nullable();
            $table->unsignedTinyInteger('enabled')->nullable();
            $table->rememberToken();
            $table->timestamps();

            $table->foreign('id_ubicacion')
                ->references('id')
                ->on('ubicacion');
                //no hay ondelete cascade porque no queremos que si se elimina la ubicacion se elimine el user
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
