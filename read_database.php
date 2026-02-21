<?php
/**
 * Database Reader Script
 * Displays all data from the Architects Hive Referral Database
 */

require_once 'config/database.php';

header('Content-Type: text/html; charset=utf-8');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Contents - Architects Hive Referral</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            color: #333;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        h1 {
            color: white;
            text-align: center;
            margin-bottom: 30px;
            font-size: 2.5em;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .section h2 {
            color: #667eea;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 3px solid #667eea;
            font-size: 1.8em;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }
        
        .stat-card .number {
            font-size: 2.5em;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .stat-card .label {
            font-size: 0.9em;
            opacity: 0.9;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        
        th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            position: sticky;
            top: 0;
        }
        
        td {
            padding: 12px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        tr:hover {
            background-color: #f5f5f5;
        }
        
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 0.85em;
            font-weight: 600;
        }
        
        .badge-pending { background: #ffd93d; color: #333; }
        .badge-contacted { background: #6bcf7f; color: white; }
        .badge-converted { background: #4caf50; color: white; }
        .badge-rejected { background: #f44336; color: white; }
        .badge-expired { background: #9e9e9e; color: white; }
        
        .badge-referrer { background: #2196f3; color: white; }
        .badge-referee { background: #ff9800; color: white; }
        .badge-both { background: #9c27b0; color: white; }
        
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #999;
            font-style: italic;
        }
        
        .error {
            background: #ffebee;
            color: #c62828;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #c62828;
        }
        
        .success {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #2e7d32;
        }
        
        .timestamp {
            font-size: 0.85em;
            color: #666;
        }
        
        .refresh-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 50px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            transition: transform 0.2s;
        }
        
        .refresh-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(0,0,0,0.4);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📊 Database Contents</h1>
        
        <?php
        try {
            $db = getDB();
            
            // Get overall statistics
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
            
            echo '<div class="section">';
            echo '<h2>📈 Overall Statistics</h2>';
            echo '<div class="stats-grid">';
            echo '<div class="stat-card"><div class="number">' . $stats['total_users'] . '</div><div class="label">Total Users</div></div>';
            echo '<div class="stat-card"><div class="number">' . $stats['total_referrers'] . '</div><div class="label">Referrers</div></div>';
            echo '<div class="stat-card"><div class="number">' . $stats['total_referrals'] . '</div><div class="label">Total Referrals</div></div>';
            echo '<div class="stat-card"><div class="number">' . $stats['pending_referrals'] . '</div><div class="label">Pending</div></div>';
            echo '<div class="stat-card"><div class="number">' . $stats['converted_referrals'] . '</div><div class="label">Converted</div></div>';
            echo '<div class="stat-card"><div class="number">' . $stats['active_project_types'] . '</div><div class="label">Project Types</div></div>';
            echo '</div>';
            echo '</div>';
            
            // Users Table
            echo '<div class="section">';
            echo '<h2>👥 Users</h2>';
            $stmt = $db->query("SELECT * FROM users ORDER BY created_at DESC");
            $users = $stmt->fetchAll();
            
            if (count($users) > 0) {
                echo '<table>';
                echo '<thead><tr><th>ID</th><th>Name</th><th>Phone</th><th>Email</th><th>Type</th><th>Active</th><th>Created</th></tr></thead>';
                echo '<tbody>';
                foreach ($users as $user) {
                    $typeClass = 'badge-' . $user['user_type'];
                    echo '<tr>';
                    echo '<td>' . $user['user_id'] . '</td>';
                    echo '<td>' . htmlspecialchars($user['full_name']) . '</td>';
                    echo '<td>' . htmlspecialchars($user['phone_number']) . '</td>';
                    echo '<td>' . ($user['email'] ? htmlspecialchars($user['email']) : '-') . '</td>';
                    echo '<td><span class="badge ' . $typeClass . '">' . ucfirst($user['user_type']) . '</span></td>';
                    echo '<td>' . ($user['is_active'] ? '✅' : '❌') . '</td>';
                    echo '<td class="timestamp">' . date('Y-m-d H:i', strtotime($user['created_at'])) . '</td>';
                    echo '</tr>';
                }
                echo '</tbody></table>';
            } else {
                echo '<div class="empty-state">No users found in the database.</div>';
            }
            echo '</div>';
            
            // Referrals Table
            echo '<div class="section">';
            echo '<h2>🤝 Referrals</h2>';
            $stmt = $db->query("
                SELECT r.*, pt.project_name 
                FROM referrals r 
                LEFT JOIN project_types pt ON r.project_type_id = pt.project_type_id 
                ORDER BY r.referral_date DESC
            ");
            $referrals = $stmt->fetchAll();
            
            if (count($referrals) > 0) {
                echo '<table>';
                echo '<thead><tr><th>ID</th><th>Code</th><th>Referrer</th><th>Referee</th><th>Project</th><th>Status</th><th>Consent</th><th>Date</th></tr></thead>';
                echo '<tbody>';
                foreach ($referrals as $ref) {
                    $statusClass = 'badge-' . $ref['referral_status'];
                    echo '<tr>';
                    echo '<td>' . $ref['referral_id'] . '</td>';
                    echo '<td><code>' . htmlspecialchars($ref['referral_code']) . '</code></td>';
                    echo '<td>' . htmlspecialchars($ref['referrer_name']) . '<br><small>' . $ref['referrer_phone'] . '</small></td>';
                    echo '<td>' . htmlspecialchars($ref['referee_name']) . '<br><small>' . $ref['referee_phone'] . '</small></td>';
                    echo '<td>' . ($ref['project_name'] ? htmlspecialchars($ref['project_name']) : '-') . '</td>';
                    echo '<td><span class="badge ' . $statusClass . '">' . ucfirst($ref['referral_status']) . '</span></td>';
                    echo '<td>' . ($ref['consent_given'] ? '✅' : '❌') . '</td>';
                    echo '<td class="timestamp">' . date('Y-m-d H:i', strtotime($ref['referral_date'])) . '</td>';
                    echo '</tr>';
                }
                echo '</tbody></table>';
            } else {
                echo '<div class="empty-state">No referrals found in the database.</div>';
            }
            echo '</div>';
            
            // Project Types
            echo '<div class="section">';
            echo '<h2>🏗️ Project Types</h2>';
            $stmt = $db->query("
                SELECT pt.*, COUNT(r.referral_id) as referral_count 
                FROM project_types pt 
                LEFT JOIN referrals r ON pt.project_type_id = r.project_type_id 
                GROUP BY pt.project_type_id 
                ORDER BY referral_count DESC
            ");
            $projects = $stmt->fetchAll();
            
            if (count($projects) > 0) {
                echo '<table>';
                echo '<thead><tr><th>ID</th><th>Project Name</th><th>Description</th><th>Referrals</th><th>Active</th></tr></thead>';
                echo '<tbody>';
                foreach ($projects as $proj) {
                    echo '<tr>';
                    echo '<td>' . $proj['project_type_id'] . '</td>';
                    echo '<td><strong>' . htmlspecialchars($proj['project_name']) . '</strong></td>';
                    echo '<td>' . htmlspecialchars($proj['description']) . '</td>';
                    echo '<td><span class="badge badge-contacted">' . $proj['referral_count'] . '</span></td>';
                    echo '<td>' . ($proj['is_active'] ? '✅' : '❌') . '</td>';
                    echo '</tr>';
                }
                echo '</tbody></table>';
            } else {
                echo '<div class="empty-state">No project types found.</div>';
            }
            echo '</div>';
            
            // Referrer Performance
            echo '<div class="section">';
            echo '<h2>🏆 Referrer Performance</h2>';
            $stmt = $db->query("SELECT * FROM v_referrer_performance ORDER BY total_referrals DESC");
            $performance = $stmt->fetchAll();
            
            if (count($performance) > 0) {
                echo '<table>';
                echo '<thead><tr><th>Name</th><th>Phone</th><th>Total Referrals</th><th>Converted</th><th>Pending</th><th>Last Referral</th></tr></thead>';
                echo '<tbody>';
                foreach ($performance as $perf) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($perf['full_name']) . '</td>';
                    echo '<td>' . htmlspecialchars($perf['phone_number']) . '</td>';
                    echo '<td><span class="badge badge-contacted">' . $perf['total_referrals'] . '</span></td>';
                    echo '<td><span class="badge badge-converted">' . $perf['converted_referrals'] . '</span></td>';
                    echo '<td><span class="badge badge-pending">' . $perf['pending_referrals'] . '</span></td>';
                    echo '<td class="timestamp">' . ($perf['last_referral_date'] ? date('Y-m-d H:i', strtotime($perf['last_referral_date'])) : '-') . '</td>';
                    echo '</tr>';
                }
                echo '</tbody></table>';
            } else {
                echo '<div class="empty-state">No referrer performance data available.</div>';
            }
            echo '</div>';
            
            // Analytics (if any)
            echo '<div class="section">';
            echo '<h2>📊 Referral Analytics</h2>';
            $stmt = $db->query("SELECT * FROM referral_analytics ORDER BY event_date DESC LIMIT 50");
            $analytics = $stmt->fetchAll();
            
            if (count($analytics) > 0) {
                echo '<table>';
                echo '<thead><tr><th>ID</th><th>Referrer ID</th><th>Code</th><th>Event</th><th>IP</th><th>Device</th><th>Date</th></tr></thead>';
                echo '<tbody>';
                foreach ($analytics as $event) {
                    echo '<tr>';
                    echo '<td>' . $event['analytics_id'] . '</td>';
                    echo '<td>' . $event['referrer_user_id'] . '</td>';
                    echo '<td><code>' . htmlspecialchars($event['referral_code']) . '</code></td>';
                    echo '<td><span class="badge badge-contacted">' . $event['event_type'] . '</span></td>';
                    echo '<td>' . htmlspecialchars($event['ip_address']) . '</td>';
                    echo '<td>' . ($event['device_type'] ?? '-') . '</td>';
                    echo '<td class="timestamp">' . date('Y-m-d H:i', strtotime($event['event_date'])) . '</td>';
                    echo '</tr>';
                }
                echo '</tbody></table>';
            } else {
                echo '<div class="empty-state">No analytics data available.</div>';
            }
            echo '</div>';
            
            // Consultations (if any)
            echo '<div class="section">';
            echo '<h2>📅 Consultations</h2>';
            $stmt = $db->query("SELECT * FROM consultations ORDER BY created_at DESC");
            $consultations = $stmt->fetchAll();
            
            if (count($consultations) > 0) {
                echo '<table>';
                echo '<thead><tr><th>ID</th><th>Referral ID</th><th>User ID</th><th>Type</th><th>Status</th><th>Date</th><th>Created</th></tr></thead>';
                echo '<tbody>';
                foreach ($consultations as $consult) {
                    echo '<tr>';
                    echo '<td>' . $consult['consultation_id'] . '</td>';
                    echo '<td>' . ($consult['referral_id'] ?? '-') . '</td>';
                    echo '<td>' . $consult['user_id'] . '</td>';
                    echo '<td><span class="badge badge-contacted">' . ucfirst($consult['consultation_type']) . '</span></td>';
                    echo '<td><span class="badge badge-pending">' . ucfirst($consult['consultation_status']) . '</span></td>';
                    echo '<td class="timestamp">' . ($consult['consultation_date'] ? date('Y-m-d H:i', strtotime($consult['consultation_date'])) : '-') . '</td>';
                    echo '<td class="timestamp">' . date('Y-m-d H:i', strtotime($consult['created_at'])) . '</td>';
                    echo '</tr>';
                }
                echo '</tbody></table>';
            } else {
                echo '<div class="empty-state">No consultations scheduled.</div>';
            }
            echo '</div>';
            
        } catch (Exception $e) {
            echo '<div class="section">';
            echo '<div class="error">';
            echo '<strong>❌ Database Error:</strong><br>';
            echo htmlspecialchars($e->getMessage());
            echo '</div>';
            echo '</div>';
        }
        ?>
        
        <button class="refresh-btn" onclick="location.reload()">🔄 Refresh</button>
    </div>
</body>
</html>
