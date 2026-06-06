<?php

namespace Database\Factories;

use App\Models\Author;
use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $prefix = fake()->randomElement([
            'El camino',
            'La sombra',
            'El secreto',
            'La memoria',
            'El viaje',
            'La casa',
            'El jardin',
            'La ciudad',
            'El ultimo dia',
            'La voz',
        ]);

        $suffix = fake()->randomElement([
            'del tiempo',
            'de la luna',
            'del destino',
            'de los recuerdos',
            'del silencio',
            'de la esperanza',
            'del invierno',
            'de la biblioteca',
            'del mar',
            'de las estrellas',
        ]);

        return [
            'title' => "{$prefix} {$suffix}",
            'year' => fake()->numberBetween(1950, 2024),
            'author_id' => Author::factory(),
        ];
    }
}
