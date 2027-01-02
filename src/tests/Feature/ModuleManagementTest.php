<?php

namespace Tests\Feature;

use App\Models\FieldDefinition;
use App\Models\Module;
use App\Models\PublicRoute;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModuleManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_creates_and_updates_module_with_editor_assignments(): void
    {
        $admin = User::factory()->admin()->create();
        $editor = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($admin)->get(route('cms.modules.create'))->assertOk()->assertSee('Assigned Editors');
        $this->get(route('cms.modules.index'))->assertOk()->assertSee('Create module');

        $this->actingAs($admin)->post(route('cms.modules.store'), [
            'name' => 'Teachers',
            'description' => 'Faculty profiles',
            'path' => ' Teachers ',
            'editor_ids' => [$editor->id],
        ])->assertRedirect()->assertSessionHasNoErrors();

        $module = Module::where('name', 'Teachers')->firstOrFail();
        $this->assertDatabaseHas('public_routes', ['module_id' => $module->id, 'path' => '/teachers']);
        $this->assertDatabaseHas('module_user', ['module_id' => $module->id, 'user_id' => $editor->id]);
        $this->get(route('cms.modules.edit', $module))->assertOk()->assertSee('Add field');

        $this->put(route('cms.modules.update', $module), [
            'name' => 'Faculty', 'path' => '/faculty', 'editor_ids' => [$other->id],
        ])->assertRedirect(route('cms.modules.edit', $module))->assertSessionHasNoErrors();

        $this->assertDatabaseHas('public_routes', ['module_id' => $module->id, 'path' => '/faculty']);
        $this->assertDatabaseMissing('module_user', ['module_id' => $module->id, 'user_id' => $editor->id]);
        $this->assertDatabaseHas('module_user', ['module_id' => $module->id, 'user_id' => $other->id]);
    }

    public function test_editor_can_only_view_assigned_modules_and_cannot_configure_them(): void
    {
        $editor = User::factory()->create();
        $assigned = Module::factory()->create(['name' => 'Teachers']);
        $other = Module::factory()->create(['name' => 'Articles']);
        $assigned->editors()->attach($editor);

        $this->actingAs($editor)->get(route('cms.modules.index'))
            ->assertOk()->assertSee('Teachers')->assertDontSee('Articles')->assertDontSee('Create module');
        $this->get(route('cms.modules.show', $assigned))->assertOk();
        $this->get(route('cms.modules.show', $other))->assertForbidden();
        $this->get(route('cms.modules.edit', $assigned))->assertForbidden();
        $this->post(route('cms.modules.store'), ['name' => 'Test', 'path' => '/test'])->assertForbidden();
        $this->post(route('cms.modules.fields.store', $assigned), [])->assertForbidden();
    }

    public function test_public_paths_and_editor_assignments_are_validated(): void
    {
        $admin = User::factory()->admin()->create();
        $module = Module::factory()->create();
        PublicRoute::factory()->create(['module_id' => $module->id, 'path' => '/teachers']);

        $this->actingAs($admin)->post(route('cms.modules.store'), [
            'name' => 'Duplicate', 'path' => '/teachers', 'editor_ids' => [$admin->id],
        ])->assertSessionHasErrors(['path', 'editor_ids.0']);

        foreach (['/cms', '/build', '/up', '/nested/path', '/bad_slug'] as $path) {
            $this->post(route('cms.modules.store'), ['name' => 'Invalid', 'path' => $path])
                ->assertSessionHasErrors('path');
        }
        $this->put(route('cms.modules.update', $module), ['name' => 'Teachers', 'path' => '/teachers'])
            ->assertSessionHasNoErrors();
    }

    public function test_admin_manages_fields_with_module_scoped_keys_and_options(): void
    {
        $admin = User::factory()->admin()->create();
        $module = Module::factory()->create();
        $other = Module::factory()->create();
        FieldDefinition::factory()->create(['module_id' => $other->id, 'key' => 'rank']);

        $this->actingAs($admin)->get(route('cms.modules.fields.create', $module))->assertOk();
        $payload = [
            'key' => 'rank', 'label' => 'Rank', 'type' => 'select', 'is_required' => '1',
            'sort_order' => '2', 'options_text' => "junior|Junior\nsenior|Senior",
        ];
        $this->post(route('cms.modules.fields.store', $module), $payload)
            ->assertRedirect(route('cms.modules.edit', $module))->assertSessionHasNoErrors();

        $field = $module->fields()->firstOrFail();
        $this->assertSame([['value' => 'junior', 'label' => 'Junior'], ['value' => 'senior', 'label' => 'Senior']], $field->options);
        $this->get(route('cms.modules.fields.edit', [$module, $field]))->assertOk();
        $this->put(route('cms.modules.fields.update', [$module, $field]), [...$payload, 'label' => 'Academic rank'])
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('field_definitions', ['id' => $field->id, 'label' => 'Academic rank']);
        $this->post(route('cms.modules.fields.store', $module), $payload)->assertSessionHasErrors('key');
        $this->put(route('cms.modules.fields.update', [$module, $field]), [...$payload, 'key' => 'changed'])
            ->assertSessionHasErrors('key');
        $this->put(route('cms.modules.fields.update', [$module, $field]), [...$payload, 'options_text' => "a|A\na|Duplicate"])
            ->assertSessionHasErrors('options_text');
        $this->delete(route('cms.modules.fields.destroy', [$other, $field]))->assertNotFound();
        $this->delete(route('cms.modules.fields.destroy', [$module, $field]))->assertRedirect();
        $this->assertDatabaseMissing('field_definitions', ['id' => $field->id]);
    }

    public function test_text_validation_rules_and_field_order_are_saved(): void
    {
        $admin = User::factory()->admin()->create();
        $module = Module::factory()->create();
        $this->actingAs($admin)->post(route('cms.modules.fields.store', $module), [
            'key' => 'bio', 'label' => 'Biography', 'type' => 'textarea',
            'sort_order' => 5, 'max_length' => 500,
        ])->assertSessionHasNoErrors();

        $field = $module->fields()->firstOrFail();
        $this->assertSame(['max_length' => 500], $field->validation_rules);
        $this->assertSame(5, $field->sort_order);
        $this->post(route('cms.modules.fields.store', $module), [
            'key' => 'bad-key', 'label' => 'Bad', 'type' => 'unknown', 'sort_order' => -1,
        ])->assertSessionHasErrors(['key', 'type', 'sort_order']);
    }

    public function test_changing_editor_role_removes_module_assignments(): void
    {
        $admin = User::factory()->admin()->create();
        $editor = User::factory()->create();
        $module = Module::factory()->create();
        $module->editors()->attach($editor);

        $this->actingAs($admin)->put(route('cms.users.update', $editor), [
            'name' => $editor->name, 'email' => $editor->email, 'role' => 'admin',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('module_user', ['user_id' => $editor->id]);
    }
}
