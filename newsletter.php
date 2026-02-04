<?php
// Newsletter subscription handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // In a real application, you would save this to a database
        // For now, we'll just simulate success
        
        // You could integrate with services like Mailchimp, ConvertKit, etc.
        // Example: saveToNewsletter($email);
        
        $success_message = "Thank you for subscribing! You'll receive our latest updates soon.";
        
        // Redirect back to home page with success message
        header("Location: index.php?newsletter=success");
        exit;
    } else {
        $error_message = "Please enter a valid email address.";
        header("Location: index.php?newsletter=error");
        exit;
    }
} else {
    // If accessed directly, redirect to home
    header("Location: index.php");
    exit;
}

// Function to save email to database (example)
function saveToNewsletter($email) {
    // Database connection and insertion logic would go here
    // Example:
    // $pdo = new PDO("mysql:host=localhost;dbname=learnovia", $username, $password);
    // $stmt = $pdo->prepare("INSERT INTO newsletter_subscribers (email, subscribed_at) VALUES (?, NOW())");
    // $stmt->execute([$email]);
    return true;
}
?>