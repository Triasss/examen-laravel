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
        Schema::create('inscription', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 100);
            $table->string('email', 100);
            $table->text('fitxer');
            $table->unsignedBigInteger('id_esdeveniment');
            $table->timestamps();

            // FK
            $table->foreign('id_esdeveniment')->references('id')->on('esdeveniments')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inscription');
    }
};
