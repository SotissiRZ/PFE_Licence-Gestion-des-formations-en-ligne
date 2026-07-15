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
        
       

        Schema::create('Dispenser', function (Blueprint $table) {
            $table->id("id"); 
            $table->unsignedInteger("Instituteur_id");
            $table->foreign("Instituteur_id")->references('id')->on('users');
            $table->unsignedInteger("Formation_id");
            $table->foreign("Formation_id")->references('id')->on('FormationInteractives');
            $table->timestamps();
        });

        Schema::create('cours', function (Blueprint $table) {
            $table->id("id");
            $table->string("Catégorie");
            $table->string("Domaine");
            $table->string("Format");
            $table->text("Contenu");
            $table->text("Miniature");
            $table->text("Titre");
            $table->string("Langue");
            $table->string("Niveau");
            $table->double("Prix");
            $table->longText("Description");
            $table->string("Mail_Instituteur");
            $table->foreign("Mail_Instituteur")->references('Mail_Instituteur')->on('cours');
            $table->unsignedBigInteger('user_id')->nullable(); 
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedBigInteger('views')->default(0);
            $table->unsignedBigInteger('likes')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cours');
        Schema::dropIfExists('Dispenser');

    }
};
