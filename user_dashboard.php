
<?php
session_start();
require_once("require/database_connection.php");
require_once("functions.php"); ?>
<?php akautocars::css(); ?>
<?php
 akautocars::header();
      akautocars::navbar_u();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multiple Posts with Comment Sections</title>
        <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css"/>

    <style>
        .card{
              backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            border: 1px solid rgba(236, 217, 217, 0.97);
        }
    </style>
</head>
<body>

<div class="container py-5">
    <h1 class="text-center text-white mb-5">Blog Posts</h1>
    <div class="row g-4">
         <?php
        $query = "SELECT * FROM blog WHERE blog_status = 'Active' ORDER BY created_at DESC";
        $result = mysqli_query($connection, $query);

        if (mysqli_num_rows($result) > 0) {
            while ($blog = mysqli_fetch_assoc($result)) {
                ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <img src="<?=$blog['blog_background_image'] ?>" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Blog Image">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?=$blog['blog_title'] ?></h5>
                            <p class="card-text">Click below to view full blog details.</p>
                           <a href="blog_details.php?blog_id=<?= $blog['blog_id'] ?>" class="btn btn-primary mt-auto">See More</a>

                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p>No active blogs available.</p>";
        }
        ?>

    </div>
</div>

       


<?php akautocars::footer() ?>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>    
</html>
</body>