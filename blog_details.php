<?php
session_start();
require_once("require/database_connection.php");

// Check DB connection
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("location: login.php");
}
$userId = (int) $_SESSION['user_id']; // Use logged-in user's ID

// Get blog_id from URL
if (!isset($_GET['blog_id'])) {
    die("Blog ID is required.");
}
$blogId = (int) $_GET['blog_id'];

// Handle comment submission
if (isset($_POST['post_id'], $_POST['comment'])) {
    $postId = (int) $_POST['post_id'];
    $comment = $connection->real_escape_string(trim($_POST['comment']));

    if (!empty($comment)) {
        $insertQuery = "INSERT INTO post_comment (post_id, user_id, comment, is_active, created_at)
                        VALUES ($postId, $userId, '$comment', '1', NOW())";

        if (!$connection->query($insertQuery)) {
            $error_message = "Error saving comment: " . $connection->error;
        } else {
            header("Location: /current-page.php"); 
            exit();
        }
    }
}


require_once("functions.php");
akautocars::css();
akautocars::header();
akautocars::navbar_u();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posts by Blog</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css"/>
    <style>
        body {
            background: #0f2027;
            background: linear-gradient(to right, #2c5364, #203a43, #0f2027);
            color: #fff;
        }
        .card {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .card-img-top {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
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

<div class="container my-5">
    <div class="row g-4">
    <?php
    $query = "SELECT * FROM post WHERE blog_id = $blogId ORDER BY created_at DESC";
    $result = $connection->query($query);

    if ($result && $result->num_rows > 0):
        while ($row = $result->fetch_assoc()):
            $postId = $row['post_id'];
            $title = htmlspecialchars($row['post_title']);
            $summary = htmlspecialchars($row['post_summary']);
            $description = nl2br(htmlspecialchars($row['post_description']));
            $status = htmlspecialchars($row['post_status']);
            $created = $row['created_at'];
            $image = $row['featured_image'];
            $allowComments = $row['is_comment_allowed'];
    ?>
        <div class="col-md-6 col-lg-4 d-flex">
            <div class="card h-100 shadow-lg w-100">
                <?php if (!empty($image)): ?>
                    <img src="<?= htmlspecialchars($image) ?>" class="card-img-top" alt="Post Image">
                <?php endif; ?>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?= $title ?></h5>
                    <p class="card-text"><strong>Summary:</strong> <?= $summary ?></p>
                    <p class="card-text"><?= $description ?></p>
                    <p class="card-text"><small>Created: <?= $created ?></small></p>

                    <form action="view_post.php" method="get">
                        <input type="hidden" name="blog_id" value="<?= $blogId ?>">
                        <input type="hidden" name="post_id" value="<?= $postId ?>">
                        <button type="submit" class="btn btn-light mt-auto">View More</button>
                    </form>
                </div>
            </div>
        </div>
    <?php
        endwhile;
    else:
        echo "<p class='text-light'>No posts found for this blog.</p>";
    endif;
    ?>
    </div>
</div>

<?php akautocars::footer(); ?>
<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $connection->close(); ?>
