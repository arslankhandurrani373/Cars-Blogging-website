<?php
require_once("require/database_connection.php");
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

if (isset($_POST['post_id']) && isset($_POST['comment'])) {
    $postId = $_POST['post_id'];
    $comment = $connection->real_escape_string($_POST['comment']);
    $userId = 1; // You can change this to session-based user ID if needed

    if (!empty($comment)) {
        $insertQuery = "INSERT INTO post_comment (post_id, user_id, comment, is_active, created_at) 
                        VALUES ('$postId', '$userId', '$comment', TRUE, NOW())";
        $connection->query($insertQuery);
    }

    // Redirect back to a specific page after submission
    header("Location: blog_details.php ");
    exit;
}  

$connection->close();

?>
