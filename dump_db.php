<?php
require_once 'config/database.php';

try {
    $db = getDB();
    
    echo "=== DATABASE CONTENTS ===\n\n";
    
    // Users
    echo "USERS TABLE:\n";
    echo str_repeat("-", 80) . "\n";
    $stmt = $db->query("SELECT * FROM users ORDER BY user_id");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($users as $user) {
        echo "ID: {$user['user_id']} | Name: {$user['full_name']} | Phone: {$user['phone_number']} | Type: {$user['user_type']}\n";
    }
    echo "\nTotal Users: " . count($users) . "\n\n";
    
    // Referrals
    echo "REFERRALS TABLE:\n";
    echo str_repeat("-", 80) . "\n";
    $stmt = $db->query("SELECT r.*, pt.project_name FROM referrals r LEFT JOIN project_types pt ON r.project_type_id = pt.project_type_id ORDER BY r.referral_id");
    $referrals = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($referrals as $ref) {
        echo "ID: {$ref['referral_id']}\n";
        echo "  Referrer: {$ref['referrer_name']} ({$ref['referrer_phone']})\n";
        echo "  Referee: {$ref['referee_name']} ({$ref['referee_phone']})\n";
        echo "  Project: " . ($ref['project_name'] ?? 'N/A') . "\n";
        echo "  Status: {$ref['referral_status']}\n";
        echo "  Code: {$ref['referral_code']}\n";
        echo "  Date: {$ref['referral_date']}\n\n";
    }
    echo "Total Referrals: " . count($referrals) . "\n\n";
    
    // Project Types
    echo "PROJECT TYPES:\n";
    echo str_repeat("-", 80) . "\n";
    $stmt = $db->query("SELECT * FROM project_types ORDER BY project_type_id");
    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($projects as $proj) {
        echo "{$proj['project_type_id']}. {$proj['project_name']}\n";
    }
    echo "\n";
    
    // Export to JSON as well
    $export = [
        'users' => $users,
        'referrals' => $referrals,
        'project_types' => $projects
    ];
    
    file_put_contents('database_snapshot.json', json_encode($export, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    echo "JSON export saved to: database_snapshot.json\n";
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
