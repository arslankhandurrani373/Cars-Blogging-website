<?php
session_start();
require_once("require/database_connection.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: login.php");
    exit();
}

$first_name = isset($_SESSION['first_name']) ? $_SESSION['first_name'] : "Guest";

$user_image = "icon/IMG_dp.jpg";

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    $sql = "SELECT first_name, user_image FROM users WHERE user_id = ?";
    $stmt = $connection->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->bind_result($f_name, $img);
        if ($stmt->fetch()) {
            if (!empty($f_name)) {
                $first_name = $f_name;
                $_SESSION['first_name'] = $f_name;
            }
            if (!empty($img)) {
                if (file_exists($img)) {
                    $user_image = $img;
                    $_SESSION['user_image'] = $img;
                } elseif (file_exists("uploads/users/" . $img)) {
                    $user_image = "uploads/users/" . $img;
                    $_SESSION['user_image'] = $user_image;
                }
            }
        }
        $stmt->close();
    }
}

if (isset($_SESSION['user_image']) && file_exists($_SESSION['user_image'])) {
    $user_image = $_SESSION['user_image'];
}

$role_text = ($_SESSION['role_id'] == 1) ? "Admin" : "User";

// Get counts for dashboard cards
$userCount = 0;
$feedbackCount = 0;
$blogCount = 0;

$sqlUsers = "SELECT COUNT(*) FROM user";
if ($result = $connection->query($sqlUsers)) {
    $userCount = $result->fetch_row()[0];
}

$sqlFeedback = "SELECT COUNT(*) FROM user_feedback";
if ($result = $connection->query($sqlFeedback)) {
    $feedbackCount = $result->fetch_row()[0];
}

$sqlBlogs = "SELECT COUNT(*) FROM blog";  
if ($result = $connection->query($sqlBlogs)) {
    $blogCount = $result->fetch_row()[0];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css"/>
  <style>
    .sidebar {
      color: white;
      height: 100vh;
      padding-top: 20px;
      backdrop-filter: blur(5px);
      background-color: rgba(0, 0, 0, 0.5);
      border: 1px solid rgba(255, 255, 255, 0.3);
    }
    .sidebar a {
      color: white;
      padding: 10px;
      display: block;
      text-decoration: none;
    }
    .sidebar a:hover {
      background-color: #495057;
    }
    .blur-navbar {
      backdrop-filter: blur(5px);
      background-color: rgba(0, 0, 0, 0.1);
    }
    .profile-pic {
      width: 40px;
      height: 40px;
      border-radius: 10%;
      object-fit: cover;
    }
    html {
      scroll-behavior: smooth !important;
    }
    body {
      background-image: url(icon/bgp.png);
      background-size: cover;
      background-repeat: no-repeat;
      background-attachment: fixed;
    }
  </style>
</head>
<body>
<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-3 sidebar">
      <h4 class="text-center border-bottom pb-2">Admin Panel</h4>
      <a href="admin_dashboard.php">Dashboard Home</a>
      <a href="user.php">Manage Users</a>
      <a href="admin_posts.php">Manage Posts</a>
      <a href="category.php?user_id=<?= htmlspecialchars($_SESSION['user_id']); ?>">Manage Categories</a>
      <a href="comments.php">Manage Comments</a>
      <a href="manage_feedback.php">Feedback</a>
      <a href="blogs_create.php?user_id=<?= htmlspecialchars($_SESSION['user_id']); ?>">Blogs Management</a>
    </div>

    <!-- Main Content -->
    <div class="col-9 sticky-top">
      <!-- Navbar -->
      <nav class="navbar navbar-expand-lg blur-navbar text-white border-bottom">
        <div class="container-fluid">
          <a class="navbar-brand text-white" href="#">
            <img src="icon/jeep.png" height="70" width="75" alt="Logo"> Akautocars
          </a>

          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                  data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" 
                  aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>

          <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
            <div class="navbar-nav">
              <a class="nav-link active text-white" href="admin_dashboard.php">Home</a>
              <a class="nav-link text-white" href="about.php">About Us</a>
            </div>
          </div>

          <!-- User Info -->
          <div class="text-end me-3" style="font-size: 14px; font-weight: 500;">
            <?= ($role_text !== $first_name) ? htmlspecialchars($role_text) . " - " : ""; ?>
            <?= htmlspecialchars($first_name); ?>
          </div>

          <div class="dropdown">
            <img src="<?= htmlspecialchars($user_image); ?>" class="profile-pic dropdown-toggle"
                 id="adminProfileDropdown" data-bs-toggle="dropdown" alt="Profile">
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminProfileDropdown">
              <li><a class="dropdown-item" href="admin_edit_profile.php">Edit Profile</a></li>
              <li><a class="dropdown-item" href="logout.php">Logout</a></li>
            </ul>
          </div>
        </div>
      </nav>

      <!-- Dashboard Cards -->
      <div class="container mt-5">
        <div class="row g-3">

          <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
              <div class="card-body">
                <h5 class="card-title">Users</h5>
                <p class="card-text display-4"><?= htmlspecialchars($userCount); ?></p>
                <a href="user.php" class="btn btn-light btn-sm">Manage Users</a>
              </div>
            </div>
          </div>

          <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
              <div class="card-body">
                <h5 class="card-title">Feedback</h5>
                <p class="card-text display-4"><?= htmlspecialchars($feedbackCount); ?></p>
                <a href="manage_feedback.php" class="btn btn-light btn-sm">View Feedback</a>
              </div>
            </div>
          </div>

          <div class="col-md-4">
            <div class="card text-white bg-warning mb-3">
              <div class="card-body">
                <h5 class="card-title">Blogs/Posts</h5>
                <p class="card-text display-4"><?= htmlspecialchars($blogCount); ?></p>
                <a href="admin_posts.php" class="btn btn-light btn-sm">Manage Posts</a>
              </div>
            </div>
          </div>

        </div>
      </div>
      <!-- End Dashboard Cards -->

    </div>
  </div>
</div>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
