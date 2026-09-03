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
        Schema::table('palabras', function (Blueprint $table) {
            $table->foreignId('sub_nivel_id')->nullable()->after('categoria_id')->constrained('sub_niveles')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('palabras', function (Blueprint $table) {
            $table->dropForeign(['sub_nivel_id']);
            $table->dropColumn('sub_nivel_id');
        });
    }
};
