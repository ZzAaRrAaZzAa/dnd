<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Character extends Model
{
    protected $fillable = [
        'name',
        'class',
        'level',
        'background_id',
        'gamer_id',
        'race_id',
        'strength',
        'dexterity',
        'constitution',
        'intelligence',
        'wisdom',
        'charisma',
        'inspiration',
        'proficiency_bonus',
        'saving_throws',
        'passive_wisdom',
        'armor_class',
        'initiative',
        'speed',
        'max_hp',
        'current_hp',
        'temp_hp',
        'hit_dice',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'saving_throws' => 'array',
            'inspiration' => 'boolean',
        ];
    }

    public function gamer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'gamer_id');
    }

    public function getTitleAttribute(): string
    {
        return $this->name;
    }
}
