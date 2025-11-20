<?php 
require_once("require/database_connection.php");
$result = $connection->query("SELECT * FROM user_feedback ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Manage Feedback</title>
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

  <style>
    .sidebar {
      color: white;
      height: 100vh;
      padding-top: 20px;
      backdrop-filter: blur(5px);
      background-color: rgba(0, 0, 0, 0.5);
      border-right: 1px solid rgba(255, 255, 255, 0.3);
      position: fixed;
      top: 0;
      left: 0;
      width: 250px;
      overflow-y: auto;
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

    .main-content {
      margin-left: 250px;
      /* padding: 20px; */
    }
    .f-container{
     margin-left: 250px;
     padding: 20px;
     background-color: white;
     border: #495057;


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
      min-height: 100vh;
    }
  </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <h4 class="text-center border-bottom pb-3 ">Admin Panel</h4>
     <a href="admin_dashboard.php">Dashboard Home</a>
      <a href="user.php">Manage Users</a>
      <a href="admin_posts.php">Manage Posts</a>
      <a href="category.php?user_id=<?= $user['user_id'] ?>">Manage Categories</a>
      <a href="comments.php">Manage Comments</a>
      <a href="manage_feedback.php">Feedback</a>
      <a href="blogs_create.php?user_id=<?= $user['user_id'] ?>">Blogs management</a>
</div>

<!-- Main Content -->
<div class="main-content">
  <!-- Navbar -->
      <nav class="navbar navbar-expand-lg blur-navbar text-white border-bottom sticky-top mb-4">
    <div class="container-fluid">
      <a class="navbar-brand text-white" href="#"><img src="icon/jeep.png" height="70px" width="75px"> Akautocars</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
        <div class="navbar-nav">
          <a class="nav-link active text-white" href="admin_dashboard.php">Home</a>
          <a class="nav-link text-white" href="about.php">About Us</a>
        </div>
      </div>
      <div class="dropdown">
        <img src="icon/IMG_dp.jpg" class="profile-pic dropdown-toggle" data-bs-toggle="dropdown" alt="Profile">
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="admin_edit_profile.php">Edit Profile</a></li>
          <li><a class="dropdown-item" href="logout.php">Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>
  </div>

  <!-- Manage Feedbacks Section -->
   <div class="f-container">
  <section id="manageFeedbacks" class="mb-5">
    <h2 class="mb-4 ">Manage Feedbacks</h2>
    <table id="Table" class="table table-bordered table-striped" >
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['feedback_id'] ?></td>
                        <td><?= htmlspecialchars($row['user_name']) ?></td>
                        <td><?= htmlspecialchars($row['user_email']) ?></td>
                        <td><?= nl2br(htmlspecialchars($row['feedback'])) ?></td>
                        <td><?= $row['created_at'] ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-center">No feedbacks found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
$(document).ready(function () {
    $('#Table').DataTable({
        "order": [[ 0, "desc" ]]
    });
}); </script>
<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
