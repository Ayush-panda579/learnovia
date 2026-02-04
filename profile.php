<?php
session_start();
require_once "includes/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

/* Fetch user */
$stmt = $conn->prepare("SELECT id, username, email, first_name, last_name, profile_picture FROM users WHERE id=?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$user['first_name'] = $user['first_name'] ?? '';
$user['last_name']  = $user['last_name'] ?? '';
$user['profile_picture'] = $user['profile_picture'] ?? '';

/* Profile Update */
if (isset($_POST['update_profile'])) {
    $first = trim($_POST['first_name']);
    $last  = trim($_POST['last_name']);

    $image = $user['profile_picture'];

    if (!empty($_FILES['profile_picture']['name'])) {
        $dir = "uploads/";
        if (!is_dir($dir)) mkdir($dir,0777,true);
        $image = $dir.time()."_".$_FILES['profile_picture']['name'];
        move_uploaded_file($_FILES['profile_picture']['tmp_name'],$image);
    }

    $u = $conn->prepare("UPDATE users SET first_name=?, last_name=?, profile_picture=? WHERE id=?");
    $u->bind_param("sssi",$first,$last,$image,$_SESSION['user_id']);
    $u->execute();

    header("Location: profile.php?updated=1");
    exit;
}

/* Password Change */
if (isset($_POST['change_password'])) {
    $old = $_POST['old_password'];
    $new = $_POST['new_password'];

    $q = $conn->prepare("SELECT password FROM users WHERE id=?");
    $q->bind_param("i",$_SESSION['user_id']);
    $q->execute();
    $hash = $q->get_result()->fetch_assoc()['password'];

    if (password_verify($old,$hash)) {
        $newHash = password_hash($new,PASSWORD_DEFAULT);
        $u = $conn->prepare("UPDATE users SET password=? WHERE id=?");
        $u->bind_param("si",$newHash,$_SESSION['user_id']);
        $u->execute();
        $passSuccess="Password updated";
    } else {
        $passError="Old password incorrect";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>My Profile</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
<div class="card p-4 shadow">
<h3 class="mb-3">My Profile</h3>

<?php if(isset($_GET['updated'])) echo "<div class='alert alert-success'>Profile Updated</div>"; ?>
<?php if(isset($passSuccess)) echo "<div class='alert alert-success'>$passSuccess</div>"; ?>
<?php if(isset($passError)) echo "<div class='alert alert-danger'>$passError</div>"; ?>

<form method="POST" enctype="multipart/form-data">
<img src="<?= $user['profile_picture'] ?: 'assets/default.png' ?>" class="rounded-circle mb-3" width="120">

<input class="form-control mb-2" name="first_name" value="<?= htmlspecialchars($user['first_name']) ?>" placeholder="First Name" required>
<input class="form-control mb-2" name="last_name" value="<?= htmlspecialchars($user['last_name']) ?>" placeholder="Last Name" required>

<input type="file" name="profile_picture" class="form-control mb-3">

<button class="btn btn-primary" name="update_profile">Update Profile</button>
</form>

<hr>

<h5>Change Password</h5>
<form method="POST">
<input type="password" name="old_password" class="form-control mb-2" placeholder="Old Password" required>
<input type="password" name="new_password" class="form-control mb-2" placeholder="New Password" required>
<button class="btn btn-warning" name="change_password">Change Password</button>
</form>

<a href="logout.php" class="btn btn-danger mt-4">Logout</a>
</div>
</div>
</body>
</html>
