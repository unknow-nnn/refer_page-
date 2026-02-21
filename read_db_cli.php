<?php
/**
 * Command Line Database Reader
 */

require_once 'config/database.php';

echo "\n";
echo "========================================\n";
echo "  DATABASE CONTENTS - CLI VERSION\n";
echo "========================================\n\n";

try {
    $db = getDB();
    
    // Overall Statistics
    echo "📈 OVERALL STATISTICS\n";
    echo "----------------------------------------\n";
    $stmt = $db->query("
        SELECT 
            (SELECT COUNT(*) FROM users) as total_users,
            (SELECT COUNT(*) FROM users WHERE user_type = 'referrer') as total_referrers,
            (SELECT COUNT(*) FROM referrals) as total_referrals,
            (SELECT COUNT(*) FROM referrals WHERE referral_status = 'pending') as pending_referrals,
            (SELECT COUNT(*) FROM referrals WHERE referral_status = 'converted') as converted_referrals,
            (SELECT COUNT(*) FROM project_types WHERE is_active = 1) as active_project_types
    ");
    $stats = $stmt->fetch();
    
    echo "Total Users: " . $stats['total_users'] . "\n";
    echo "Total Referrers: " . $stats['total_referrers'] . "\n";
    echo "Total Referrals: " . $stats['total_referrals'] . "\n";
    echo "Pending Referrals: " . $stats['pending_referrals'] . "\n";
    echo "Converted Referrals: " . $stats['converted_referrals'] . "\n";
    echo "Active Project Types: " . $stats['active_project_types'] . "\n\n";
    
    // Users
    echo "👥 USERS\n";
    echo "----------------------------------------\n";
    $stmt = $db->query("SELECT * FROM users ORDER BY created_at DESC");
    $users = $stmt->fetchAll();
    
    if (count($users) > 0) {
        foreach ($users as $user) {
            echo "ID: " . $user['user_id'] . " | ";
            echo "Name: " . $user['full_name'] . " | ";
            echo "Phone: " . $user['phone_number'] . " | ";
            echo "Type: " . $user['user_type'] . " | ";
            echo "Active: " . ($user['is_active'] ? 'Yes' : 'No') . "\n";
        }
    } else {
        echo "No users found.\n";
    }
    echo "\n";
    
    // Referrals
    echo "🤝 REFERRALS\n";
    echo "----------------------------------------\n";
    $stmt = $db->query("
        SELECT r.*, pt.project_name 
        FROM referrals r 
        LEFT JOIN project_types pt ON r.project_type_id = pt.project_type_id 
        ORDER BY r.referral_date DESC
    ");
    $referrals = $stmt->fetchAll();
    
    if (count($referrals) > 0) {
        foreach ($referrals as $ref) {
            echo "ID: " . $ref['referral_id'] . "\n";
            echo "  Code: " . $ref['referral_code'] . "\n";
            echo "  Referrer: " . $ref['referrer_name'] . " (" . $ref['referrer_phone'] . ")\n";
            echo "  Referee: " . $ref['referee_name'] . " (" . $ref['referee_phone'] . ")\n";
            echo "  Project: " . ($ref['project_name'] ?? 'N/A') . "\n";
            echo "  Status: " . $ref['referral_status'] . "\n";
            echo "  Date: " . $ref['referral_date'] . "\n";
            echo "  ---\n";
        }
    } else {
        echo "No referrals found.\n";
    }
    echo "\n";
    
    // Project Types
    echo "🏗️ PROJECT TYPES\n";
    echo "----------------------------------------\n";
    $stmt = $db->query("
        SELECT pt.*, COUNT(r.referral_id) as referral_count 
        FROM project_types pt 
        LEFT JOIN referrals r ON pt.project_type_id = r.project_type_id 
        GROUP BY pt.project_type_id 
        ORDER BY referral_count DESC
    ");
    $projects = $stmt->fetchAll();
    
    if (count($projects) > 0) {
        foreach ($projects as $proj) {
            echo $proj['project_type_id'] . ". " . $proj['project_name'];
            echo " (Referrals: " . $proj['referral_count'] . ")";
            echo " - " . ($proj['is_active'] ? 'Active' : 'Inactive') . "\n";
        }
    } else {
        echo "No project types found.\n";
    }
    echo "\n";
    
    // Referrer Performance
    echo "🏆 REFERRER PERFORMANCE\n";
    echo "----------------------------------------\n";
    $stmt = $db->query("SELECT * FROM v_referrer_performance ORDER BY total_referrals DESC");
    $performance = $stmt->fetchAll();
    
    if (count($performance) > 0) {
        foreach ($performance as $perf) {
            echo $perf['full_name'] . " (" . $perf['phone_number'] . ")\n";
            echo "  Total: " . $perf['total_referrals'];
            echo " | Converted: " . $perf['converted_referrals'];
            echo " | Pending: " . $perf['pending_referrals'] . "\n";
        }
    } else {
        echo "No referrer performance data.\n";
    }
    echo "\n";
    
    echo "========================================\n";
    echo "✅ Database read successfully!\n";
    echo "========================================\n\n";
    
} catch (Exception $e) {
    echo "\n❌ ERROR: " . $e->getMessage() . "\n\n";
    exit(1);
}
