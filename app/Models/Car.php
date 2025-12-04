<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Car extends Model
{
    use HasFactory;
    protected $fillable = ['model', 'driver_id', 'comfort_category_id'];

    /**
     * Получить водителя, закрепленного за этим автомобилем.
     */
    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    /**
     * Получить категорию комфорта этого автомобиля.
     */
    public function comfortCategory(): BelongsTo
    {
        return $this->belongsTo(ComfortCategory::class);
    }

    /**
     * Получить бронирования для этого автомобиля.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
