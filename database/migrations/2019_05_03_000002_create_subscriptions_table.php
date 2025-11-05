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
        Schema::create('souscriptions', function (Blueprint $table) {
            $table->id();
            $table->timestamp('trial_starts_at')->nullable();
            $table->timestamp('trial_ends_at')->nullable();

            $table->unsignedInteger("transaction_id");
            $table->foreign("transaction_id")->references('id')->on('Paiements');
            $table->unsignedInteger("user_id");
            $table->foreign("user_id")->references('id')->on('users')->onDelete('set null');
            $table->timestamps();
        });

        Schema::table('paiements', function (Blueprint $table) {
            $table->string('provider')->after('currency');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('souscriptions');
    }
};
