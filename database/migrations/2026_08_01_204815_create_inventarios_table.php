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
    Schema::create('inventarios', function (Blueprint $table) {
        $table->id();
        $table->string('sku');
        $table->integer('cantidad');
        $table->string('metro')->nullable(); // nullable por si un producto no tiene metro asignado
        $table->string('fecha')->nullable();
        $table->timestamps(); // Crea created_at y updated_at automáticamente
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventarios');
    }
};
