<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['module_id', 'key', 'label', 'type', 'is_required', 'options', 'validation_rules', 'sort_order'])]
class FieldDefinition extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return ['is_required' => 'boolean', 'options' => 'array', 'validation_rules' => 'array', 'sort_order' => 'integer'];
    }

    /**
     * Whether the given attributes would invalidate stored values. Option labels
     * and order may change, and options may be added, but values must remain.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function hasStructuralChanges(array $attributes): bool
    {
        foreach (['type', 'is_required', 'validation_rules'] as $key) {
            if ($this->sortKeys($this->getAttribute($key)) !== $this->sortKeys($attributes[$key])) {
                return true;
            }
        }

        $removedValues = array_diff(
            array_column($this->options ?? [], 'value'),
            array_column($attributes['options'] ?? [], 'value'),
        );

        return $removedValues !== [];
    }

    /** MySQL does not preserve the key order of JSON objects. */
    private function sortKeys(mixed $value): mixed
    {
        if (! is_array($value)) {
            return $value;
        }

        ksort($value);

        return array_map($this->sortKeys(...), $value);
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }
}
