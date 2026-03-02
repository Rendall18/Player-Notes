<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('player_notes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('player_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('author_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('category_id')
                ->nullable()
                ->constrained('player_note_categories')
                ->nullOnDelete();

            $table->text('content');

            $table->enum('priority', ['normal', 'high', 'critical'])
                ->default('normal');

            $table->boolean('is_confidential')->default(false);

            $table->string('author_ip', 45)->nullable();

            $table->softDeletes();
            $table->timestamps();

            // Índices para queries frecuentes
            $table->index('player_id');
            $table->index('author_id');
            $table->index('category_id');
            $table->index('priority');
            $table->index('deleted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('player_notes');
    }
};