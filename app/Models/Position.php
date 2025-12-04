<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Position extends Model
{
    use HasFactory;
    protected $fillable = ['name'];

    /**
     * Получить пользователей, относящихся к этой должности.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Получить категории комфорта, доступные этой должности.
     */
    public function comfortCategories(): BelongsToMany
    {
        return $this->belongsToMany(ComfortCategory::class, 'position_comfort_category');
    }
}
