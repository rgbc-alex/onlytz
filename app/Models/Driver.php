<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Driver extends Model
{
    use HasFactory;
    protected $fillable = ['name'];

    /**
     * Получить автомобили, закрепленные за этим водителем.
     */
    public function cars(): HasMany
    {
        return $this->hasMany(Car::class);
    }
}
