<?php

namespace Database\Seeders;

use App\Models\Module;
use Illuminate\Database\Seeder;

class PublicRouteSeeder extends Seeder
{
    public function run(): void
    {
        $module = Module::where('name', 'Articles')->firstOrFail();
        $module->publicRoute()->firstOrCreate([], ['path' => '/articles']);
    }
}
