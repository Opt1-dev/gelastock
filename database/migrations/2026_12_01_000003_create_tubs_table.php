<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Cubetas: cada una lleva una etiqueta con un código QR único.
     */
    public function up(): void
    {
        Schema::create('tubs', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique(); // contenido del QR, p. ej. GS-C-7K2M9QXA
            $table->foreignId('batch_id')->constrained('batches')->restrictOnDelete();
            // null mientras la cubeta está "pendiente" (etiquetada pero sin entrada en almacén)
            $table->foreignId('location_id')->nullable()->constrained('locations')->restrictOnDelete();
            // pendiente | stock | vitrina | vacia | merma
            $table->string('status', 20)->default('pendiente');
            $table->timestamps();

            $table->index(['location_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tubs');
    }
};
