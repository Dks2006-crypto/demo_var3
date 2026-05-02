<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Администратор',
            'last_name' => 'Системный',
            'login' => 'admin',
            'email' => 'admin@restaurant.ru',
            'phone' => '+7(000)-000-00-00',
            'password' => bcrypt('restaurant'),
        ]);

        $ivanov = User::create([
            'name' => 'Иван',
            'last_name' => 'Иванов',
            'login' => 'иванов',
            'email' => 'ivanov@mail.ru',
            'phone' => '+7(999)-123-45-67',
            'password' => bcrypt('123456'),
        ]);

        $petrov = User::create([
            'name' => 'Пётр',
            'last_name' => 'Петров',
            'login' => 'петров',
            'email' => 'petrov@mail.ru',
            'phone' => '+7(999)-234-56-78',
            'password' => bcrypt('123456'),
        ]);

        Booking::create([
            'user_id' => $ivanov->id,
            'booking_date' => now()->addDays(3)->toDateString(),
            'booking_time' => '19:00',
            'guests_count' => 4,
            'contact_phone' => '+7(999)-123-45-67',
            'status' => 'new',
        ]);

        Booking::create([
            'user_id' => $ivanov->id,
            'booking_date' => now()->subDays(7)->toDateString(),
            'booking_time' => '20:30',
            'guests_count' => 2,
            'contact_phone' => '+7(999)-123-45-67',
            'status' => 'visited',
        ]);

        Booking::create([
            'user_id' => $petrov->id,
            'booking_date' => now()->addDays(1)->toDateString(),
            'booking_time' => '18:00',
            'guests_count' => 3,
            'contact_phone' => '+7(999)-234-56-78',
            'status' => 'new',
        ]);

        Booking::create([
            'user_id' => $petrov->id,
            'booking_date' => now()->subDays(14)->toDateString(),
            'booking_time' => '21:00',
            'guests_count' => 6,
            'contact_phone' => '+7(999)-234-56-78',
            'status' => 'visited',
            'review' => 'Очень понравилась атмосфера и кухня. Обязательно вернёмся!',
        ]);

        Booking::create([
            'user_id' => $petrov->id,
            'booking_date' => now()->subDays(2)->toDateString(),
            'booking_time' => '19:30',
            'guests_count' => 2,
            'contact_phone' => '+7(999)-234-56-78',
            'status' => 'cancelled',
        ]);
    }
}
