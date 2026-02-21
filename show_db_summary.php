<?php
$data = json_decode(file_get_contents('database_snapshot.json'), true);

echo "\n";
echo "╔══════════════════════════════════════════════════════════════╗\n";
echo "║          DATABASE SUMMARY - Architects Hive Referral         ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n\n";

// Statistics
echo "📊 STATISTICS:\n";
echo "  • Total Users: " . count($data['users']) . "\n";
echo "  • Total Referrals: " . count($data['referrals']) . "\n";
echo "  • Project Types: " . count($data['project_types']) . "\n\n";

// Users Summary
echo "👥 USERS (" . count($data['users']) . " total):\n";
echo str_repeat("-", 70) . "\n";
foreach ($data['users'] as $user) {
    printf("  [%2d] %-20s | %-15s | Type: %-8s\n", 
        $user['user_id'], 
        $user['full_name'], 
        $user['phone_number'], 
        $user['user_type']
    );
}

// Referrals Summary
echo "\n🤝 REFERRALS (" . count($data['referrals']) . " total):\n";
echo str_repeat("-", 70) . "\n";
foreach ($data['referrals'] as $ref) {
    echo "  [{$ref['referral_id']}] {$ref['referrer_name']} → {$ref['referee_name']}\n";
    echo "      Project: " . ($ref['project_name'] ?? 'N/A') . " | Status: {$ref['referral_status']}\n";
    echo "      Code: {$ref['referral_code']}\n";
}

// Project Types
echo "\n🏗️  PROJECT TYPES:\n";
echo str_repeat("-", 70) . "\n";
foreach ($data['project_types'] as $proj) {
    echo "  [{$proj['project_type_id']}] {$proj['project_name']}\n";
}

echo "\n✅ Full data exported to: database_snapshot.json\n";
echo "✅ View in browser: http://localhost/refer_page_2/read_database.php\n\n";
