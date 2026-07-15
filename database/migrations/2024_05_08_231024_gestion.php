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
        Schema::create('formationInteractives', function (Blueprint $table) {
            $table->id("id");
            $table->string("Domaine");
            $table->string("Titre");
            $table->double("Prix");
            $table->integer("Nb_séances");
            $table->string("Image");
            $table->string("Mail_Instituteur");
            $table->string('programme')->nullable(); 
            $table->text("Description");
            $table->timestamps();
        });

        Schema::create('Inscriptions', function (Blueprint $table) {
            $table->id("id"); 
            $table->string("Mail_Instituteur"); 
            $table->string("Collaborateur"); 
            $table->string("Apprenant"); 
            $table->date("Start_Date"); 
            $table->integer("Nb_séances"); 
            $table->date("End_Date");
            $table->unsignedInteger("Formation_id");
            $table->foreign("Formation_id")->references('id')->on('FormationInteractives');
            $table->timestamps();
            $table->renameColumn('created_at', 'Date_inscription');
        });

        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formationInteractives');
        Schema::dropIfExists('Inscriptions');

    }
};
