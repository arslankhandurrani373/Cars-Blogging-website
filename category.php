<?php
// category_manage.php
session_start();
require_once("require/database_connection.php");

// Ensure admin access
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$edit_mode = false;

// Initialize variables
$title = '';
$description = '';
$category_status = 'InActive';

// Check if editing an existing category
if (isset($_GET['edit_id'])) {
    $edit_mode = true;
    $edit_id = (int)$_GET['edit_id'];
    $result = mysqli_query($connection, "SELECT * FROM category WHERE category_id='$edit_id'");
    if ($data = mysqli_fetch_assoc($result)) {
        $title = $data['category_title'];
        $description = $data['category_description'];
        $category_status = $data['category_status'];
    }
}

// Handle form submission
if (isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'update_status') {
        $category_id = (int) $_POST['category_id'];
        $category_status = mysqli_real_escape_string($connection, $_POST['category_status']);

        $query = "UPDATE category 
                  SET category_status = '$category_status', updated_at = NOW() 
                  WHERE category_id = '$category_id'";

        mysqli_query($connection, $query);

        $_SESSION['message'] = "<div class='alert alert-info'>Category status updated successfully!</div>";
        header("Location: category.php");
        exit;
    } else {
        $title = mysqli_real_escape_string($connection, $_POST['title']);
        $description = mysqli_real_escape_string($connection, $_POST['description']);
        $category_status = mysqli_real_escape_string($connection, $_POST['category_status']);
        $category_id = $_POST['category_id'] ?? null;

        if ($category_id) {
            $query = "UPDATE category 
                      SET category_title = '$title', 
                          category_description = '$description', 
                          category_status = '$category_status', 
                          updated_at = NOW() 
                      WHERE category_id = '$category_id'";

            $_SESSION['message'] = "<div class='alert alert-primary'>Category updated successfully!</div>";
        } else {
            $query = "INSERT INTO category (category_title, category_description, category_status) 
                      VALUES ('$title', '$description', '$category_status')";

            $_SESSION['message'] = "<div class='alert alert-success'>Category created successfully!</div>";
        }

        mysqli_query($connection, $query);
        header("Location: category.php");
        exit;
    }
}

// Handle deletion
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    mysqli_query($connection, "DELETE FROM category WHERE category_id='$delete_id'");
    $_SESSION['message'] = "<div class='alert alert-danger'>Category deleted successfully!</div>";
    header("Location: category.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Blogs Management - Admin Panel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css" />
  <style>
    body {
      background-image: url(icon/bgp.png);
      background-size: cover;
      color: white;
    }
    .sidebar {
      background-color: rgba(0, 0, 0, 0.6);
      height: 100vh;
      padding-top: 20px;
    }
    .sidebar a {
      color: white;
      display: block;
      padding: 10px;
      text-decoration: none;
    }
    .sidebar a:hover {
      background-color: #495057;
    }
    .blur-navbar {
      backdrop-filter: blur(5px);
      background-color: rgba(0, 0, 0, 0.3);
    }
    .profile-pic {
      width: 40px;
      height: 40px;
      border-radius: 10%;
      object-fit: cover;
    }
    .ak-container {
      background-color: rgba(0, 0, 0, 0.3);
      backdrop-filter: blur(5px);
      padding: 30px;
      margin-left: 30px;
      border-radius: 10px;
    }
    table, th, td {
      border-color: white !important;
    }
    .table thead th {
      border-bottom: 2px solid white !important;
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
    <div class="col-md-9">
      <!-- Navbar -->
      <nav class="navbar navbar-expand-lg blur-navbar text-white border-bottom">
        <div class="container-fluid">
          <a class="navbar-brand text-white" href="#">
            <img src="icon/jeep.png" height="70" width="75" alt="Logo"> Akautocars
          </a>
          <div class="dropdown ms-auto">
            <img src="icon/IMG_dp.jpg" class="profile-pic dropdown-toggle" id="adminProfileDropdown" data-bs-toggle="dropdown" alt="Profile">
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="admin_edit_profile.php">Edit Profile</a></li>
              <li><a class="dropdown-item" href="logout.php">Logout</a></li>
            </ul>
          </div>
        </div>
      </nav>
<div class="ak-container mt-5">
  <?php
    if (isset($_SESSION['message'])) {
        echo $_SESSION['message'];
        unset($_SESSION['message']);
    }
  ?>
  <h2 class="text-center"><?php echo $edit_mode ? 'Edit Category' : 'Create New Category'; ?></h2>
  <form method="POST" class="mb-4">
    <div class="mb-3">
      <label for="title" class="form-label">Category Title</label>
      <input type="text" id="title" name="title" class="form-control" value="<?php echo htmlspecialchars($title); ?>" required>
    </div>
    <div class="mb-3">
      <label for="description" class="form-label">Description</label>
      <textarea id="description" name="description" class="form-control" required><?php echo htmlspecialchars($description); ?></textarea>
    </div>
    <div class="mb-3">
      <label for="category_status" class="form-label">Status</label>
      <select id="category_status" name="category_status" class="form-select" required>
        <option value="Active" <?php echo $category_status === 'Active' ? 'selected' : ''; ?>>Active</option>
        <option value="InActive" <?php echo $category_status === 'InActive' ? 'selected' : ''; ?>>InActive</option>
      </select>
    </div>
    <?php if ($edit_mode): ?>
      <input type="hidden" name="category_id" value="<?php echo $edit_id; ?>">
    <?php endif; ?>
    <input type="hidden" name="action" value="save_category">
    <button type="submit" class="btn btn-primary"><?php echo $edit_mode ? 'Update Category' : 'Create Category'; ?></button>
    <?php if ($edit_mode): ?>
      <a href="category.php" class="btn btn-secondary ms-2">Cancel</a>
    <?php endif; ?>
  </form>

  <hr>
  <h3>All Categories</h3>
  <?php
  $categories = mysqli_query($connection, "SELECT * FROM category ORDER BY category_id DESC");
  if (mysqli_num_rows($categories) > 0):
  ?>
  <table class="table table-bordered table-dark">
    <thead>
      <tr>
        <th>#</th>
        <th>Title</th>
        <th>Description</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php $i=1; while ($row = mysqli_fetch_assoc($categories)): ?>
        <tr>
          <td><?php echo $i++; ?></td>
          <td><?php echo htmlspecialchars($row['category_title']); ?></td>
          <td><?php echo htmlspecialchars($row['category_description']); ?></td>
          <td>
            <form method="POST" class="d-inline">
              <input type="hidden" name="category_id" value="<?php echo $row['category_id']; ?>">
              <select name="category_status" onchange="this.form.submit()" class="form-select form-select-sm">
                <option value="Active" <?php if($row['category_status'] === 'Active') echo 'selected'; ?>>Active</option>
                <option value="InActive" <?php if($row['category_status'] === 'InActive') echo 'selected'; ?>>InActive</option>
              </select>
              <input type="hidden" name="action" value="update_status">
            </form>
          </td>
          <td>
            <a href="" class="btn btn-sm btn-warning">Edit</a>
            <a href="" onclick="return confirm('Are you sure?');" class="btn btn-sm btn-danger">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
  <?php else: ?>
    <p>No categories found. Start by creating one!</p>
  <?php endif; ?>
</div>
<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
