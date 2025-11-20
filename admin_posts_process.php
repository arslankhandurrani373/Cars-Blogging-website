<?php
session_start();
require_once("require/database_connection.php");

if (isset($_POST['submit'])) {
    $post_title = $_POST['post_title'];
    $post_summary  = $_POST['post_summary'];
    $post_description    = $_POST['post_description'];
    $file = $_FILES['file'];

    $img = "post";  

    if (!is_dir($img)) {
        if (!mkdir($img)) {
            die("Couldn't create directory $img");
        }
    }

    
    $tmp_name = $_FILES['file']['tmp_name'];
    $filename = time() . "_" . $_FILES['file']['name'];  
    $file_path = $img . "/" . $filename;  

    if ($_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        echo "File upload error: " . $_FILES['file']['error'];
    } else {
        if (move_uploaded_file($tmp_name, $file_path)) {
          
        } else {
            echo "Error uploading file!<br>";
        }
    }

    $query = "INSERT INTO post (post_title, post_summary, post_description, featured_image) 
              VALUES ( ?, ?, ?, ?)";



    $stmt = mysqli_prepare($connection, $query);

    if ($stmt === false) {
        echo "Error preparing the statement: " . mysqli_error($connection);
    } else {
    
        mysqli_stmt_bind_param($stmt, "ssss", $post_title, $post_summary, $post_description, $file_path);

        if (mysqli_stmt_execute($stmt)) {
            echo "Record inserted successfully!";
        } else {
            echo "Error inserting record: " . mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    }
}
mysqli_close($connection);
?>
