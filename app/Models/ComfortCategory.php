<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ComfortCategory extends Model
{
    use HasFactory;
    protected $fillable = ['name'];

    /**
     * Получить должности, которым доступна эта категория комфорта.
     */
    public function positions(): BelongsToMany
    {
        return $this->belongsToMany(Position::class, 'position_comfort_category');
    }

    /**
     * Получить автомобили этой категории комфорта.
     */
    public function cars(): HasMany
    {
        return $this->hasMany(Car::class);
    }
}
