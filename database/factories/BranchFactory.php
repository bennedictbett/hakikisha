<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\Region;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Branch>
 */
class BranchFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'region_id' => Region::factory(),
            'company_id' => fn (array $attributes) => Region::find($attributes['region_id'])->company_id,
            'name' => fake()->unique()->city(),
        ];
    }
}
