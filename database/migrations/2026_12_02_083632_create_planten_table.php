<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('planten', function (Blueprint $table) {
        $table->id();
        $table->string('nederlandse_naam');
        $table->string('latijnse_naam')->nullable();
        $table->unsignedInteger('prijs_in_centen');
        $table->unsignedInteger('voorraad')->default(0);
        $table->enum('standplaats', ['zon', 'schaduw']);
        $table->string('verzorgingstip')->nullable();
        $table->foreignId('afdeling_id')->constrained('afdelingen')->cascadeOnDelete();
        $table->foreignId('kweker_id')->constrained('kwekers')->cascadeOnDelete();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('planten');
    }
};
