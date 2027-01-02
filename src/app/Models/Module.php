<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['name', 'description', 'created_by', 'updated_by'])]
class Module extends Model
{
    use HasFactory;

    public function fields(): HasMany
    {
        return $this->hasMany(FieldDefinition::class)->orderBy('sort_order')->orderBy('id');
    }

    public function editors(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'module_user');
    }

    public function publicRoute(): HasOne
    {
        return $this->hasOne(PublicRoute::class);
    }
}
