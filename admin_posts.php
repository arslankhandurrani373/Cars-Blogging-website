<?php
session_start();
require_once("require/database_connection.php");

$message = '';

// Load categories
$catquery = "SELECT category_id, category_title FROM category";
$catResult = mysqli_query($connection, $catquery);

// Load active blogs
$blogQuery = "SELECT blog_id, blog_title FROM blog WHERE blog_status='Active'";
$blogResult = mysqli_query($connection, $blogQuery);

if (
    isset(
        $_POST['blog_id'],
        $_POST['post_title'],
        $_POST['post_summary'],
        $_POST['post_description'],
        $_POST['post_status'],
        $_POST['cat_id'],
        $_POST['attachment_title']
    )
) {
    $blog_id = mysqli_real_escape_string($connection, $_POST['blog_id']);
    $post_title = mysqli_real_escape_string($connection, $_POST['post_title']);
    $post_summary = mysqli_real_escape_string($connection, $_POST['post_summary']);
    $post_description = mysqli_real_escape_string($connection, $_POST['post_description']);
    $post_status = mysqli_real_escape_string($connection, $_POST['post_status']);
    $is_comment_allowed = isset($_POST['is_comment_allowed']) ? 1 : 0;
    $cat_id = mysqli_real_escape_string($connection, $_POST['cat_id']);
    $attachment_title = mysqli_real_escape_string($connection, $_POST['attachment_title']);

    // Handle featured image
    $featured_image = '';
    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === 0) {
        $image_name = time() . '_' . basename($_FILES['featured_image']['name']);
        $target_dir = "uploads/";
        $featured_image = $target_dir . $image_name;
        move_uploaded_file($_FILES['featured_image']['tmp_name'], $featured_image);
    }

    // Handle attachment file
    $attachment_path = '';
    if (isset($_FILES['attachment_path']) && $_FILES['attachment_path']['error'] === 0) {
        $attach_name = time() . '_' . basename($_FILES['attachment_path']['name']);
        $attachment_path = "uploads/" . $attach_name;
        move_uploaded_file($_FILES['attachment_path']['tmp_name'], $attachment_path);
    }

    // Insert into post
    $post_query = "INSERT INTO post (blog_id, post_title, post_summary, post_description, featured_image, post_status, is_comment_allowed) 
                   VALUES ('$blog_id', '$post_title', '$post_summary', '$post_description', '$featured_image', '$post_status', '$is_comment_allowed')";
    if (mysqli_query($connection, $post_query)) {
        $post_id = mysqli_insert_id($connection);

        // Insert into post_category
        mysqli_query($connection, "INSERT INTO post_category (post_id, category_id) VALUES ('$post_id', '$cat_id')");

        // Insert into post_atachment
        if (!empty($attachment_title) && !empty($attachment_path)) {
            mysqli_query($connection, "INSERT INTO post_atachment (post_id, post_attachment_title, post_attachment_path, is_active) 
                                       VALUES ('$post_id', '$attachment_title', '$attachment_path', 'Active')");
        }

        header("Location: admin_posts.php?success=1");
        exit;
    } else {
        $message = "Post Insert Error: " . mysqli_error($connection);
    }
}
// Handle post deletion
if (isset($_GET['delete_post_id'])) {
    $delete_post_id = mysqli_real_escape_string($connection, $_GET['delete_post_id']);
    $query = "DELETE FROM post WHERE post_id = '$delete_post_id'";
    if (mysqli_query($connection, $query)) {
        header("Location: create_post.php?deleted=1");
        exit;
    } else {
        $message = "Error deleting post: " . mysqli_error($connection);
    }
}

// Fetch all posts
$posts_result = mysqli_query($connection, "SELECT * FROM post ORDER BY created_at DESC");

// Fetch post to edit
$post_to_edit = null;
if (isset($_GET['edit_post_id'])) {
    $edit_post_id = mysqli_real_escape_string($connection, $_GET['edit_post_id']);
    $post_to_edit_result = mysqli_query($connection, "SELECT * FROM post WHERE post_id = '$edit_post_id'");
    $post_to_edit = mysqli_fetch_assoc($post_to_edit_result);
}
?>
?>

<!-- HTML FORM -->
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
    .ak-container{
          backdrop-filter: blur(5px);
      background-color: rgba(0, 0, 0, 0.1);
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
      <a href="category.php">Manage Categories</a>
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
            <img src="icon/IMG_dp.jpg" class="profile-pic dropdown-toggle" id="adminProfileDropdown" data-bs-toggle="dropdown" alt="Profile">
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminProfileDropdown">
              <li><a class="dropdown-item" href="admin_edit_profile.php">Edit Profile</a></li>
              <li><a class="dropdown-item" href="logout.php">Logout</a></li>
            </ul>
          </div>
        </div>
      </nav>

       <div class="col-lg-10 col-md-9 col-sm-8 mt-5 p-4 text-light border">
        <center><h2>Create New Post</h2></center>
    <div class="ak-container">

        <?php if ($message): ?>
            <div class="alert alert-danger"><?= $message ?></div>
        <?php endif; ?>

        <form action="" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="blog_id" class="form-label">Select Blog</label>
                <select name="blog_id" id="blog_id" class="form-select" required>
                    <option value="">-- Choose Blog --</option>
                    <?php while($blog = mysqli_fetch_assoc($blogResult)): ?>
                        <option value="<?= $blog['blog_id'] ?>"><?= htmlspecialchars($blog['blog_title']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="cat_id" class="form-label">Select Category</label>
                <select name="cat_id" id="cat_id" class="form-select" required>
                    <option value="">-- Choose Category --</option>
                    <?php while($cat = mysqli_fetch_assoc($catResult)): ?>
                        <option value="<?= $cat['category_id'] ?>"><?= htmlspecialchars($cat['category_title']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="post_title" class="form-label">Post Title</label>
                <input type="text" name="post_title" id="post_title" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="post_summary" class="form-label">Post Summary</label>
                <textarea name="post_summary" id="post_summary" class="form-control" required></textarea>
            </div>

            <div class="mb-3">
                <label for="post_description" class="form-label">Post Description</label>
                <textarea name="post_description" id="post_description" class="form-control" required></textarea>
            </div>

            <div class="mb-3">
                <label for="featured_image" class="form-label">Featured Image</label>
                <input type="file" name="featured_image" id="featured_image" class="form-control" accept="image/*">
            </div>

            <div class="mb-3">
                <label for="post_status" class="form-label">Post Status</label>
                <select name="post_status" id="post_status" class="form-select" required>
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" name="is_comment_allowed" id="is_comment_allowed" class="form-check-input">
                <label for="is_comment_allowed" class="form-check-label">Allow Comments</label>
            </div>

            <div class="mb-3">
                <label for="attachment_title" class="form-label">Attachment Title</label>
                <input type="text" name="attachment_title" id="attachment_title" class="form-control">
            </div>

            <div class="mb-3">
                <label for="attachment_path" class="form-label">Upload Attachment</label>
                <input type="file" name="attachment_path" id="attachment_path" class="form-control" accept=".pdf,.doc,.docx,.zip,.jpg,.png,.jpeg">
            </div>

            <button type="submit" class="btn btn-primary">Create Post</button>
        </form>
    </div>
    <!-- Table for displaying existing posts -->
    <table id="post" class="table table-striped">
        <thead>
            <tr>
                <th>Post Title</th>
                <th>Blog</th>
                <th>Post Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($post = mysqli_fetch_assoc($posts_result)): ?>
                <tr>
                    <td><?php echo $post['post_title']; ?></td>
                    <td>
                        <?php
                        // Get blog name
                        $blog_result = mysqli_query($connection, "SELECT blog_title FROM blog WHERE blog_id = '{$post['blog_id']}'");
                        $blog = mysqli_fetch_assoc($blog_result);
                        echo $blog['blog_title'];
                        ?>
                    </td>
                    <td><?php echo $post['post_status']; ?></td>
                    <td>
                        <a href="create_post.php?edit_post_id=<?php echo $post['post_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="create_post.php?delete_post_id=<?php echo $post['post_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this post?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
  </div>
</div>
    </div>
</div> 
</div>
<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
  $(document).ready(function () {
    $('#post').DataTable();
  });
</script>
</body>
</html>
