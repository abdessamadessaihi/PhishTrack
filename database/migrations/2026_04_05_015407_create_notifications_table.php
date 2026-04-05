<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('titre');
            $table->string('message');
            $table->string('type')->default('info');
            $table->string('icon')->default('🔔');
            $table->boolean('lu')->default(false);
            $table->unsignedBigInteger('incident_id')->nullable();
            $table->timestamps();

            // Clés étrangères sans contraintes strictes
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};