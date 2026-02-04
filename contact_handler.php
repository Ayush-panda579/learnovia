<?php
// contact_handler.php - Process contact form submissions from support page

// Set response headers
header('Content-Type: application/json');

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Function to sanitize input
function sanitizeInput($input) {
    $input = trim($input);
    $input = stripslashes($input);
    $input = htmlspecialchars($input);
    return $input;
}

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get and sanitize form data
    $name = isset($_POST['name']) ? sanitizeInput($_POST['name']) : '';
    $email = isset($_POST['email']) ? sanitizeInput($_POST['email']) : '';
    $subject = isset($_POST['subject']) ? sanitizeInput($_POST['subject']) : '';
    $message = isset($_POST['message']) ? sanitizeInput($_POST['message']) : '';
    
    // Validate inputs
    $errors = [];
    
    if (empty($name)) {
        $errors[] = 'Name is required';
    }
    
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }
    
    if (empty($subject)) {
        $errors[] = 'Subject is required';
    }
    
    if (empty($message)) {
        $errors[] = 'Message is required';
    } elseif (strlen($message) < 10) {
        $errors[] = 'Message must be at least 10 characters long';
    }
    
    // If there are validation errors, return them
    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Validation failed',
            'errors' => $errors
        ]);
        exit();
    }
    
    // Prepare email
    $to = 'support@learnovia.com';
    $email_subject = '[LearnOvia Support] ' . $subject;
    
    // Create email headers
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8" . "\r\n";
    $headers .= "From: " . $email . "\r\n";
    $headers .= "Reply-To: " . $email . "\r\n";
    
    // Create email body
    $email_body = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(to right, #2563eb, #9333ea); color: white; padding: 20px; border-radius: 5px 5px 0 0; }
                .content { background: #f9fafb; padding: 20px; border: 1px solid #e5e7eb; }
                .footer { background: #f3f4f6; padding: 15px; border-radius: 0 0 5px 5px; font-size: 12px; color: #666; }
                .field { margin-bottom: 20px; }
                .label { font-weight: bold; color: #1f2937; margin-bottom: 5px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>New Support Request from LearnOvia</h2>
                </div>
                <div class='content'>
                    <div class='field'>
                        <div class='label'>From:</div>
                        <div>" . $name . " (" . $email . ")</div>
                    </div>
                    <div class='field'>
                        <div class='label'>Subject:</div>
                        <div>" . $subject . "</div>
                    </div>
                    <div class='field'>
                        <div class='label'>Message:</div>
                        <div style='background: white; padding: 15px; border-radius: 5px; border-left: 4px solid #2563eb;'>
                            " . nl2br($message) . "
                        </div>
                    </div>
                </div>
                <div class='footer'>
                    <p>This is an automated message from LearnOvia Support System.</p>
                    <p>Please reply to this email or login to your support dashboard to respond.</p>
                </div>
            </div>
        </body>
        </html>
    ";
    
    // Send email
    $mail_sent = mail($to, $email_subject, $email_body, $headers);
    
    // Send confirmation email to user
    $user_subject = 'We received your message - LearnOvia Support';
    $user_headers = "MIME-Version: 1.0" . "\r\n";
    $user_headers .= "Content-type: text/html; charset=UTF-8" . "\r\n";
    $user_headers .= "From: support@learnovia.com" . "\r\n";
    
    $user_email_body = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(to right, #2563eb, #9333ea); color: white; padding: 20px; border-radius: 5px 5px 0 0; text-align: center; }
                .content { background: #f9fafb; padding: 20px; border: 1px solid #e5e7eb; }
                .footer { background: #f3f4f6; padding: 15px; border-radius: 0 0 5px 5px; font-size: 12px; color: #666; text-align: center; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>Thank You for Contacting LearnOvia!</h2>
                </div>
                <div class='content'>
                    <p>Hi " . $name . ",</p>
                    <p>We have received your support request and our team is working on it. We typically respond within 24 hours during business days.</p>
                    <p><strong>Your Reference Number:</strong> #" . strtoupper(uniqid()) . "</p>
                    <p style='background: white; padding: 15px; border-radius: 5px; border-left: 4px solid #2563eb; margin-top: 20px;'>
                        Keep this email for your records. You can track your support ticket by replying to this email or visiting your account dashboard.
                    </p>
                    <p style='margin-top: 20px;'>
                        If you have any urgent issues, please reach out to us at support@learnovia.com
                    </p>
                </div>
                <div class='footer'>
                    <p>© 2024 LearnOvia. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
    ";
    
    mail($email, $user_subject, $user_email_body, $user_headers);
    
    if ($mail_sent) {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Your message has been sent successfully. We\'ll respond within 24 hours.',
            'reference' => strtoupper(uniqid())
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to send message. Please try again later.'
        ]);
    }
} else {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed'
    ]);
}
?>
