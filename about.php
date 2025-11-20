<?php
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
    <title>Document</title>
        <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css"/>

</head>
<body>
    <!-- About start -->
   <h1 class="about mt-2">About US </h1>
  <div class="container" id="about">
    <div class="row">
				<div class="col-12 my-2 ">
				</div>
        <div class="col-md-6 d-flex justify-content-center text-black">
					<img src="icon/IMG_dp.jpg" class="img-fluid w-75" alt="not loaded.....">
				</div>
				<div class="col-md-6 text-light">
          <h1>Arslan Khan Durrani</h1>
					<p>Owner of Ak Autocarspot since 2021 best dealer of cars Jamshoro and also imports branded cars from foren Countries</p>
          <h3>Message From Owner:</h3>
          <p>Works Hard you do every thing nothing is difficult to do.</p>
				</div>
			</div>
  </div>
    <!-- About end -->
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <?php akautocars::footer();?>

</body>
</html>