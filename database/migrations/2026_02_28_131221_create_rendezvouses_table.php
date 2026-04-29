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
        Schema::create('rendezvouses', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->time('heure');
            $table->enum('statut', ['en_attente', 'confirme', 'annule', 'termine']);
           $table->string('motif');
           $table->string('type_consultation');
           $table->string('lien_visio');
           $table->text('remarques');
            $table->unsignedBigInteger('patient_id')->nullable();
           $table->unsignedBigInteger('medecin_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rendezvouses');
    }
};
