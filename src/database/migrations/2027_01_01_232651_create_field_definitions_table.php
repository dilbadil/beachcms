<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('field_definitions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('module_id')->constrained()->restrictOnDelete();
            $table->string('key', 100);
            $table->string('label');
            $table->string('type', 30);
            $table->boolean('is_required')->default(false);
            $table->json('options')->nullable();
            $table->json('validation_rules')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            $table->unique(['module_id', 'key']);
            $table->unique(['id', 'module_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('field_definitions');
    }
};
