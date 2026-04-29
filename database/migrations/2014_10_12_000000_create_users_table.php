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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
              $table->string('role')->default('patient');
               $table->boolean('blocked')->default(0);
            $table->date('date_naissance')->nullable();
             $table->string('adresse')->nullable();
             $table->string('sexe')->nullable();
             $table->string('groupe_sanguin')->nullable();
             $table->string('poids')->nullable();
             $table->string('taille')->nullable();
             $table->string('contact_urgence')->nullable();
             $table->string('numero_securite_sociale')->nullable();
             $table->string('numero_ordre')->nullable();
             $table->string('biographie')->nullable();
             $table->string('disponibilite')->nullable();
             $table->string('tarif_consultation')->nullable();
             $table->string('experience_annee')->nullable();
             $table->string('note_moyenne')->nullable();
              $table->string('date_creation')->nullable();
              $table->string('antecedents_medicaux')->nullable();
              $table->string('allergies')->nullable();
              $table->string('historique')->nullable();
              $table->string('description')->nullable();
              $table->date('date')->nullable();
              $table->string('gravite')->nullable();
              $table->string('docteurId')->nullable();
              $table->string('medicaments')->nullable();
              $table->string('dossage')->nullable();
              $table->string('duree_traitement')->nullable();
              $table->string('instructions')->nullable();
              $table->string('heure')->nullable();
              $table->string('statut')->nullable();
              $table->string('motif')->nullable();
              $table->string('type_consultation')->nullable();
              $table->string('lien_visio')->nullable();
              $table->string('remarques')->nullable();
              $table->string('montant')->nullable();
              $table->string('date_paiement')->nullable();
              $table->string('methode_paiment')->nullable();
              $table->string('reference_transaction')->nullable();
              
              $table->string('numero_police')->nullable();
              $table->string('taux_remboursement')->nullable();
              $table->string('plafond_annuel')->nullable();
              $table->string('contenu')->nullable();
              $table->string('date_envoi')->nullable();
              $table->string('lu')->nullable();
              $table->string('type_message')->nullable();
            $table->string('type_maladie')->nullable();
             $table->string('medecin_id')->nullable();
              

            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
