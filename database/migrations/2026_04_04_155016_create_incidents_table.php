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
        Schema::create('incidents', function (Blueprint $table) {
          $table->id();
            $table->string('titre');
            $table->text('description');
            $table->string('type'); // phishing, spam, fraude...
            $table->enum('statut', ['nouveau', 'en_cours', 'resolu'])
                  ->default('nouveau');
            $table->enum('priorite', ['faible', 'moyenne', 'haute'])
                  ->default('moyenne');
            $table->string('url_suspecte')->nullable();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('categorie_id')->constrained('categories')
                  ->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incidents');
    }
};
