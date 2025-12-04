<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Car;
use App\Models\Booking;
use Carbon\Carbon;

class CarAvailabilityController extends Controller
{
    /**
     * Получить список доступных автомобилей для текущего пользователя на запланированное время.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getAvailableCars(Request $request)
    {
        // 1. Валидация входных данных
        $request->validate([
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'model' => 'sometimes|string',
            'comfort_category_id' => 'sometimes|exists:comfort_categories,id',
        ]);

        $startTime = Carbon::parse($request->input('start_time'));
        $endTime = Carbon::parse($request->input('end_time'));

        $user = Auth::user();

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        // 2. Получение доступных категорий комфорта для должности пользователя
        $allowedComfortCategoryIds = $user->position->comfortCategories->pluck('id')->toArray();

        // 3. Найти автомобили, которые НЕ забронированы в указанный период
        // Сначала получаем ID автомобилей, которые забронированы в указанный интервал
        $bookedCarIds = Booking::where(function ($query) use ($startTime, $endTime) {
            $query->whereBetween('start_time', [$startTime, $endTime])
                  ->orWhereBetween('end_time', [$startTime, $endTime])
                  ->orWhere(function ($query) use ($startTime, $endTime) {
                      $query->where('start_time', '<', $startTime)
                            ->where('end_time', '>', $endTime);
                  });
        })->pluck('car_id')->toArray();

        // 4. Запрос доступных автомобилей
        $availableCars = Car::with('driver', 'comfortCategory')
            ->whereNotIn('id', $bookedCarIds)
            ->whereIn('comfort_category_id', $allowedComfortCategoryIds);

        // 5. Применение фильтров по модели автомобиля и категории комфорта (если предоставлены)
        if ($request->has('model')) {
            $availableCars->where('model', 'like', '%' . $request->input('model') . '%');
        }

        if ($request->has('comfort_category_id')) {
            $availableCars->where('comfort_category_id', $request->input('comfort_category_id'));
        }

        return response()->json($availableCars->get());
    }
}
