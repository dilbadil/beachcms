<?php

namespace Database\Seeders;

use App\Models\Module;
use Illuminate\Database\Seeder;

class FieldDefinitionSeeder extends Seeder
{
    public function run(): void
    {
        $module = Module::where('name', 'Articles')->firstOrFail();
        $module->fields()->firstOrCreate(['key' => 'summary'], ['label' => 'Summary', 'type' => 'textarea']);
    }
}
