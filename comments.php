<?php
require_once("require/database_connection.php");
session_start();

// if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
//     header("Location: login.php");
//     exit();
// }

// $admin_name = $_SESSION['user_name'];
// $admin_picture = $_SESSION['user_image'];

$message = "";

// Handle comment status update
if (isset($_POST['comment_id'])) {
    $comment_id = (int) $_POST['comment_id'];
    $update_comment = '';

    if (isset($_POST['activate_comment'])) {
        $update_comment = "UPDATE post_comment SET is_active = 'Active' WHERE post_comment_id = $comment_id";
    } elseif (isset($_POST['deactivate_comment'])) {
        $update_comment = "UPDATE post_comment SET is_active = 'Inactive' WHERE post_comment_id = $comment_id";
    }

    if (!empty($update_comment)) {
        $message = mysqli_query($connection, $update_comment)
            ? "Comment status updated successfully!"
            : "Error updating comment status: " . mysqli_error($connection);
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css"/>
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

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
    .form-section {
      background-color: rgba(255, 255, 255, 0.95);
      padding: 20px;
      border-radius: 10px;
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
      <a href="category.php?user_id=<?= $user['user_id'] ?>">Manage Categories</a>
      <a href="comments.php">Manage Comments</a>
      <a href="manage_feedback.php">Feedback</a>
      <a href="blogs_create.php?user_id=<?= $user['user_id'] ?>">Blogs management</a>
    </div>

    <!-- Main Content -->
    <div class="col-9">
      <!-- Navbar -->
      <nav class="navbar navbar-expand-lg blur-navbar text-white border-bottom sticky-top">
        <div class="container-fluid">
          <a class="navbar-brand text-white" href="#"><img src="icon/jeep.png" height="70px" width="75px"> Akautocars</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
            <div class="navbar-nav">
              <a class="nav-link active text-white" aria-current="page" href="gptdash.php">Home</a>
              <a class="nav-link text-white" href="about.php">About US</a>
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

      <!-- Manage Comments Section -->
      <div id="manageComments" class="container mt-5">
        <h2 class="mb-4 text-white">Manage Comments</h2>

       <div class="col-lg-10 content mt-5">
            <?php if (!empty($message)) echo "<div class='alert alert-info'>$message</div>"; ?>

            <div class="card mb-4 mt-5">
                <div class="card-header bg-success text-white">Manage Post Comments</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="Table" class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Comment ID</th>
                                    <th>Post ID</th>
                                    <th>User ID</th>
                                    <th>Comment</th>
                                    <th>Status</th>
                                    <th>Created At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $result = mysqli_query($connection, "SELECT * FROM post_comment");
                                if ($result && mysqli_num_rows($result) > 0) {
                                    while ($data = mysqli_fetch_assoc($result)) {
                                        echo "<tr>
                                            <td>{$data['post_comment_id']}</td>
                                            <td>{$data['post_id']}</td>
                                            <td>{$data['user_id']}</td>
                                            <td>" . htmlspecialchars($data['comment']) . "</td>
                                            <td>{$data['is_active']}</td>
                                            <td>{$data['created_at']}</td>
                                            <td>
                                                <form method='POST' class='d-inline'>
                                                    <input type='hidden' name='comment_id' value='{$data['post_comment_id']}'>";
                                        echo ($data['is_active'] == 'Active')
                                            ? "<button name='deactivate_comment' class='btn btn-warning btn-sm'>Inactivate</button>"
                                            : "<button name='activate_comment' class='btn btn-primary btn-sm'>Activate</button>";
                                        echo "</form>
                                            </td>
                                        </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='7' class='text-center'>No comments found.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
$(document).ready(function () {
    $('#Table').DataTable({
        "order": [[ 0, "desc" ]]
    });
});
</script>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
