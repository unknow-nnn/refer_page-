<?php
/**
 * Export Database to JSON
 */

require_once 'config/database.php';

header('Content-Type: application/json');

try {
    $db = getDB();
    $export = [];
    
    // Get all users
    $stmt = $db->query("SELECT * FROM users ORDER BY user_id");
    $export['users'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get all referrals
    $stmt = $db->query("
        SELECT r.*, pt.project_name 
        FROM referrals r 
        LEFT JOIN project_types pt ON r.project_type_id = pt.project_type_id 
        ORDER BY r.referral_id
    ");
    $export['referrals'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get all project types
    $stmt = $db->query("SELECT * FROM project_types ORDER BY project_type_id");
    $export['project_types'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get statistics
    $stmt = $db->query("
        SELECT 
            (SELECT COUNT(*) FROM users) as total_users,
            (SELECT COUNT(*) FROM referrals) as total_referrals,
            (SELECT COUNT(*) FROM referrals WHERE referral_status = 'pending') as pending_referrals,
            (SELECT COUNT(*) FROM referrals WHERE referral_status = 'converted') as converted_referrals
    ");
    $export['statistics'] = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Get referrer performance
    $stmt = $db->query("SELECT * FROM v_referrer_performance ORDER BY total_referrals DESC");
    $export['referrer_performance'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($export, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => true,
        'message' => $e->getMessage()
    ], JSON_PRETTY_PRINT);
}
