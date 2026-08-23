<?php

namespace Database\Factories;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    public function definition(): array
    {
        $date = fake()->boolean(70)
            ? fake()->dateTimeBetween('now', '+6 months')
            : fake()->dateTimeBetween('-6 months', '-1 day');

        $isPast = Carbon::parse($date)->isPast();

        return [
            'title'        => ucfirst(fake()->words(4, true)),
            'description'  => fake()->paragraphs(3, true),
            'date'         => $date->format('Y-m-d'),
            'time'         => fake()->time('H:i'),
            'location'     => fake()->city().' - '.fake()->streetName(),
            'max_capacity' => fake()->numberBetween(20, 500),
            'category'     => fake()->randomElement(['conference', 'workshop', 'seminar', 'social']),
            'image'        => 'https://picsum.photos/seed/'.fake()->unique()->numberBetween(1, 999999).'/800/500',
            'status'       => $isPast ? 'completed' : 'upcoming',
            'created_by'   => User::where('role', 'admin')->inRandomOrder()->value('id'),
        ];
    }
}