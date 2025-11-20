<?php
require_once("require/database_connection.php");
$message = '';

// Redirected success message
if (isset($_GET['success']) && $_GET['success'] == 1) {
    $message = "Post added or updated successfully!";
}

if (isset($_GET['deleted']) && $_GET['deleted'] == 1) {
    $message = "Post deleted successfully!";
}

// Handling the post request to create or update posts
if (isset($_POST['blog_id'])) { 
    $blog_id = $_POST['blog_id'] ?? '';
    $post_title = $_POST['post_title'] ?? '';
    $post_summary = $_POST['post_summary'] ?? '';
    $post_description = $_POST['post_description'] ?? '';
    $post_status = $_POST['post_status'] ?? '';
    $is_comment_allowed = isset($_POST['is_comment_allowed']) ? 1 : 0;

    // Image Upload
    $featured_image = NULL;
    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === 0) {
        $image_name = time() . '_' . basename($_FILES['featured_image']['name']);
        $target_dir = "uploads/";
        $target_file = $target_dir . $image_name;

        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        if (move_uploaded_file($_FILES['featured_image']['tmp_name'], $target_file)) {
            $featured_image = $target_file;
        } else {
            $message = "Image upload failed!";
        }
    }


    $query = "INSERT INTO post 
        (blog_id, post_title, post_summary, post_description, featured_image, post_status, is_comment_allowed) 
        VALUES 
        ('$blog_id', '$post_title', '$post_summary', '$post_description', " . 
        ($featured_image ? "'$featured_image'" : "NULL") . ", '$post_status', '$is_comment_allowed')";

    if (mysqli_query($connection, $query)) {
        header("Location: create_post.php?success=1");
        exit;
    } else {
        $message = "Error: " . mysqli_error($connection);
    }
}

// Handle delete request
if (isset($_GET['delete_post_id'])) {
    $delete_post_id = $_GET['delete_post_id'];
    $query = "DELETE FROM post WHERE post_id = '$delete_post_id'";
    if (mysqli_query($connection, $query)) {
        header("Location: create_post.php?deleted=1");
        exit;
    } else {
        $message = "Error deleting post: " . mysqli_error($connection);
    }
}

// Fetch posts
$posts_result = mysqli_query($connection, "SELECT * FROM post ORDER BY created_at DESC");

// Fetch all active blogs
$blogs = [];
$blogs_result = mysqli_query($connection, "SELECT blog_id, blog_title FROM blog WHERE blog_status='Active'");
if ($blogs_result) {
    while ($row = mysqli_fetch_assoc($blogs_result)) {
        $blogs[(int)$row['blog_id']] = $row['blog_title'];  // cast blog_id to int for keys
    }
} else {
    $message .= " Failed to fetch blogs: " . mysqli_error($connection);
}

// For editing
$post_to_edit = null;
if (isset($_GET['edit_post_id'])) {
    $edit_post_id = $_GET['edit_post_id'];
    $post_to_edit_result = mysqli_query($connection, "SELECT * FROM post WHERE post_id = '$edit_post_id'");
    if ($post_to_edit_result) {
        $post_to_edit = mysqli_fetch_assoc($post_to_edit_result);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" />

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
    .container-post {
      backdrop-filter: blur(5px);
      background-color: rgba(0, 0, 0, 0.1);
      border: 1px solid #495057;
      border-radius: 10px;
    }
    .table{
        background-color: white;
        
    }
    .blur-ak{
          backdrop-filter: blur(5px);
      background-color: rgba(0, 0, 0, 0.1);
      border: 1px solid #495057;
      color: white;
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

    <!-- Content Area -->
    <div class="col-9">
      <!-- Navbar -->
      <nav class="navbar navbar-expand-lg blur-navbar text-white border-bottom sticky-top">
        <div class="container-fluid">
          <a class="navbar-brand text-white" href="#"><img src="icon/jeep.png" height="70" width="75" alt="Logo"> Akautocars</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" 
                  aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
            <div class="navbar-nav">
              <a class="nav-link active text-white" href="admin_dashboard.php">Home</a>
              <a class="nav-link text-white" href="about.php">About US</a>
            </div>
          </div>

          <div class="text-end me-3" style="font-size: 14px; font-weight: 500;">
          </div>

          <div class="dropdown">
            <img src="<?= htmlspecialchars($user_image); ?>" class="profile-pic dropdown-toggle" id="adminProfileDropdown" data-bs-toggle="dropdown" alt="Profile">
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminProfileDropdown">
              <li><a class="dropdown-item" href="admin_edit_profile.php">Edit Profile</a></li>
              <li><a class="dropdown-item" href="logout.php">Logout</a></li>
            </ul>
          </div>
        </div>
      </nav>
<div class="container mt-5">
    <h2 class="mb-4 text-light">Create New Post</h2>

    <?php if (!empty($message)): ?>
        <div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="card p-4 shadow">
        <div class="mb-3">
            <label for="blog_id" class="form-label">Select Blog</label>
            <select name="blog_id" id="blog_id" class="form-select" required>
                <option value="">-- Choose Blog --</option>
                <?php
                foreach ($blogs as $id => $title) {
                    $selected = ($post_to_edit && ((int)$post_to_edit['blog_id'] === $id)) ? 'selected' : '';
                    echo "<option value='" . htmlspecialchars($id) . "' $selected>" . htmlspecialchars($title) . "</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3 ">
            <label for="post_title" class="form-label">Post Title</label>
            <input type="text" name="post_title" class="form-control" value="<?php echo $post_to_edit ? htmlspecialchars($post_to_edit['post_title']) : ''; ?>" required />
        </div>

        <div class="mb-3">
            <label for="post_summary" class="form-label">Post Summary</label>
            <textarea name="post_summary" class="form-control" rows="2" required><?php echo $post_to_edit ? htmlspecialchars($post_to_edit['post_summary']) : ''; ?></textarea>
        </div>

        <div class="mb-3">
            <label for="post_description" class="form-label">Post Description</label>
            <textarea name="post_description" class="form-control" rows="5" required><?php echo $post_to_edit ? htmlspecialchars($post_to_edit['post_description']) : ''; ?></textarea>
        </div>

        <div class="mb-3">
            <label for="featured_image" class="form-label">Featured Image</label>
            <input type="file" name="featured_image" class="form-control" accept="image/*" />
            <?php if ($post_to_edit && $post_to_edit['featured_image']): ?>
                <small>Current image: <a href="<?php echo htmlspecialchars($post_to_edit['featured_image']); ?>" target="_blank">View</a></small>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Post Status</label>
            <select name="post_status" class="form-select" required>
                <option value="Active" <?php echo $post_to_edit && $post_to_edit['post_status'] === 'Active' ? 'selected' : ''; ?>>Active</option>
                <option value="InActive" <?php echo $post_to_edit && $post_to_edit['post_status'] === 'InActive' ? 'selected' : ''; ?>>Inactive</option>
            </select>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="is_comment_allowed" class="form-check-input" id="comment_allowed" <?php echo $post_to_edit && $post_to_edit['is_comment_allowed'] ? 'checked' : ''; ?> />
            <label class="form-check-label" for="comment_allowed">Allow Comments</label>
        </div>

        <button type="submit" class="btn btn-primary"><?php echo $post_to_edit ? 'Update Post' : 'Create Post'; ?></button>
    </form>

    <h2 class="mt-5 text-light">All Posts</h2>
    <table class="table table-striped">
        <thead>
        <tr>
            <th>Post Title</th>
            <th>Blog</th>
            <th>Post Status</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php
        if ($posts_result) {
            while ($post = mysqli_fetch_assoc($posts_result)) {
                // Ensure blog_id is int for lookup
                $blog_id_int = (int)$post['blog_id'];
                $blog_title = $blogs[$blog_id_int] ?? 'Unknown Blog';
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($post['post_title']); ?></td>
                    <td><?php echo htmlspecialchars($blog_title); ?></td>
                    <td><?php echo htmlspecialchars($post['post_status']); ?></td>
                    <td>
                        <a href="create_post.php?edit_post_id=<?php echo htmlspecialchars($post['post_id']); ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="create_post.php?delete_post_id=<?php echo htmlspecialchars($post['post_id']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this post?')">Delete</a>
                    </td>
                </tr>
                <?php
            }
        } else {
            echo "<tr><td colspan='4'>No posts found.</td></tr>";
        }
        ?>
        </tbody>
    </table>
   
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
  $(document).ready(function () {
    $('#post').DataTable();
  });</script>
  </body></html>
