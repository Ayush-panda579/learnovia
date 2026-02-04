    <?php
    // Start session
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Check if already logged in
    if (isset($_SESSION['user_id'])) {
        header('Location: index.php');
        exit;
    }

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

    // Handle registration form submission
    $error = '';
    $success = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $input_username = trim($_POST['username'] ?? '');
        $input_password = trim($_POST['password'] ?? '');
        $input_confirm_password = trim($_POST['confirm_password'] ?? '');
        $input_name = trim($_POST['name'] ?? '');
        
        // Validate input
        if (empty($input_username) || empty($input_password) || empty($input_confirm_password) || empty($input_name)) {
            $error = 'All fields are required.';
        } elseif (strlen($input_password) < 6) {
            $error = 'Password must be at least 6 characters long.';
        } elseif ($input_password !== $input_confirm_password) {
            $error = 'Passwords do not match.';
        } elseif (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $input_username)) {
            $error = 'Username must be 3-20 characters long and contain only letters, numbers, or underscores.';
        } elseif (!preg_match('/^[a-zA-Z\s]{2,50}$/', $input_name)) {
            $error = 'Full name must be 2-50 characters long and contain only letters and spaces.';
        } else {
            // Check if username already exists
            $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->bind_param("s", $input_username);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                $error = 'Username already taken.';
            } else {
                // Generate unique registration number
                $registration_number = 'REG-' . bin2hex(random_bytes(4)) . '-' . time();
                
                // Insert user into database
                $hashed_password = password_hash($input_password, PASSWORD_DEFAULT);
                $role = 'user'; // Default role
                $stmt = $conn->prepare("INSERT INTO users (username, password, name, registration_number, role) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $input_username, $hashed_password, $input_name, $registration_number, $role);
                if ($stmt->execute()) {
                    // Auto-login after registration
                    $_SESSION['user_id'] = $conn->insert_id;
                    $_SESSION['username'] = $input_name;
                    $_SESSION['registration_number'] = $registration_number;
                    $_SESSION['role'] = $role;
                    $success = 'Registration successful! Redirecting to dashboard...';
                    header('Refresh: 3; URL=index.php');
                } else {
                    $error = 'Registration failed. Please try again.';
                }
            }
            $stmt->close();
        }
    }

    $conn->close();
    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Register - Learnovia</title>
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Font Awesome CDN -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <!-- Custom CSS -->
        <link rel="stylesheet" href="/css/style.css">
        <style>
            body {
                font-family: 'Arial', sans-serif;
                background-color: #f8f9fa;
            }
            .register-container {
                max-width: 400px;
                margin: 100px auto;
                padding: 30px;
                background-color: #fff;
                border: 1px solid #dee2e6;
                border-radius: 10px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            }
            .section-title {
                color: #6b46c1;
                font-weight: bold;
                margin-bottom: 20px;
                text-align: center;
            }
            .error-message {
                color: red;
                text-align: center;
                margin-bottom: 15px;
                font-size: 0.9rem;
            }
            .success-message {
                color: green;
                text-align: center;
                margin-bottom: 15px;
                font-size: 0.9rem;
            }
            .btn-primary {
                background-color: #6b46c1;
                border-color: #6b46c1;
                border-radius: 25px;
                padding: 10px;
                font-weight: 500;
            }
            .btn-primary:hover {
                background-color: #5a38a5;
                border-color: #5a38a5;
            }
            .login-link {
                text-align: center;
                margin-top: 20px;
                font-size: 0.9rem;
            }
            /* Responsive Styles */
            @media (max-width: 576px) {
                .register-container {
                    margin: 50px 20px;
                    padding: 20px;
                }
                .section-title {
                    font-size: 1.8rem;
                }
                .form-label, .form-control {
                    font-size: 0.9rem;
                }
                .btn-primary {
                    padding: 8px;
                    font-size: 0.9rem;
                }
            }
        </style>
    </head>
    <body>
        <?php include 'includes/header.php'; ?>

        <div class="register-container">
            <h2 class="section-title">Register for Learnovia</h2>
            <?php if ($error): ?>
                <p class="error-message"><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>
            <?php if ($success): ?>
                <p class="success-message"><?php echo htmlspecialchars($success); ?></p>
            <?php endif; ?>
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
                </div>
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Confirm Password</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Register</button>
            </form>
            <p class="login-link">Already have an account? <a href="login.php" class="btn btn-primary">Login here</a></p>
        </div>

        <?php include 'includes/footer.php'; ?>

        <!-- Bootstrap JS and Popper.js -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>