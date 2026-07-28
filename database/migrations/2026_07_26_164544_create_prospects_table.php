<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prospects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('company')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('source')->default('telephone'); // google, facebook, whatsapp, telephone, email
            $table->string('status')->default('nouveau'); // nouveau, contacte, devis_envoye, gagne, perdu
            $table->text('notes')->nullable();
            $table->date('next_followup')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // commercial
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prospects');
    }
};
