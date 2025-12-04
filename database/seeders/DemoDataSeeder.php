<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Car;
use App\Models\ComfortCategory;
use App\Models\Position;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Создаем категории комфорта
        $cat1 = ComfortCategory::create(['name' => 'Эконом']);
        $cat2 = ComfortCategory::create(['name' => 'Комфорт']);
        $cat3 = ComfortCategory::create(['name' => 'Бизнес']);
        $this->command->info('Категории комфорта созданы.');

        // 2. Создаем должности
        $pos1 = Position::create(['name' => 'Сотрудник']);
        $pos2 = Position::create(['name' => 'Менеджер']);
        $this->command->info('Должности созданы.');

        // 3. Связываем должности и категории
        $pos1->comfortCategories()->attach([$cat1->id, $cat2->id]);
        $pos2->comfortCategories()->attach([$cat2->id, $cat3->id]);
        $this->command->info('Должности и категории комфорта связаны.');

        // 4. Создаем автомобили с водителями
        Car::factory(3)->for($cat1)->create();
        Car::factory(4)->for($cat2)->create();
        Car::factory(3)->for($cat3)->create();
        $this->command->info('Автомобили и водители созданы.');

        // 5. Создаем пользователей
        $user1 = User::create([
            'name' => 'Тестовый Сотрудник',
            'email' => 'user@test.com',
            'password' => Hash::make('password'),
            'position_id' => $pos1->id,
        ]);

        $user2 = User::create([
            'name' => 'Тестовый Менеджер',
            'email' => 'manager@test.com',
            'password' => Hash::make('password'),
            'position_id' => $pos2->id,
        ]);
        $this->command->info('Тестовые пользователи созданы (user@test.com, manager@test.com). Пароль: password');

        // 7. Создаем API-токены для пользователей
        $token1 = $user1->createToken('user-token')->plainTextToken;
        $token2 = $user2->createToken('manager-token')->plainTextToken;
        $this->command->info('--- API Токены (сохраните их) ---');
        $this->command->line('Сотрудник (user@test.com): ' . $token1);
        $this->command->line('Менеджер (manager@test.com): ' . $token2);
        $this->command->info('---------------------------------');

        // 8. Создаем несколько бронирований
        // Бронирование в прошлом
        Booking::factory()->create([
            'user_id' => $user1->id,
            'car_id' => Car::where('comfort_category_id', $cat1->id)->first()->id,
            'start_time' => Carbon::now()->subDays(5),
            'end_time' => Carbon::now()->subDays(5)->addHours(3),
        ]);

        // Бронирование в будущем, которое будет мешать запросу
        Booking::factory()->create([
            'user_id' => $user2->id,
            'car_id' => Car::where('comfort_category_id', $cat3->id)->first()->id,
            'start_time' => Carbon::now()->addDay(),
            'end_time' => Carbon::now()->addDay()->addHours(2),
        ]);

        // Еще одно бронирование в будущем
        Booking::factory()->create([
            'user_id' => $user1->id,
            'car_id' => Car::where('comfort_category_id', $cat2->id)->first()->id,
            'start_time' => Carbon::now()->addDays(2),
            'end_time' => Carbon::now()->addDays(2)->addHours(4),
        ]);
        $this->command->info('Созданы демонстрационные бронирования.');
    }
}
