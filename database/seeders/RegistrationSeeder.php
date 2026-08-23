<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RegistrationSeeder extends Seeder
{
    public function run(): void
    {
        $userIds = DB::table('users')->where('role', 'participant')->pluck('id')->toArray();

        if (empty($userIds)) {
            $this->command->warn('Aucun participant trouvé, RegistrationSeeder ignoré.');
            return;
        }

        Event::chunk(50, function ($events) use ($userIds) {
            $rows = [];
            $now = now();

            foreach ($events as $event) {
                $registrationCount = min(
                    fake()->numberBetween(5, 150),
                    $event->max_capacity,
                    count($userIds)
                );

                if ($registrationCount <= 0) {
                    continue;
                }

                $chosenUsers = fake()->randomElements($userIds, $registrationCount);

                foreach ($chosenUsers as $userId) {
                    $rows[] = [
                        'event_id'   => $event->id,
                        'user_id'    => $userId,
                        'status'     => fake()->randomElement(['confirmed', 'confirmed', 'confirmed', 'cancelled']),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }

            // Insertion par sous-lots pour éviter les erreurs de paquet trop volumineux
            foreach (array_chunk($rows, 500) as $batch) {
                DB::table('registrations')->insert($batch);
            }
        });
    }
}