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

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }
}
