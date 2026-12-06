<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Sabores de helado.
     */
    public function up(): void
    {
        Schema::create('flavors', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80)->unique();
            $table->string('allergens')->nullable(); // lista separada por comas
            $table->string('color', 7)->default('#F9A8D4'); // color para gráficas
            $table->unsignedInteger('min_stock')->default(0); // cubetas mínimas
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flavors');
    }
};
