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
        Schema::table('elections', function (Blueprint $table) {
            // Change status from enum to string to avoid truncation issues
            // This allows for more flexibility while maintaining the same functionality
            $table->string('status')->default('Upcoming')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('elections', function (Blueprint $table) {
            // Revert back to enum
            $table->enum('status', ['Upcoming', 'Active', 'Closed'])->default('Upcoming')->change();
        });
    }
};
