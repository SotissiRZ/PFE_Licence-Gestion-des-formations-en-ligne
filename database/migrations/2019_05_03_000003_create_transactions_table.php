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
      
        Schema::create('Paiements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('formation_id')->nullable();
            $table->enum('type', ['premium', 'formation']);
            $table->string('paddle_id')->unique();
            $table->string('invoice_number')->nullable();
            $table->string('status');
            $table->decimal('prix');
            $table->string('currency', 3);
            $table->timestamp('billed_at');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('formation_id')->references('id')->on('FormationInteractives')->onDelete('set null');
        });

        Schema::create('UserNotifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('formation_id')->nullable();
            $table->string('message');
            $table->timestamps();

            $table->foreign('formation_id')->references('id')->on('FormationInteractives')->onDelete('set null');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('SystemeNotifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('formation_id');
            $table->string('message');
            $table->timestamps();
            
            $table->foreign('formation_id')->references('id')->on('FormationInteractives')->onDelete('set null');
            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    

    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Paiements');
        Schema::dropIfExists('UserNotifications');
        Schema::dropIfExists('SystemeNotifications');

    }
};
