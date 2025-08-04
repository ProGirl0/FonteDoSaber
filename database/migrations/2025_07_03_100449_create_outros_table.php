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
        Schema::create('outros', function (Blueprint $table) {
            $table->id();
            $table->decimal('cartao');
            $table->decimal('uniforme');
            $table->decimal('encargoDeProva');
            $table->foreignId('id_nivel')->constrained('levels')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('outros');
    }
};
