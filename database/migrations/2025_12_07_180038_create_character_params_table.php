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
        Schema::create('character_params', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('character_id');
            
            // Характеристики (1-20)
            $table->tinyInteger('strength')->unsigned();
            $table->tinyInteger('dexterity')->unsigned();
            $table->tinyInteger('constitution')->unsigned();
            $table->tinyInteger('intelligence')->unsigned();
            $table->tinyInteger('wisdom')->unsigned();
            $table->tinyInteger('charisma')->unsigned();
            
            $table->boolean('inspiration')->default(false);
            $table->tinyInteger('proficiency_bonus')->unsigned();
            $table->tinyInteger('passive_wisdom')->unsigned();
            $table->tinyInteger('armor_class')->unsigned();
            $table->integer('initiative')->default(0);
            $table->tinyInteger('speed')->unsigned();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('character_params');
    }
};
