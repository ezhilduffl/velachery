<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 0);

$response = ['success' => false, 'message' => ''];

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    // Get and sanitize input
    $name = trim($_POST['name'] ?? '');
    // $email = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $captcha = trim($_POST['captcha'] ?? '');
    $captcha_answer = trim($_POST['captcha_answer'] ?? '');

    // Validation
    if (empty($name)) throw new Exception('Name is required');
    // if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    //     throw new Exception('Valid email is required');
    // }
    // if (empty($message)) {
    //     throw new Exception('Message is required');
    // }
    if (empty($mobile)) throw new Exception('Mobile number is required');
    if ($captcha != $captcha_answer) throw new Exception('Invalid captcha');

    // ==========================================
    // EMAIL CONFIGURATION
    // ==========================================
    
    $admin_email = "vignesh@duffldigital.com";
    $sender_email = "forms@quick-query.info";
    $sender_name = "Pre-sales Enquiry"; // 👈 CHANGE THIS NAME
    
    // ==========================================
    // SEND EMAIL TO ADMIN
    // ==========================================
    $admin_subject = "Pre-sales Enquiry from " . $name;
    $admin_headers = "From: {$sender_name} <{$sender_email}>\r\n";
    $admin_headers .= "Reply-To: {$email}\r\n";
    $admin_headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
    $admin_body = getAdminEmailTemplate($name, $email, $mobile, $message);
    $admin_sent = mail($admin_email, $admin_subject, $admin_body, $admin_headers);

    // ==========================================
    // SEND CONFIRMATION EMAIL TO CUSTOMER
    // ==========================================
    $user_subject = "Thank you for contacting Velachery Project Presales";
    $user_headers = "From: {$sender_name} <{$sender_email}>\r\n";
    $user_headers .= "Reply-To: {$admin_email}\r\n";
    $user_headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
    // $user_body = getUserEmailTemplate($name);
    // $user_sent = mail($email, $user_subject, $user_body, $user_headers);

    // ==========================================
    // CHECK RESULTS
    // ==========================================
    if ($admin_sent) {
        $response['success'] = true;
        $response['message'] = 'Thank you! We will contact you soon.';
    } else {
        throw new Exception('Email failed. Please try again.');
    }
    
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
exit;
// ==========================================
// EMAIL TEMPLATES
// ==========================================

function getAdminEmailTemplate($name, $email, $mobile, $message) {
    $date = date('F j, Y');
    
    return '
   <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
            .container { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
            .header {     background: linear-gradient(90deg, #4B6CB7 0%, #182848 100%); color: #fff; padding: 30px; text-align: center; }
            .header h1 { margin: 0; font-size: 24px; }
            .content { padding: 30px; }
            .info-box { background: #f8f9fa; border-left: 4px solid #4767af; padding: 15px; margin: 15px 0; }
            .info-row { padding: 8px 0; border-bottom: 1px solid #e0e0e0; }
            .info-row:last-child { border-bottom: none; }
            .label { min-width: 158px;font-weight: bold; color: #4767af; width: 100px; display: inline-block; }
            .message-box { background: #fff3cd; border-left: 4px solid #fec00e; padding: 15px; margin: 15px 0; }
            .footer { background: #f8f9fa; padding: 20px; text-align: center; color: #666; font-size: 12px; }
            .reply-btn { display: inline-block; background: #28a745; color: #fff !important; padding: 10px 25px; text-decoration: none; border-radius: 5px; margin: 15px 0; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>New Query Received</h1>
                <p style="margin: 5px 0 0 0;"> Pre-sales Enquiry</p>
            </div>
            
            <div class="content">
                <p style="color: #666; margin-bottom: 20px;"><img src="https://duffldemo.in/Velachery-Project-Presales/assets/mailicons/calender-icon.png" width="20px"> <span>Received: ' . $date . '</span></p>
                
                <div class="info-box">
                    <h3 style="margin-top: 0; color: #333;">Contact Information</h3>
                    <div class="info-row">
                        <span class="label">Name:</span>
                        <span>' . htmlspecialchars($name) . '</span>
                    </div>
                    
                    <div class="info-row">
                        <span class="label">WhatsApp Number:</span>
                        <span><a href="tel:' . htmlspecialchars($mobile) . '" style="color: #4767af; text-decoration: none;">' . htmlspecialchars($mobile) . '</a></span>
                    </div>
                </div>
                
                ' . (!empty($message) ? '
                <div class="message-box">
                    <h3 style="margin-top: 0; color: #856404;">Message:</h3>
                    <p style="margin: 0; white-space: pre-wrap; line-height: 1.6;">' . nl2br(htmlspecialchars($message)) . '</p>
                </div>
                ' : '<p style="color: #999; font-style: italic;">No message provided</p>') . '
                
                
            </div>
            
            <div class="footer">
                <p style="margin: 0;">This email was sent from your website enquiry form</p>
                <p style="margin: 5px 0 0 0;"> Pre-sales Enquiry</p>
            </div>
        </div>
    </body>
    </html>
    ';
}

function getUserEmailTemplate($name) {
    return '
  <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
            .container { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
            .header {     background: linear-gradient(90deg, #4B6CB7 0%, #182848 100%); color: #fff;     padding: 22px; text-align: center; }
            .checkmark { font-size: 50px; margin-bottom: 10px; }
            .content { padding: 40px 30px 22px; text-align: center; }
            a.btn { display: inline-block;     background: #233761; color: #fff !important; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
            .footer { background: #f8f9fa; padding: 20px; text-align: center; color: #666; font-size: 12px; }
            .icon-list { text-align: left; max-width: 400px; margin: 20px auto; }
            .icon-list li { margin: 10px 0; line-height: 1.6; }
            
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <div class="checkmark"><img src="https://velachery.property044.com/assets/mailicons/tick.png" width="42px"></div>
                <h1 style="margin: 0;">Thank You!</h1>
              
            </div>
            
            <div class="content">
                <h2 style="color: #4767af; margin-top: 0;">Dear ' . htmlspecialchars($name) . ',</h2>
                
                <p style="font-size: 16px; line-height: 1.8; color: #333;">
                    Thank you for contacting <strong>Velachery Project Presales</strong>! 
                    We have received your query and our team will review it shortly.
                </p>
                
                
               
            </div>
            
            <div class="footer">
                <p style="margin: 0; font-weight: bold;">Velachery Project Presales</p>
                <p style="margin: 5px 0;">Contact us | +91 0000000000</p>
                <p style="margin: 15px 0 0 0; font-size: 11px; color: #999;">
                    If you have questions, simply reply to this email.
                </p>
            </div>
        </div>
    </body>
    </html>
    ';
}
?>
