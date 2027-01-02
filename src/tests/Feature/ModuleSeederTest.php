<?php

namespace Tests\Feature;

use Database\Seeders\ModuleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModuleSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_sample_module_can_be_seeded_twice(): void
    {
        $this->seed(ModuleSeeder::class);
        $this->seed(ModuleSeeder::class);

        $this->assertDatabaseCount('modules', 1);
        $this->assertDatabaseCount('public_routes', 1);
        $this->assertDatabaseCount('field_definitions', 1);
    }
}
