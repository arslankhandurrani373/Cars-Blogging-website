<?php
session_start();
require_once("require/database_connection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$userId = (int) $_SESSION['user_id'];

if (!isset($_GET['blog_id']) || !isset($_GET['post_id'])) {
    die("Blog ID and Post ID are required.");
}
$blogId = (int) $_GET['blog_id'];
$postId = (int) $_GET['post_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment'])) {
    $comment = $connection->real_escape_string(trim($_POST['comment']));
    if (!empty($comment)) {
        $insertComment = "INSERT INTO post_comment (post_id, user_id, comment, is_active, created_at)
                          VALUES ($postId, $userId, '$comment', 1, NOW())";
        $connection->query($insertComment);
        header("Location: " . $_SERVER['REQUEST_URI']);
        exit();
    }
}

$postQuery = "SELECT * FROM post WHERE post_id = $postId AND blog_id = $blogId";
$postResult = $connection->query($postQuery);
if (!$postResult || $postResult->num_rows == 0) {
    die("Post not found.");
}
$post = $postResult->fetch_assoc();

$attachments = [];
$attachmentQuery = "SELECT * FROM post_attachment WHERE post_id = $postId AND is_active = 1";
$attachmentResult = $connection->query($attachmentQuery);
if ($attachmentResult && $attachmentResult->num_rows > 0) {
    while ($row = $attachmentResult->fetch_assoc()) {
        $attachments[] = $row;
    }
}

$comments = [];
$commentQuery = "SELECT c.comment, c.created_at, u.first_name, u.last_name
                 FROM post_comment c
                 JOIN user u ON c.user_id = u.user_id
                 WHERE c.post_id = $postId AND c.is_active = 1
                 ORDER BY c.created_at DESC";
$commentResult = $connection->query($commentQuery);
if ($commentResult && $commentResult->num_rows > 0) {
    while ($row = $commentResult->fetch_assoc()) {
        $comments[] = $row;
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
    <title>View Post</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css"/>
    <style>
        body {
            background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
            color: #fff;
        }
        .card, .comment-box {
            backdrop-filter: blur(10px);
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            color: #fff;
        }
        .attachment-link {
            color: #00bfff;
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
    <div class="card p-4 mb-4">
        <h2><?= htmlspecialchars($post['post_title']) ?></h2>
        <?php if (!empty($post['featured_image'])): ?>
            <img src="<?= htmlspecialchars($post['featured_image']) ?>" class="img-fluid mb-3" alt="Post Image">
        <?php endif; ?>
        <p><strong>Summary:</strong> <?= htmlspecialchars($post['post_summary']) ?></p>
        <p><?= nl2br(htmlspecialchars($post['post_description'])) ?></p>

        <?php if (!empty($attachments)): ?>
            <div class="mt-3">
                <h5>Attachments:</h5>
                <ul>
                    <?php foreach ($attachments as $file): ?>
                        <li>
                            <a class="attachment-link" href="<?= htmlspecialchars($file['file_path']) ?>" target="_blank">
                                <?= htmlspecialchars($file['file_name']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>

    <div class="comment-box p-4 mb-4">
        <h4>Comments</h4>
        <?php if (!empty($comments)): ?>
            <?php foreach ($comments as $c): ?>
                <div class="mb-3 border-bottom pb-2">
                    <strong><?= htmlspecialchars($c['first_name'] . ' ' . $c['last_name']) ?></strong>
                    <small class="text-light">on <?= $c['created_at'] ?></small>
                    <p><?= nl2br(htmlspecialchars($c['comment'])) ?></p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No comments yet.</p>
        <?php endif; ?>
    </div>

    <div class="comment-box p-4">
        <h4>Leave a Comment</h4>
        <form method="post">
            <div class="mb-3">
                <textarea name="comment" class="form-control" rows="3" required placeholder="Write your comment..."></textarea>
            </div>
            <button type="submit" class="btn btn-light">Post Comment</button>
        </form>
    </div>
</div>

<?php akautocars::footer(); ?>
<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $connection->close(); ?>
