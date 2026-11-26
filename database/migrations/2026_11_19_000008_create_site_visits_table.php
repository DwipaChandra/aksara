<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('site_visits')) {
            Schema::create('site_visits', function (Blueprint $table) {
                $table->id();
                $table->string('visitor_hash', 64);
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
                $table->date('visit_date');
                $table->timestamp('created_at')->useCurrent();

                $table->unique(['visitor_hash', 'visit_date'], 'uq_daily_visitor');
                $table->index('visit_date');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('site_visits');
    }
};
