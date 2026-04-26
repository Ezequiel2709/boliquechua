<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->integer('racha_dias')->default(0);
            $table->integer('puntuacion_total')->default(0);
            $table->integer('vidas')->default(5);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['racha_dias', 'puntuacion_total', 'vidas']);
        });
    }
};