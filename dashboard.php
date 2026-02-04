<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnOvia - Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
        }
        .dashboard-container {
            padding: 40px 0;
        }
        .dashboard-title {
            text-align: center;
            margin-bottom: 30px;
            color: #6b46c1;
            font-size: 2.5rem;
            font-weight: bold;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: scale(1.03);
        }
        .card-title {
            color: #6b46c1;
            font-weight: 600;
        }
        .btn-primary {
            background-color: #6b46c1;
            border: none;
            border-radius: 25px;
            padding: 8px 20px;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }
        .btn-primary:hover {
            background-color: #5a38a5;
            transform: scale(1.05);
        }
        .profile-card {
            text-align: center;
        }
        .profile-card img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            margin-bottom: 15px;
            border: 3px solid #6b46c1;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container dashboard-container">
        <h2 class="dashboard-title">
            Welcome, <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'User'; ?>!
        </h2>

        <!-- Profile Section -->
        <div class="row mb-5">
            <div class="col-md-4 mx-auto">
                <div class="card profile-card p-3">
                    <img src="images/default-profile.png" alt="Profile Picture">
                    <h4><?php echo htmlspecialchars($_SESSION['username']); ?></h4>
                    <p><i class="fa-solid fa-envelope"></i> <?php echo isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : 'Not Provided'; ?></p>
                    <p><i class="fa-solid fa-user-tag"></i> Role: <?php echo isset($_SESSION['role']) ? ucfirst($_SESSION['role']) : 'Unknown'; ?></p>
                    <a href="profile.php" class="btn btn-primary">View / Edit Profile</a>
                </div>
            </div>
        </div>

        <!-- User Section -->
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'user'): ?>
            <div class="user-section">
                <h3 class="text-center mb-4" style="color: #6b46c1;">Your Enrolled Courses</h3>
                <div class="row g-4">
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">Web Development</h5>
                                <p class="card-text">Progress: 25% - Continue learning HTML, CSS, and JavaScript.</p>
                                <a href="courses/Web Development/web-development.php" class="btn btn-primary">Continue</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">Data Structures & Algorithms</h5>
                                <p class="card-text">Progress: 10% - Start with arrays and linked lists.</p>
                                <a href="courses/DSA/intro.php" class="btn btn-primary">Continue</a>
                            </div>
                        </div>
                    </div>
                    <!-- Placeholder for more courses -->
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">Explore More Courses</h5>
                                <p class="card-text">Check out other available courses to continue learning.</p>
                                <a href="courses.php" class="btn btn-primary">Browse Courses</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <!-- Admin Section -->
            <div class="admin-section">
                <h3 class="text-center mb-4" style="color: #6b46c1;">Admin Management Panel</h3>
                <div class="row g-4">
                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">Manage Courses</h5>
                                <p class="card-text">Add, edit, or remove courses from the platform.</p>
                                <a href="admin/manage-courses.php" class="btn btn-primary">Manage Courses</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">Manage Users</h5>
                                <p class="card-text">View and manage user accounts and roles.</p>
                                <a href="admin/manage-users.php" class="btn btn-primary">Manage Users</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Fallback for undefined role -->
            <div class="alert alert-warning text-center" role="alert">
                Role not defined. Please contact support.
            </div>
        <?php endif; ?>
    </div>

    <?php include 'includes/footer.php'; ?>

    <!-- Bootstrap JS and Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"></script>
</body>
</html>
