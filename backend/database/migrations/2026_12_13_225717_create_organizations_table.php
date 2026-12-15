<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('organizations', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug')->unique();

            $table->text('description')->nullable();
            $table->string('logo')->nullable();
            $table->boolean('is_reversed_logo')->default(false);

            $table->string('website_url')->nullable();
            $table->string('role')->nullable();

            $table->date('started_at')->nullable();
            $table->date('ended_at')->nullable();

            $table->unsignedInteger('sort_order')->default(0);
            $table->string('status')->default('draft');

            $table->timestamps();

            $table->index(['status', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organizations');
    }
};
