<?php

namespace Database\Seeders;

use App\Models\Module;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ModuleSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $module = Module::firstOrCreate(['name' => 'Articles']);
            $module->publicRoute()->firstOrCreate([], ['path' => '/articles']);
        });

        $this->call(FieldDefinitionSeeder::class);
    }
}
