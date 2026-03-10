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
        Schema::create('battles', function (Blueprint $table) {
            $table->id();
            $table->integer('kratos_health');
            $table->integer('kratos_strength');
            $table->integer('kratos_defence');
            $table->integer('kratos_speed');
            $table->integer('kratos_luck');
            $table->integer('monster_health');
            $table->integer('monster_strength');
            $table->integer('monster_defence');
            $table->integer('monster_speed');
            $table->integer('monster_luck');
            $table->string('winner')->nullable();
            $table->integer('turns_played')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('battles');
    }
};
