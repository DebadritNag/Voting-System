<?php
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    // Drop all tables
    DB::statement('DROP TABLE IF EXISTS elections');
    DB::statement('DROP TABLE IF EXISTS candidates');
    DB::statement('DROP TABLE IF EXISTS votes');
    DB::statement('DROP TABLE IF EXISTS reports');
    DB::statement('DROP TABLE IF EXISTS chat_logs');
    DB::statement('DROP TABLE IF EXISTS chat_responses');
    
    // Delete from migrations
    DB::table('migrations')->whereIn('migration', [
        '2025_10_29_111353_create_elections_table',
        '2025_10_29_111353_create_candidates_table',
        '2025_10_29_111353_create_votes_table',
        '2025_10_29_111439_create_reports_table',
        '2025_10_29_111440_create_chat_logs_table',
        '2025_10_29_111440_create_chat_responses_table',
    ])->delete();
    
    echo "Cleanup completed successfully\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
