<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vacacions', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 200);
            $table->text('descripcion');
            $table->decimal('precio_por_persona', 10, 2);
            $table->foreignId('idtipo')->constrained('tipos')->onDelete('cascade');
            $table->string('pais', 100);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vacacions');
    }
};