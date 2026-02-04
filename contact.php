<?php
// Start session
session_start();

// Include the header
include 'includes/header.php';

// Database configuration
$host = "localhost";
$username = "root";
$password = "";
$database = "learnovia";

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
$success_message = '';
$error_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error_message = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Invalid email format.';
    } else {
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $subject, $message);
        if ($stmt->execute()) {
            $success_message = 'Your message has been sent successfully!';
        } else {
            $error_message = 'Failed to send your message. Please try again later.';
        }
        $stmt->close();
    }
}
$conn->close();
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="section-div">
                <h2 class="section-title">Contact Us</h2>
                <p class="text-center">If you have any questions, feedback, or need support, feel free to reach out. We're here to help!</p>

                <?php if ($success_message): ?>
                    <div class="alert alert-success" role="alert">
                        <?php echo htmlspecialchars($success_message); ?>
                    </div>
                <?php elseif ($error_message): ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo htmlspecialchars($error_message); ?>
                    </div>
                <?php endif; ?>

                <div class="contact-container">
                    <form action="contact.php" method="post" class="contact-form">
                        <div class="mb-3">
                            <label for="name" class="form-label"><i class="fas fa-user me-2"></i>Your Name:</label>
                            <input type="text" class="form-control" id="name" name="name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label"><i class="fas fa-envelope me-2"></i>Your Email:</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label"><i class="fas fa-tag me-2"></i>Subject:</label>
                            <input type="text" class="form-control" id="subject" name="subject" value="<?php echo isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label"><i class="fas fa-comment me-2"></i>Your Message:</label>
                            <textarea class="form-control" id="message" name="message" rows="5" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Send Message</button>
                    </form>

                    <div class="contact-info mt-4">
                        <h3><i class="fas fa-info-circle me-2"></i>Our Contact Details</h3>
                        <p><i class="fas fa-envelope me-2"></i><strong>Email:</strong> support@learnovia.com</p>
                        <p><i class="fas fa-phone me-2"></i><strong>Phone:</strong> +91 7978077028</p>
                        <p><i class="fas fa-map-marker-alt me-2"></i><strong>Address:</strong> LearnOvia HQ, Knowledge Park, Mumbai, India</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="footer bg-light py-4">
    <div class="container text-center">
        <p>© <?php echo date('Y'); ?> LearnOvia. All rights reserved.</p>
        <p>
            <a href="about.php" class="text-decoration-none text-dark">About</a> | 
            <a href="contact.php" class="text-decoration-none text-dark">Contact</a> | 
            <a href="privacy.php" class="text-decoration-none text-dark">Privacy Policy</a>
        </p>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<style>
    .section-title {
        color: #6b46c1;
        font-weight: bold;
        margin-bottom: 20px;
        margin-top: 30px;
        text-align: center;
    }
    .section-div {
        margin-bottom: 30px;
        padding: 20px;
        background-color: #fff;
        border: 1px solid #dee2e6;
        border-radius: 5px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    .contact-container {
        max-width: 800px;
        margin: 0 auto;
    }
    .contact-form {
        background-color: #f8f9fa;
        padding: 20px;
        border-radius: 5px;
        margin-bottom: 20px;
    }
    .contact-form .form-label {
        color: #333;
        font-weight: 500;
    }
    .contact-form .form-label i {
        color: #6b46c1;
    }
    .contact-form .form-control {
        border-radius: 5px;
    }
    .contact-form .btn-primary {
        background-color: #6b46c1;
        border-color: #6b46c1;
        padding: 10px;
        font-weight: 500;
    }
    .contact-form .btn-primary:hover {
        background-color: #5a38a5;
        border-color: #5a38a5;
    }
    .contact-info {
        background-color: #e9f7ef;
        padding: 20px;
        border-radius: 5px;
        text-align: center;
    }
    .contact-info h3 {
        color: #6b46c1;
        margin-bottom: 15px;
    }
    .contact-info p {
        margin-bottom: 10px;
        font-size: 1.1rem;
        color: #333;
    }
    .contact-info i {
        color: #6b46c1;
    }
    .alert-success, .alert-danger {
        max-width: 600px;
        margin: 0 auto 20px;
        text-align: center;
    }
    .footer {
        background-color: #f0f5ff;
        padding: 20px 0;
        text-align: center;
        color: #333;
    }
    @media (max-width: 768px) {
        .contact-container {
            padding: 0 15px;
        }
        .contact-form, .contact-info {
            padding: 15px;
        }
    }
</style>
</body>
</html>