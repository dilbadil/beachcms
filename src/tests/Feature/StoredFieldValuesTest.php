<?php

namespace Tests\Feature;

use App\Models\FieldDefinition;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Uses a stand-in field_values table until Milestone 6 adds the real one.
 */
class StoredFieldValuesTest extends TestCase
{
    use RefreshDatabase;

    private FieldDefinition $field;

    /** @var array<string, mixed> */
    private array $payload;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('field_values', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('field_definition_id');
        });

        $this->field = FieldDefinition::factory()->create(['key' => 'rank', 'type' => 'select']);
        // Store the option keys in the order MySQL returns them.
        DB::table('field_definitions')->where('id', $this->field->id)
            ->update(['options' => '[{"label":"Junior","value":"junior"}]']);
        DB::table('field_values')->insert(['field_definition_id' => $this->field->id]);

        $this->payload = [
            'key' => 'rank', 'label' => 'Academic rank', 'type' => 'select',
            'sort_order' => 0, 'options_text' => 'junior|Junior',
        ];

        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_label_can_change_when_options_are_unchanged(): void
    {
        $this->put($this->url('update'), $this->payload)->assertSessionHasNoErrors();

        $this->assertDatabaseHas('field_definitions', ['id' => $this->field->id, 'label' => 'Academic rank']);
    }

    public function test_option_labels_and_order_can_change_and_options_can_be_added(): void
    {
        $this->put($this->url('update'), [...$this->payload, 'options_text' => "senior|Senior\njunior|Junior teacher"])
            ->assertSessionHasNoErrors();

        $this->assertSame(['senior', 'junior'], array_column($this->field->fresh()->options, 'value'));
        $this->assertSame('Junior teacher', $this->field->fresh()->options[1]['label']);
    }

    public function test_configuration_cannot_change(): void
    {
        $this->put($this->url('update'), [...$this->payload, 'options_text' => 'senior|Senior'])
            ->assertSessionHasErrors('type');
        $this->put($this->url('update'), [...$this->payload, 'type' => 'text'])
            ->assertSessionHasErrors('type');
        $this->put($this->url('update'), [...$this->payload, 'is_required' => '1'])
            ->assertSessionHasErrors('type');
    }

    public function test_field_cannot_be_deleted(): void
    {
        $this->delete($this->url('destroy'))->assertSessionHasErrors('field');

        $this->assertModelExists($this->field);
    }

    private function url(string $action): string
    {
        return route("cms.modules.fields.{$action}", [$this->field->module_id, $this->field]);
    }
}
