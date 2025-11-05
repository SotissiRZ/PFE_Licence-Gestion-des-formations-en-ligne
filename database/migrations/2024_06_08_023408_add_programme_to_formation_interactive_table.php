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
        
            Schema::table('formationinteractives', function (Blueprint $table) {
                $table->string('programme')->nullable(); // Colonne pour stocker le programme des formation
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('formationinteractives', function (Blueprint $table) {
            $table->dropColumn('programme');
        });
    }
};
