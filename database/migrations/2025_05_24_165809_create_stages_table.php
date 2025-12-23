<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('stages', function (Blueprint $table) {
            $table->id();
            $table->string('Poste');
            $table->string('Localisation');
            $table->date('Date_Annonce')->nullable();
            $table->text('Compétences_Techniques')->nullable();
            $table->text('Compétences_Comportementales')->nullable();
            $table->text('Conditions')->nullable();
            $table->date('Date_Début')->nullable();
            $table->date('Date_Fin')->nullable(); // Corrigé: 'Fin_Début' -> 'Date_Fin'
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('stages');
    }
};