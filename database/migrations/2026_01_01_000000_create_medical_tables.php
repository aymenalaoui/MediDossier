<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('numero', 20)->nullable()->unique();
            $table->string('nom', 80);
            $table->string('prenom', 80);
            $table->date('date_naissance');
            $table->enum('sexe', ['M', 'F']);
            $table->string('telephone', 20);
            $table->string('email', 150)->nullable()->unique();
            $table->string('adresse')->nullable();
            $table->string('groupe_sanguin', 3)->nullable();
            $table->date('date_inscription');
            $table->timestamps();
            $table->index(['nom', 'prenom']);
        });

        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->string('nom', 80);
            $table->string('prenom', 80);
            $table->string('specialite', 100);
            $table->string('telephone', 20);
            $table->string('email', 150)->unique();
            $table->string('identifiant_pro', 30)->unique();
            $table->enum('disponibilite', ['disponible', 'occupe', 'absent'])->default('disponible');
            $table->timestamps();
        });

        Schema::create('medical_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->unique()->constrained()->restrictOnDelete();
            $table->string('numero', 20)->nullable()->unique();
            $table->date('date_creation');
            $table->text('antecedents')->nullable();
            $table->text('allergies')->nullable();
            $table->text('maladies_chroniques')->nullable();
            $table->text('informations')->nullable();
            $table->timestamps();
        });

        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->restrictOnDelete();
            $table->foreignId('doctor_id')->constrained()->restrictOnDelete();
            $table->dateTime('date_heure')->index();
            $table->string('motif');
            $table->text('diagnostic')->nullable();
            $table->text('observations')->nullable();
            $table->enum('statut', ['programmee', 'en_cours', 'terminee', 'annulee'])->default('programmee');
            $table->timestamps();
        });

        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consultation_id')->constrained()->restrictOnDelete();
            $table->date('date_prescription');
            $table->text('instructions')->nullable();
            $table->timestamps();
        });

        Schema::create('prescription_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prescription_id')->constrained()->cascadeOnDelete();
            $table->string('medicament', 150);
            $table->string('posologie', 150);
            $table->string('duree', 80);
            $table->timestamps();
        });

        Schema::create('role_permissions', function (Blueprint $table) {
            $table->id();
            $table->string('role', 20);
            $table->string('permission', 50);
            $table->timestamps();
            $table->unique(['role', 'permission']);
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->string('cle', 50)->primary();
            $table->string('valeur')->nullable();
            $table->timestamps();
        });

        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('description');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['activities', 'settings', 'role_permissions', 'prescription_items', 'prescriptions', 'consultations', 'medical_records', 'doctors', 'patients'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
