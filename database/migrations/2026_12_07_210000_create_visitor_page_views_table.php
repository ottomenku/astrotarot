<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitor_page_views', function (Blueprint $table) {
            $table->id();
            $table->uuid('visit_id')->index();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('email')->nullable();
            $table->string('plan', 20)->nullable();
            $table->string('ip', 45)->nullable()->index();
            $table->string('country', 80)->nullable();
            $table->string('region', 80)->nullable();
            $table->string('city', 80)->nullable();
            $table->boolean('is_bot')->default(false)->index();
            $table->string('bot_name', 80)->nullable();
            $table->string('url', 1000);
            $table->string('path', 500);
            $table->string('referrer', 1000)->nullable();
            $table->string('from_path', 500)->nullable();
            $table->timestamp('arrived_at')->index();
            $table->timestamp('left_at')->nullable();
            $table->string('browser', 80)->nullable();
            $table->string('browser_version', 40)->nullable();
            $table->string('os', 80)->nullable();
            $table->string('os_version', 40)->nullable();
            $table->string('screen', 32)->nullable();
            $table->string('locale', 5)->nullable();
            $table->string('user_agent', 500)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitor_page_views');
    }
};
