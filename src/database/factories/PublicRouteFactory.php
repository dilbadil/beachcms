<?php

namespace Database\Factories;

use App\Models\Module;
use App\Models\PublicRoute;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<PublicRoute> */
class PublicRouteFactory extends Factory
{
    public function definition(): array
    {
        return ['module_id' => Module::factory(), 'path' => '/'.fake()->unique()->lexify('module-????????')];
    }
}
