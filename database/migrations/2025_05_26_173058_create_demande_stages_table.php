<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::create('demande_stages', function (Blueprint $table) {
        $table->id();
        $table->string('cin');
        $table->text('lettre_de_motivation');
        $table->string('CV');
        $table->string('statut')->default('en attente');
        $table->date('date_soumission')->default(now());
         $table->date('date_debut')->nullable(); // Ajouter date de début
        $table->date('date_fin')->nullable();   // Ajouter date de fin
        $table->string('email');
        $table->string('telephone', 20);
        $table->string('domaine')->nullable();
        $table->string('first_name'); // Nouveau champ
        $table->string('last_name');  // Nouveau champ
        $table->string('city');       // Nouveau champ
        $table->text('message')->nullable(); // Nouveau champ, optionnel
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('stage_id')->nullable()->constrained('stages')->onDelete('cascade');
         $table->foreignId('service_id')->nullable()->constrained('services')->onDelete('set null');
        $table->timestamps();
    });
}

    public function down()
    {
        Schema::dropIfExists('demande_stages');
    }
};