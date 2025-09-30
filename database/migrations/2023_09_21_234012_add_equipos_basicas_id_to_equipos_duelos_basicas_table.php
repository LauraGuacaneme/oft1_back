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
        Schema::table('equipos_duelos_basicas', function (Blueprint $table) {
            //
            $table->unsignedBigInteger('id_equipo') -> nullable(); // Nombre de la columna de la clave foránea
            $table->foreign('id_equipo')->references('id_equipo')->on('equipos_basicas'); // Definición de la clave foránea
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('equipos_duelos_basicas', function (Blueprint $table) {
            $table->dropForeign(['id_equipo']);
            $table->dropColumn('id_equipo');
        });
    }
};
