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
        Schema::create('characters', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->tinyInteger('level')->unsigned()->default(1);
            $table->unsignedBigInteger('class_id')->nullable();
            $table->unsignedBigInteger('param_id')->nullable();
            $table->unsignedBigInteger('gamer_id')->nullable();
            $table->unsignedBigInteger('background_id')->nullable();
            $table->unsignedBigInteger('race_id')->nullable();
            
            // Здоровье
            $table->smallInteger('max_hp')->unsigned();
            $table->smallInteger('current_hp')->unsigned();
            $table->smallInteger('temp_hp')->unsigned();
            
            $table->string('image')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('characters');
    }
};

