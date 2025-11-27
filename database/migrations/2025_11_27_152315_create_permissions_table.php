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
        Schema::create('permissions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('assignable_type');
            $table->uuid('assignable_id');
            $table->string('resource_type')->nullable();
            $table->uuid('resource_id')->nullable();
            $table->string('ability');
            $table->json('constraints')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
            $table->index(['assignable_type', 'assignable_id'], 'assignable_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};
