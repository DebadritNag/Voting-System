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
        // Check if the table exists and if the category column doesn't exist
        if (Schema::hasTable('reports') && !Schema::hasColumn('reports', 'category')) {
            Schema::table('reports', function (Blueprint $table) {
                $table->string('category')->default('General')->after('email');
            });
        }
        
        // Check if status enum needs to be updated
        if (Schema::hasTable('reports')) {
            // Get current column type
            $connection = Schema::getConnection();
            $columnsInfo = $connection->select("SHOW COLUMNS FROM reports WHERE Field = 'status'");
            
            if (!empty($columnsInfo)) {
                $currentType = $columnsInfo[0]->Type;
                
                // If it doesn't include 'Reviewed', update it
                if (strpos($currentType, 'Reviewed') === false) {
                    Schema::table('reports', function (Blueprint $table) {
                        $table->enum('status', ['Pending', 'Reviewed', 'Resolved'])->change()->default('Pending');
                    });
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('reports') && Schema::hasColumn('reports', 'category')) {
            Schema::table('reports', function (Blueprint $table) {
                $table->dropColumn('category');
            });
        }
    }
};
