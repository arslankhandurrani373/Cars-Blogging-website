<?php
// blogs_create.php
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
$post_per_page = '';
$background_image = '';
$blog_status = 'Inactive';

// Check if editing an existing blog
if (isset($_GET['edit_id'])) {
    $edit_mode = true;
    $edit_id = (int)$_GET['edit_id'];
    $result = mysqli_query($connection, "SELECT * FROM blog WHERE blog_id='$edit_id' AND user_id='$user_id'");
    if ($data = mysqli_fetch_assoc($result)) {
        $title = $data['blog_title'];
        $background_image = $data['blog_background_image'];
        $post_per_page = $data['post_per_page'];
        $blog_status = $data['blog_status'];
    }
}

// Handle form submission
if (isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'update_status') {
        $blog_id = (int) $_POST['blog_id'];
        $blog_status = mysqli_real_escape_string($connection, $_POST['blog_status']);

        $query = "UPDATE blog SET blog_status='$blog_status' WHERE blog_id='$blog_id' AND user_id='$user_id'";
        mysqli_query($connection, $query);

        $_SESSION['message'] = "<div class='alert alert-info'>Blog status updated successfully!</div>";
        header("Location: blogs_create.php");
        exit;
    } else {
        $title = mysqli_real_escape_string($connection, $_POST['title']);
        $post_per_page = (int) $_POST['post_per_page'];
        $blog_status = mysqli_real_escape_string($connection, $_POST['blog_status']);
        $blog_id = $_POST['blog_id'] ?? null;

        $background_image = null;
        if (isset($_FILES['background_image']) && $_FILES['background_image']['error'] === 0) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];

            if (in_array($_FILES['background_image']['type'], $allowed_types)) {
                $upload_dir = 'uploads/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }

                $file_name = time() . '_' . basename($_FILES['background_image']['name']);
                $target_file = $upload_dir . $file_name;

                if (move_uploaded_file($_FILES['background_image']['tmp_name'], $target_file)) {
                    $background_image = $target_file;
                }
            }
        }

        if ($blog_id && empty($background_image)) {
            $result = mysqli_query($connection, "SELECT blog_background_image FROM blog WHERE blog_id='$blog_id' AND user_id='$user_id'");
            if ($data = mysqli_fetch_assoc($result)) {
                $background_image = $data['blog_background_image'];
            }
        }

        if ($blog_id) {
            $query = "UPDATE blog SET blog_title='$title', post_per_page='$post_per_page', blog_background_image='$background_image', blog_status='$blog_status' WHERE blog_id='$blog_id' AND user_id='$user_id'";
            mysqli_query($connection, $query);
            $_SESSION['message'] = "<div class='alert alert-primary'>Blog updated successfully!</div>";
        } else {
            $query = "INSERT INTO blog (user_id, blog_title, post_per_page, blog_background_image, blog_status) VALUES ('$user_id', '$title', '$post_per_page', '$background_image', '$blog_status')";
            mysqli_query($connection, $query);
            $_SESSION['message'] = "<div class='alert alert-success'>Blog created successfully!</div>";
        }
        header("Location: blogs_create.php");
        exit;
    }
}

// Handle deletion
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    mysqli_query($connection, "DELETE FROM blog WHERE blog_id='$delete_id' AND user_id='$user_id'");
    $_SESSION['message'] = "<div class='alert alert-danger'>Blog deleted successfully!</div>";
    header("Location: blogs_create.php");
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

      <div class="ak-container mt-4 text-light mt-5">
        <?php
          if (isset($_SESSION['message'])) {
              echo $_SESSION['message'];
              unset($_SESSION['message']);
          }
        ?>

        <h2 class="text-center"><?php echo $edit_mode ? 'Edit Blog' : 'Create New Blog'; ?></h2>
        <form method="POST" enctype="multipart/form-data" class="mb-4">
          <div class="mb-3">
            <label for="title" class="form-label">Blog Title</label>
            <input type="text" id="title" name="title" class="form-control" value="<?php echo htmlspecialchars($title); ?>" required>
          </div>
          <div class="mb-3">
            <label for="post_per_page" class="form-label">Posts Per Page</label>
            <input type="number" id="post_per_page" name="post_per_page" class="form-control" value="<?php echo htmlspecialchars($post_per_page); ?>" min="1" required>
          </div>
          <div class="mb-3">
            <label for="background_image" class="form-label">Blog Background Image</label>
            <input type="file" id="background_image" name="background_image" class="form-control" accept="image/*" <?php echo $edit_mode ? '' : 'required'; ?>>
            <?php if ($edit_mode && !empty($background_image)): ?>
              <img src="<?php echo htmlspecialchars($background_image); ?>" alt="Current Background" style="max-width: 200px; margin-top: 10px;">
            <?php endif; ?>
          </div>
          <div class="mb-3">
            <label for="blog_status" class="form-label">Status</label>
            <select id="blog_status" name="blog_status" class="form-select" required>
              <option value="Active" <?php echo $blog_status === 'Active' ? 'selected' : ''; ?>>Active</option>
              <option value="Inactive" <?php echo $blog_status === 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
            </select>
          </div>
          <?php if ($edit_mode): ?>
            <input type="hidden" name="blog_id" value="<?php echo $edit_id; ?>">
          <?php endif; ?>
          <input type="hidden" name="action" value="save_blog">
          <button type="submit" class="btn btn-primary"><?php echo $edit_mode ? 'Update Blog' : 'Create Blog'; ?></button>
          <?php if ($edit_mode): ?>
            <a href="blogs_create.php" class="btn btn-secondary ms-2">Cancel</a>
          <?php endif; ?>
        </form>

        <hr class="border-white">

        <h3>All Your Blogs</h3>
        <?php
        $blogs = mysqli_query($connection, "SELECT * FROM blog WHERE user_id='$user_id' ORDER BY blog_id DESC");
        if (mysqli_num_rows($blogs) > 0):
        ?>
        <table class="table table-dark table-striped table-bordered">
          <thead>
            <tr>
              <th>#</th>
              <th>Title</th>
              <th>Posts/Page</th>
              <th>Background</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php $i=1; while ($row = mysqli_fetch_assoc($blogs)): ?>
              <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo htmlspecialchars($row['blog_title']); ?></td>
                <td><?php echo (int)$row['post_per_page']; ?></td>
                <td>
                  <?php if (!empty($row['blog_background_image'])): ?>
                    <img src="<?php echo htmlspecialchars($row['blog_background_image']); ?>" alt="BG Image" style="width: 80px; height: 50px; object-fit: cover;">
                  <?php else: ?>
                    None
                  <?php endif; ?>
                </td>
                <td>
                  <form method="POST" class="d-inline">
                    <input type="hidden" name="blog_id" value="<?php echo $row['blog_id']; ?>">
                    <select name="blog_status" onchange="this.form.submit()" class="form-select form-select-sm">
                      <option value="Active" <?php if($row['blog_status'] === 'Active') echo 'selected'; ?>>Active</option>
                      <option value="Inactive" <?php if($row['blog_status'] === 'Inactive') echo 'selected'; ?>>Inactive</option>
                    </select>
                    <input type="hidden" name="action" value="update_status">
                  </form>
                </td>
                <td>
                  <a href="blogs_create.php?edit_id=<?php echo $row['blog_id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                  <a href="blogs_create.php?delete_id=<?php echo $row['blog_id']; ?>" onclick="return confirm('Are you sure?');" class="btn btn-sm btn-danger">Delete</a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
        <?php else: ?>
          <p>No blogs found. Start by creating one!</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
