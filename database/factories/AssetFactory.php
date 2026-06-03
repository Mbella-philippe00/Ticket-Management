<?php

namespace Database\Factories;

use App\Enums\AssetStatus;
use App\Enums\AssetType;
use Illuminate\Database\Eloquent\Factories\Factory;

class AssetFactory extends Factory
{
    public function definition(): array
    {
        return [
            'asset_tag' => 'AST-' . fake()->unique()->randomNumber(5),
            'name' => fake()->word() . ' ' . fake()->word(),
            'type' => fake()->randomElement(AssetType::cases()),
            'brand' => fake()->company(),
            'model' => fake()->bothify('Model-####??'),
            'serial_number' => fake()->uuid(),
            'status' => fake()->randomElement(AssetStatus::cases()),
        ];
    }
}
