<?php

namespace Database\Factories;

use App\Models\FieldDefinition;
use App\Models\Module;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<FieldDefinition> */
class FieldDefinitionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'module_id' => Module::factory(),
            'key' => fake()->unique()->lexify('field_????????'),
            'label' => fake()->words(2, true),
            'type' => 'text',
            'is_required' => false,
            'sort_order' => 0,
        ];
    }
}
