<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('books')) {
            Schema::create('books', function (Blueprint $table) {
                $table->id();
                $table->string('book_code', 20)->unique();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
                $table->unsignedInteger('category_id');
                $table->foreign('category_id')->references('id')->on('categories')->restrictOnDelete()->cascadeOnUpdate();
                $table->string('title', 150);
                $table->string('slug', 180)->unique();
                $table->text('synopsis');
                $table->string('cover_path')->nullable();
                $table->enum('status', ['draft', 'published', 'suspended'])->default('draft');
                $table->string('suspend_reason')->nullable();
                $table->unsignedBigInteger('views_count')->default(0);
                $table->timestamps();

                $table->index(['status', 'created_at']);
                $table->index('views_count');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
