<?php
require("require/database_connection.php");
session_start();

if (isset($_SESSION['message'])) {
    echo "<div class='alert alert-info'>" . $_SESSION['message'] . "</div>";
    unset($_SESSION['message']); 
}


if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {

}



// Handle status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['user_id'])) {
    $user_id = intval($_POST['user_id']);
    if (isset($_POST['activate'])) {
        $update_query = "UPDATE user SET is_active = 'Active' WHERE user_id = $user_id";
    } elseif (isset($_POST['deactivate'])) {
        $update_query = "UPDATE user SET is_active = 'Inactive' WHERE user_id = $user_id";
    } elseif (isset($_POST['approve'])) {
        $update_query = "UPDATE user SET is_approved = 'Approved' WHERE user_id = $user_id";
    } elseif (isset($_POST['reject'])) {
        $update_query = "UPDATE user SET is_approved = 'Rejected' WHERE user_id = $user_id";
    }

    if (!empty($update_query)) {
        $message = mysqli_query($connection, $update_query) ? 
            "User status updated successfully!" : 
            "Error updating status: " . mysqli_error($connection);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Manage Users</title>
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

  <style>
    html {
      scroll-behavior: smooth !important;
    }
    body {
      background-image: url(icon/bgp.png);
      background-size: cover;
      background-repeat: no-repeat;
      background-attachment: fixed;
    }
    .sidebar {
      height: 100vh;
      color: white;
      padding-top: 20px;
      backdrop-filter: blur(5px);
      background-color: rgba(0, 0, 0, 0.5);
      border-right: 1px solid rgba(255, 255, 255, 0.3);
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
      background-color: rgba(0, 0, 0, 0.3);
      padding: 10px 20px;
    }
    .profile-pic {
      width: 40px;
      height: 40px;
      border-radius: 5px;
      object-fit: cover;
    }
    .main-content {
      padding: 20px;
    }
    .tablebg{
      background-color: white;
    }
    .main-content{
        backdrop-filter: blur(5px);
      background-color: rgba(0, 0, 0, 0.3);
    }
    #add_user{
        padding: 10px;
        border: 1px solid #495057;
        border-radius: 5px;
         backdrop-filter: blur(5px);
      background-color: rgba(0, 0, 0, 0.3);
      color: white;
      margin-left: 10px;
      
    }
    #user_aprovel{
         backdrop-filter: blur(5px);
      background-color: rgba(0, 0, 0, 0.3);
      color: white;
      border: 1px solid #495057;
        border-radius: 5px;
        margin-left: 10px;
    }
     #user_active{
         backdrop-filter: blur(5px);
      background-color: rgba(0, 0, 0, 0.3);
      color: white;
      border: 1px solid #495057;
        border-radius: 5px;
        margin-left: 10px;
    }
  </style>
</head>
<body>

<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-md-3 sidebar">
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
    <div class="col-md-9 p-0">
      <!-- Navbar -->
      <nav class="navbar navbar-expand-lg blur-navbar text-white">
        <div class="container-fluid">
          <a class="navbar-brand text-white" href="#">
            <img src="icon/jeep.png" height="50" width="55" alt="Logo"> Akautocars
          </a>
          <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup">
            <span class="navbar-toggler-icon"></span>
          </button>

          <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
            <div class="navbar-nav">
              <a class="nav-link text-white active" href="gptdash.php">Home</a>
              <a class="nav-link text-white" href="about.php">About Us</a>
            </div>
            <div class="ms-auto dropdown">
              <img src="icon/IMG_dp.jpg" class="profile-pic dropdown-toggle" data-bs-toggle="dropdown" alt="Profile">
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="admin_edit_profile.php">Edit Profile</a></li>
                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
              </ul>
            </div>
          </div>
        </div>
      </nav>

      <!-- Content -->
        <!-- Main Content -->
        <div class="col-lg-10 content mt-3">
            <?php if (!empty($message)) echo "<div class='alert alert-info'>$message</div>"; ?>

            <!-- Approval Table -->
            <div class="card"id="user_aprovel">
               <center> <div class="card-header text-white">User Approval Table</div></center>
                <div class="card-body" >
                    <div class="table-responsive">
                        <table id="approvalTable" class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>User ID</th>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Email</th>
                                    <th>Gender</th>
                                    <th>Date Of Birth</th>
                                    <th>Address</th>
                                    <th>Created</th>
                                    <th>Active Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $result = mysqli_query($connection, "SELECT * FROM user");
                                if ($result && mysqli_num_rows($result) > 0) {
                                    while ($data = mysqli_fetch_assoc($result)) {
                                        echo "<tr>
                                            <td>{$data['user_id']}</td>
                                            <td>{$data['first_name']}</td>
                                            <td>{$data['last_name']}</td>
                                            <td>{$data['email']}</td>
                                            <td>{$data['gender']}</td>
                                            <td>{$data['date_of_birth']}</td>
                                            <td>{$data['address']}</td>
                                            <td>{$data['created_at']}</td>
                                            <td>{$data['is_approved']}</td>
                                            <td>
                                                <form method='POST' class='d-inline'>
                                                    <input type='hidden' name='user_id' value='{$data['user_id']}'>";
                                        echo ($data['is_approved'] == 'Approved')
                                            ? "<button name='reject' class='btn btn-danger btn-sm'>Reject</button>"
                                            : "<button name='approve' class='btn btn-success btn-sm'>Approve</button>";
                                        echo "</form>
                                            </td>
                                        </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='9' class='text-center'>No users found.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Activation Table -->
            <div class="card mb-4 mt-3" id="user_active">
              <center>  <div class="card-header text-white">User Activation Table</div></center>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="statusTable" class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>User ID</th>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Email</th>
                                    <th>Gender</th>
                                    <th>Date Of Birth</th>
                                    <th>Address</th>
                                    <th>Created</th>
                                    <th>Active Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $result = mysqli_query($connection, "SELECT * FROM user");
                                if ($result && mysqli_num_rows($result) > 0) {
                                    while ($data = mysqli_fetch_assoc($result)) {
                                        echo "<tr>
                                            <td>{$data['user_id']}</td>
                                            <td>{$data['first_name']}</td>
                                            <td>{$data['last_name']}</td>
                                            <td>{$data['email']}</td>
                                            <td>{$data['gender']}</td>
                                            <td>{$data['date_of_birth']}</td>
                                            <td>{$data['address']}</td>
                                            <td>{$data['created_at']}</td>
                                            <td>{$data['is_active']}</td>
                                            <td>
                                                <form method='POST' class='d-inline'>
                                                    <input type='hidden' name='user_id' value='{$data['user_id']}'>";
                                        echo ($data['is_active'] == 'Active')
                                            ? "<button name='deactivate' class='btn btn-warning btn-sm'>Deactivate</button>"
                                            : "<button name='activate' class='btn btn-primary btn-sm'>Activate</button>";
                                        echo "</form>
                                            </td>
                                        </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='9' class='text-center'>No users found.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Add User Form -->
            <div class="card-header bg-dark text-white">
                
            </div>
            <div class="mt-3" id="add_user">
                <center><h3>Adding New User</h3></center>
                <!-- Add user form -->
                <form action="add_user_process.php" method="POST" enctype="multipart/form-data" class="row g-3">
                    <div class="col-md-4">
                        <label>First Name</label>
                        <input type="text" name="first_name" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label>Last Name</label>
                        <input type="text" name="last_name" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="col-md-4">
                        <label>Gender</label><br>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" id="male" value="Male" checked>
                            <label class="form-check-label" for="male">Male</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" id="female" value="Female">
                            <label class="form-check-label" for="female">Female</label>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label>Date Of Birth</label>
                        <input type="date" name="date_of_birth" class="form-control" required>
                    </div>

                    <div class="col-md-4">
                        <label>Profile Picture</label>
                        <input type="file" name="user_image" class="form-control" required accept="image/*">
                    </div>

                    <div class="col-md-4">
                        <label>Address</label>
                        <input type="text" name="address" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label>Role</label>
                        <select name="role_id" class="form-control" required>
                            <option value="1">Admin</option>
                            <option value="2">User</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label>Active Status</label>
                        <select name="is_active" class="form-control" required>
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label>Approval</label>
                        <select name="is_approved" class="form-control" required>
                            <option value="Approved">Approved</option>
                            <option value="Pending">Pending</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <button type="submit" name="add_user" class="btn btn-primary">Add User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

      </div>
    </div>
  </div>
</div>
</div>
<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
$(document).ready(function () {
    $('#Table').DataTable({
        "order": [[ 0, "desc" ]]
    });
}); </script>
</body>
</html>
