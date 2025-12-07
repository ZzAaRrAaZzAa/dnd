<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DndClass extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'name',
        'hit_dice',
    ];

    public function characters(): HasMany
    {
        return $this->hasMany(Character::class, 'class_id');
    }
}
