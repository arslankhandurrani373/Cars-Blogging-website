<?php
require_once("functions.php");
require_once("require/database_connection.php");

if (isset($_POST['submit'])) {
    if (isset($_POST['user_name'], $_POST['user_email'], $_POST['feedback'])) {
        $user_name = $_POST['user_name'];
        $user_email = $_POST['user_email'];
        $feedback = $_POST['feedback'];

        //  SQL query
        $query = "INSERT INTO user_feedback (user_name, user_email, feedback)
                  VALUES ('$user_name', '$user_email', '$feedback')";

        if (mysqli_query($connection, $query)) {
      	header("location:feedback.php?msg=Enter Feedback submitted successfully...");
         exit();
        } else {
            echo "Error inserting record: " . mysqli_error($connection);
        }
    }
}
?>
