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
        // Foreign keys for character_params table
        Schema::table('character_params', function (Blueprint $table) {
            $table->foreign('character_id')->references('id')->on('characters')->onDelete('cascade');
        });

        // Foreign keys for characters table
        Schema::table('characters', function (Blueprint $table) {
            $table->foreign('class_id')->references('id')->on('dnd_classes')->onDelete('set null');
            $table->foreign('param_id')->references('id')->on('character_params')->onDelete('set null');
            // $table->foreign('background_id')->references('id')->on('backgrounds')->onDelete('set null');
            // $table->foreign('gamer_id')->references('id')->on('users')->onDelete('cascade');
            // $table->foreign('race_id')->references('id')->on('races')->onDelete('set null');
        });

        // Foreign keys for character_skill table
        Schema::table('character_skill', function (Blueprint $table) {
            $table->foreign('character_id')->references('id')->on('characters')->onDelete('cascade');
            $table->foreign('skill_id')->references('id')->on('skills')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('character_skill', function (Blueprint $table) {
            $table->dropForeign(['character_id']);
            $table->dropForeign(['skill_id']);
        });

        Schema::table('characters', function (Blueprint $table) {
            $table->dropForeign(['class_id']);
            $table->dropForeign(['param_id']);
            // $table->dropForeign(['background_id']);
            // $table->dropForeign(['gamer_id']);
            // $table->dropForeign(['race_id']);
        });

        Schema::table('character_params', function (Blueprint $table) {
            $table->dropForeign(['character_id']);
        });
    }
};
