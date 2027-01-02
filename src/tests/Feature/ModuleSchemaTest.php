<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ModuleSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_field_keys_are_unique_within_a_module(): void
    {
        $teachers = $this->createModule('Teachers');
        $events = $this->createModule('Events');

        $this->createField($teachers, 'summary');
        $this->createField($events, 'summary');

        $this->expectException(UniqueConstraintViolationException::class);

        $this->createField($teachers, 'summary');
    }

    public function test_a_module_with_fields_cannot_be_deleted(): void
    {
        $module = $this->createModule('Teachers');
        $this->createField($module, 'summary');

        $this->expectException(QueryException::class);

        DB::table('modules')->delete($module);
    }

    public function test_deleting_an_empty_module_removes_its_assignments_and_route(): void
    {
        $module = $this->createModule('Teachers');
        DB::table('module_user')->insert(['module_id' => $module, 'user_id' => User::factory()->create()->id]);
        DB::table('public_routes')->insert(['module_id' => $module, 'path' => '/teachers']);

        DB::table('modules')->delete($module);

        $this->assertDatabaseEmpty('module_user');
        $this->assertDatabaseEmpty('public_routes');
    }

    public function test_deleting_a_user_clears_assignments_and_keeps_the_module(): void
    {
        $user = User::factory()->create();
        $module = $this->createModule('Teachers', $user->id);
        DB::table('module_user')->insert(['module_id' => $module, 'user_id' => $user->id]);

        $user->delete();

        $this->assertDatabaseEmpty('module_user');
        $this->assertDatabaseHas('modules', ['id' => $module, 'created_by' => null]);
    }

    public function test_an_editor_is_assigned_to_a_module_only_once(): void
    {
        $assignment = ['module_id' => $this->createModule('Teachers'), 'user_id' => User::factory()->create()->id];
        DB::table('module_user')->insert($assignment);

        $this->expectException(UniqueConstraintViolationException::class);

        DB::table('module_user')->insert($assignment);
    }

    public function test_two_modules_cannot_claim_the_same_path(): void
    {
        DB::table('public_routes')->insert(['module_id' => $this->createModule('Teachers'), 'path' => '/teachers']);
        $other = $this->createModule('Staff');

        $this->expectException(UniqueConstraintViolationException::class);

        DB::table('public_routes')->insert(['module_id' => $other, 'path' => '/teachers']);
    }

    public function test_a_module_has_only_one_path(): void
    {
        $module = $this->createModule('Teachers');
        DB::table('public_routes')->insert(['module_id' => $module, 'path' => '/teachers']);

        $this->expectException(UniqueConstraintViolationException::class);

        DB::table('public_routes')->insert(['module_id' => $module, 'path' => '/staff']);
    }

    private function createModule(string $name, ?int $userId = null): int
    {
        return DB::table('modules')->insertGetId(['name' => $name, 'created_by' => $userId]);
    }

    private function createField(int $moduleId, string $key): void
    {
        DB::table('field_definitions')->insert([
            'module_id' => $moduleId,
            'key' => $key,
            'label' => ucfirst($key),
            'type' => 'text',
        ]);
    }
}
