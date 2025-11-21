<?php
session_start();
require_once __DIR__ . '/../../controller/userC.php'; // Adjust path if needed

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Instantiate user controller
$userRepo = new UserRepository(); // Assuming UserRepository exists in userC.php
$username = $_SESSION['user']['username'] ?? null;

// Fetch user info from DB
$user = $userRepo->getUserByUsername($username);

// Fallback if user not found
if (!$user) {
    die("Utilisateur introuvable.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>User Dashboard</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- CSS Files -->
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="shortcut icon" href="assets/images/favicon.ico">
</head>
<body class="dashboard">

<!-- Header START -->
<header class="navbar-light header-sticky">
    <nav class="navbar navbar-expand-xl">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img class="light-mode-item navbar-brand-item" src="assets/images/logo.svg" alt="logo">
                <img class="dark-mode-item navbar-brand-item" src="assets/images/logo-light.svg" alt="logo">
            </a>
            <!-- Navbar toggler for mobile -->
            <button class="navbar-toggler ms-auto mx-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar items -->
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Accounts</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="account-profile.php">Profile</a></li>
                            <li><a class="dropdown-item" href="account-bookings.php">Bookings</a></li>
                            <li><a class="dropdown-item" href="account-settings.php">Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="logout.php">Sign Out</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
<!-- Header END -->

<!-- Main content START -->
<main class="container mt-4">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="card bg-light">
                <div class="card-body text-center">
                    <img class="avatar-img rounded-circle mb-2" src="assets/images/avatar/01.jpg" alt="avatar" width="100">
                    <h5><?php echo htmlspecialchars($user['full_name']); ?></h5>
                    <p><?php echo htmlspecialchars($user['email']); ?></p>
                    <ul class="list-group list-group-flush text-start">
                        <li class="list-group-item"><a href="account-profile.php">Profile</a></li>
                        <li class="list-group-item"><a href="account-bookings.php">Bookings</a></li>
                        <li class="list-group-item"><a href="account-settings.php">Settings</a></li>
                        <li class="list-group-item text-danger"><a href="logout.php">Sign Out</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Main panel -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">Personal Information</div>
                <div class="card-body">
                    <form action="update-profile.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="full_name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="full_name" id="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email address</label>
                            <input type="email" class="form-control" name="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Mobile Number</label>
                            <input type="text" class="form-control" name="phone" id="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="country" class="form-label">Country</label>
                            <select class="form-select" name="country" id="country">
                                <option value="">Select your country</option>
                                <option value="USA" <?php if($user['country']=='USA') echo 'selected'; ?>>USA</option>
                                <option value="France" <?php if($user['country']=='France') echo 'selected'; ?>>France</option>
                                <option value="India" <?php if($user['country']=='India') echo 'selected'; ?>>India</option>
                                <option value="UK" <?php if($user['country']=='UK') echo 'selected'; ?>>UK</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Update Profile</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
<!-- Main content END -->

<!-- JS Files -->
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
