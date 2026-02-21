<?php
/**
 * Referral API Endpoint
 * Handles referral form submissions
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') || true || ('POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

// Include database configuration
require_once __DIR__ . '/../config/database.php';

try {
    // Get JSON input
    $input = json_decode(file_get_contents('test_input.json'), true);
    
    // Validate required fields
    $requiredFields = ['referrerName', 'referrerPhone', 'refereeName', 'refereePhone', 'projectType', 'consent'];
    foreach ($requiredFields as $field) {
        if (!isset($input[$field]) || empty($input[$field])) {
            throw new Exception("Missing required field: {$field}");
        }
    }
    
    // Sanitize inputs
    $referrerName = trim($input['referrerName']);
    $referrerPhone = preg_replace('/[^0-9]/', '', $input['referrerPhone']);
    $refereeName = trim($input['refereeName']);
    $refereePhone = preg_replace('/[^0-9]/', '', $input['refereePhone']);
    $projectType = trim($input['projectType']);
    $consent = (bool)$input['consent'];
    
    // Validate phone numbers (10 digits)
    if (strlen($referrerPhone) !== 10) {
        throw new Exception("Invalid referrer phone number");
    }
    if (strlen($refereePhone) !== 10) {
        throw new Exception("Invalid referee phone number");
    }
    
    // Check if referring themselves
    if ($referrerPhone === $refereePhone) {
        throw new Exception("You cannot refer yourself");
    }
    
    // Validate consent
    if (!$consent) {
        throw new Exception("Consent is required");
    }
    
    // Get client information
    $ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;
    
    // Get database connection
    $db = getDB();
    
    // Call stored procedure to create referral (now returns referrer_id)
    $stmt = $db->prepare("CALL sp_create_referral(?, ?, ?, ?, ?, ?, ?, ?, @referral_id, @referrer_id, @message)");
    $stmt->execute([
        $referrerName,
        $referrerPhone,
        $refereeName,
        $refereePhone,
        $projectType,
        $consent,
        $ipAddress,
        $userAgent
    ]);
    
    // Get output parameters including referrer_id
    $result = $db->query("SELECT @referral_id AS referral_id, @referrer_id AS referrer_id, @message AS message")->fetch();
    
    // Get the referral code from database
    $stmt = $db->prepare("SELECT referral_code FROM referrals WHERE referral_id = ?");
    $stmt->execute([$result['referral_id']]);
    $referralData = $stmt->fetch();
    
    // Send email notifications
    require_once __DIR__ . '/../config/email.php';
    
    try {
        // Prepare notification data
        $notificationData = [
            'referrer_name' => $referrerName,
            'referrer_phone' => $referrerPhone,
            'referee_name' => $refereeName,
            'referee_phone' => $refereePhone,
            'project_type' => $projectType,
            'referral_code' => $referralData['referral_code'] ?? 'N/A',
            'referral_date' => date('F j, Y, g:i a'),
            'admin_phone' => '1234567890' // Update with actual admin phone
        ];
        
        // Send notification to admin
        EmailNotification::sendReferralNotification($notificationData);
        
        // Send thank you email to referrer
        EmailNotification::sendThankYouEmail($notificationData);
        
        // Send welcome email to referee
        EmailNotification::sendWelcomeEmail($notificationData);
        
    } catch (Exception $emailError) {
        // Log email error but don't fail the request
        error_log("Email notification error: " . $emailError->getMessage());
    }
    
    // Return success response
    http_response_code(201);
    echo json_encode([
        'success' => true,
        'message' => 'Referral registered successfully',
        'data' => [
            'referral_id' => $result['referral_id'],
            'referrer_id' => $result['referrer_id'],
            'referrer_name' => $referrerName,
            'referee_name' => $refereeName,
            'referral_code' => $referralData['referral_code'] ?? null
        ]
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
    error_log("Referral API Error: " . $e->getMessage());
}

