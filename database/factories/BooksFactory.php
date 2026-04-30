<?php

namespace Database\Factories;

use App\Models\Books;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Books>
 */
class BooksFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'judul' => $this->fake()->sentence(3),
            'penulis' => $this->fake()->name(),
            'harga' => $this->fake()->randomFloat(2, 10, 100),
            'stock' => $this->fake()->numberBetween(0, 100),
        ];
    }
}
