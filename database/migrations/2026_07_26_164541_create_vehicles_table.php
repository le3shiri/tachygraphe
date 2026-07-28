<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->onDelete('cascade');
            $table->string('plate')->unique();
            $table->string('type')->default('camion'); // camion, autocar, utilitaire
            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->year('year')->nullable();
            $table->string('vin')->nullable();
            $table->string('tachograph_type')->nullable(); // numérique, intelligent
            $table->string('tachograph_serial')->nullable();
            $table->date('last_check_date')->nullable();
            $table->date('next_check_date')->nullable();
            $table->string('status')->default('conforme'); // conforme, non_conforme, en_attente
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
