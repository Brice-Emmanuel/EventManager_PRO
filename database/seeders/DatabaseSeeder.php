<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Comptes fixes
        User::factory()->create([
            'name'  => 'Admin',
            'email' => 'admin@example.com',
            'role'  => 'admin',
        ]);

        User::factory()->create([
            'name'  => 'Participant Test',
            'email' => 'participant@example.com',
            'role'  => 'participant',
        ]);

        // 1000 participants - insertion en masse, mot de passe hashé une seule fois
        $hashedPassword = Hash::make('password');
        $now = now();
        $batchSize = 500;
        $total = 1000;

        for ($i = 0; $i < $total; $i += $batchSize) {
            $rows = [];
            for ($j = 0; $j < $batchSize; $j++) {
                $rows[] = [
                    'name'       => fake()->name(),
                    'email'      => fake()->unique()->safeEmail(),
                    'phone'      => fake()->numerify('6########'),
                    'password'   => $hashedPassword,
                    'role'       => 'participant',
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            DB::table('users')->insert($rows);
        }

        // 4000 événements
        Event::factory()->count(4000)->create();

        // Inscriptions
        $this->call(RegistrationSeeder::class);
    }
}