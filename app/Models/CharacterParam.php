<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CharacterParam extends Model
{
    protected $fillable = [
        'character_id',
        'strength',
        'dexterity',
        'constitution',
        'intelligence',
        'wisdom',
        'charisma',
        'inspiration',
        'proficiency_bonus',
        'passive_wisdom',
        'armor_class',
        'initiative',
        'speed',
    ];

    protected function casts(): array
    {
        return [
            'inspiration' => 'boolean',
        ];
    }

    public function character(): BelongsTo
    {
        return $this->belongsTo(Character::class);
    }
}
