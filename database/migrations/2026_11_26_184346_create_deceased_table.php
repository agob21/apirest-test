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
        Schema::create('deceaseds', function (Blueprint $table) {
            $table->id('idFallece');
            $table->string('cedulaFallece', 20);
            $table->string('NombresFallece', 20);
            $table->string('fechaNace', 20);
            $table->string('fechaFallece', 20);
            $table->string('fechaRegistra', 20);
            $table->string('quienCargaFallece', 20);
            $table->engine('InnoDB');
            $table->charset('utf8mb4');
            $table->collation('utf8mb4_unicode_ci');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deceased');
    }
};
