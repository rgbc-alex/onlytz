<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'car_id', 'start_time', 'end_time'];

    /**
     * Получить пользователя, который сделал бронирование.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Получить автомобиль, который был забронирован.
     */
    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }
}
