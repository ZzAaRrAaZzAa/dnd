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
            
            $table->enum('class', [
                'Barbarian',
                'Bard',
                'Cleric',
                'Druid',
                'Fighter',
                'Monk',
                'Paladin',
                'Ranger',
                'Rogue',
                'Sorcerer',
                'Warlock',
                'Wizard'
            ]);
            
            $table->tinyInteger('level')->unsigned()->default(1);
            $table->foreignId('background_id')->nullable()->constrained('backgrounds')->onDelete('set null');
            $table->foreignId('gamer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('race_id')->nullable()->constrained('races')->onDelete('set null');
            
            // Характеристики (1-20)
            $table->tinyInteger('strength')->unsigned();
            $table->tinyInteger('dexterity')->unsigned();
            $table->tinyInteger('constitution')->unsigned();
            $table->tinyInteger('intelligence')->unsigned();
            $table->tinyInteger('wisdom')->unsigned();
            $table->tinyInteger('charisma')->unsigned();
            
            $table->boolean('inspiration')->default(false);
            $table->tinyInteger('proficiency_bonus')->unsigned();
            $table->json('saving_throws')->nullable();
            $table->tinyInteger('passive_wisdom')->unsigned();
            $table->tinyInteger('armor_class')->unsigned();
            $table->integer('initiative')->default(0);
            $table->tinyInteger('speed')->unsigned();
            
            // Здоровье
            $table->smallInteger('max_hp')->unsigned();
            $table->smallInteger('current_hp')->unsigned();
            $table->smallInteger('temp_hp')->unsigned();
            
            $table->enum('hit_dice', ['d12', 'd10', 'd8', 'd6']);
            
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
