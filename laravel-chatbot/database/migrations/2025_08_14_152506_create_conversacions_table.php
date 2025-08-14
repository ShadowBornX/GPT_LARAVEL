<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversacions', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->index();
            $table->text('mensaje_usuario');
            $table->longText('respuesta_bot');
            $table->timestamp('fecha_envio');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversacions');
    }
};
