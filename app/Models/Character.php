<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Character extends Model
{
    protected $fillable = [
        'name',
        'class_id',
        'level',
        'param_id',
        'background_id',
        'gamer_id',
        'race_id',
        'saving_throws',
        'max_hp',
        'current_hp',
        'temp_hp',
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

    public function dndClass(): BelongsTo
    {
        return $this->belongsTo(DndClass::class, 'class_id');
    }

    public function param(): HasOne
    {
        return $this->hasOne(CharacterParam::class, 'character_id');
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class);
    }

    public function getTitleAttribute(): string
    {
        return $this->name;
    }
}
