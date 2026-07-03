<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */

    public function run(): void
    {
        User::factory()
            ->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => bcrypt('password')
            ]);

        $event = \App\Models\Event::create([
            'title' => 'Drinkaria #2',
            'date' => now()->addDays(7),
            'time' => '20:00:00',
            'location' => 'Casa do JP',
            'total_cost' => 450.00,
            'is_active' => true,
        ]);

        $drinks = [
            [
                'name' => 'Cafuné',
                'description' => 'Cachaça, Cynar, Limão, Xarope de Gengibre, Hortelã e Guaraná Zero',
                'profile' => 'Complexo e Terroso',
                'color_theme' => '#F59E0B',
            ],
            [
                'name' => 'Mojito',
                'description' => 'Rum Branco, Limão, Açúcar, Hortelã e Água com Gás',
                'profile' => 'Refrescante e Herbáceo',
                'color_theme' => '#10B981',
            ],
            [
                'name' => 'Daiquiri',
                'description' => 'Rum Branco, Limão e Açúcar',
                'profile' => 'Cítrico e Seco',
                'color_theme' => '#FBBF24',
            ],
            [
                'name' => 'Macunaíma',
                'description' => 'Cachaça, Limão, Açúcar e Cynar',
                'profile' => 'Amargo e Robusto',
                'color_theme' => '#EA580C',
            ],
        ];

        foreach ($drinks as $drinkData) {
            $drink = \App\Models\Drink::create($drinkData);
            $event->drinks()->attach($drink->id);
        }
    }
}
