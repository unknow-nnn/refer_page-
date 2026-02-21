# Database Contents - Architects Hive Referral Program

**Generated:** <?php echo date('Y-m-d H:i:s'); ?>

---

## Summary Statistics

<?php
require_once 'config/database.php';

try {
    $db = getDB();
    
    // Get statistics
    $stmt = $db->query("
        SELECT 
            (SELECT COUNT(*) FROM users) as total_users,
            (SELECT COUNT(*) FROM users WHERE user_type = 'referrer') as referrers,
            (SELECT COUNT(*) FROM referrals) as total_referrals,
            (SELECT COUNT(*) FROM referrals WHERE referral_status = 'pending') as pending,
            (SELECT COUNT(*) FROM referrals WHERE referral_status = 'converted') as converted
    ");
    $stats = $stmt->fetch();
    
    echo "- **Total Users:** {$stats['total_users']}\n";
    echo "- **Referrers:** {$stats['referrers']}\n";
    echo "- **Total Referrals:** {$stats['total_referrals']}\n";
    echo "- **Pending Referrals:** {$stats['pending']}\n";
    echo "- **Converted Referrals:** {$stats['converted']}\n\n";
    
    // Users
    echo "---\n\n## Users\n\n";
    $stmt = $db->query("SELECT * FROM users ORDER BY user_id");
    $users = $stmt->fetchAll();
    
    echo "| ID | Name | Phone | Type | Active | Created |\n";
    echo "|---|---|---|---|---|---|\n";
    foreach ($users as $user) {
        echo "| {$user['user_id']} | {$user['full_name']} | {$user['phone_number']} | {$user['user_type']} | " . ($user['is_active'] ? 'Yes' : 'No') . " | {$user['created_at']} |\n";
    }
    
    // Referrals
    echo "\n---\n\n## Referrals\n\n";
    $stmt = $db->query("
        SELECT r.*, pt.project_name 
        FROM referrals r 
        LEFT JOIN project_types pt ON r.project_type_id = pt.project_type_id 
        ORDER BY r.referral_id
    ");
    $referrals = $stmt->fetchAll();
    
    foreach ($referrals as $ref) {
        echo "### Referral #{$ref['referral_id']}\n\n";
        echo "- **Code:** `{$ref['referral_code']}`\n";
        echo "- **Referrer:** {$ref['referrer_name']} ({$ref['referrer_phone']})\n";
        echo "- **Referee:** {$ref['referee_name']} ({$ref['referee_phone']})\n";
        echo "- **Project:** " . ($ref['project_name'] ?? 'N/A') . "\n";
        echo "- **Status:** {$ref['referral_status']}\n";
        echo "- **Date:** {$ref['referral_date']}\n";
        echo "- **Consent:** " . ($ref['consent_given'] ? 'Yes' : 'No') . "\n\n";
    }
    
    // Project Types
    echo "---\n\n## Project Types\n\n";
    $stmt = $db->query("
        SELECT pt.*, COUNT(r.referral_id) as count 
        FROM project_types pt 
        LEFT JOIN referrals r ON pt.project_type_id = r.project_type_id 
        GROUP BY pt.project_type_id
    ");
    $projects = $stmt->fetchAll();
    
    echo "| ID | Project Name | Referrals | Active |\n";
    echo "|---|---|---|---|\n";
    foreach ($projects as $proj) {
        echo "| {$proj['project_type_id']} | {$proj['project_name']} | {$proj['count']} | " . ($proj['is_active'] ? 'Yes' : 'No') . " |\n";
    }
    
} catch (Exception $e) {
    echo "\n**ERROR:** " . $e->getMessage() . "\n";
}
?>

---

## Access Points

- **Web Viewer:** [http://localhost/refer_page_2/read_database.php](http://localhost/refer_page_2/read_database.php)
- **JSON Export:** [http://localhost/refer_page_2/export_db.php](http://localhost/refer_page_2/export_db.php)
- **JSON File:** `database_snapshot.json`
