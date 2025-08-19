<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Organization;
use App\Models\Phone;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::transaction(function () {
            User::factory()->create([
                'name' => 'Test User',
                'api_token' => 'test',
            ]);

            $food = Activity::query()->create(['name' => 'Еда']);
            $meat = Activity::query()->create(['name' => 'Мясная продукция', 'parent_id' => $food->id]);
            $dairy = Activity::query()->create(['name' => 'Молочная продукция', 'parent_id' => $food->id]);

            $cars = Activity::query()->create(['name' => 'Автомобили']);
            $trucks = Activity::query()->create(['name' => 'Грузовые', 'parent_id' => $cars->id]);
            $passenger = Activity::query()->create(['name' => 'Легковые', 'parent_id' => $cars->id]);
            $parts = Activity::query()->create(['name' => 'Запчасти', 'parent_id' => $passenger->id]);
            $accessories = Activity::query()->create(['name' => 'Аксессуары', 'parent_id' => $passenger->id]);

            // Organization 1
            $organization1 = Organization::query()->create([
                'name' => 'ООО “Рога и Копыта”'
            ]);

            $building1 = $organization1->building()->create([
                'address' => [
                    'city' => 'Москва',
                    'street' => 'Ленина',
                    'house' => '1',
                    'office' => '3'
                ],
                'latitude' => '55.7558',
                'longitude' => '37.6173',
            ]);

            $phones1 = ['2-222-222', '3-333-333', '8-923-666-13-13'];
            foreach ($phones1 as $number) {
                Phone::query()->create([
                    'organization_id' => $organization1->id,
                    'number' => $number,
                ]);
            }

            $organization1->activities()->attach([$meat->id, $dairy->id]);

            // Organization 2
            $organization2 = Organization::query()->create([
                'name' => 'ООО “Noodle & Bun”'
            ]);
            $building2 = $organization2->building()->create([
                'address' => [
                    'city' => 'Санкт-Петербург',
                    'street' => 'Лиговский',
                    'house' => '2',
                    'office' => '4'
                ],
                'latitude' => '59.9288',
                'longitude' => '30.3583',
            ]);

            $phones2 = ['4-444-444', '5-555-555', '8-927-664-12-13'];
            foreach ($phones2 as $number) {
                Phone::query()->create([
                    'organization_id' => $organization2->id,
                    'number' => $number,
                ]);
            }

            $organization2->activities()->attach([$accessories->id, $parts->id]);
        });
    }
}
