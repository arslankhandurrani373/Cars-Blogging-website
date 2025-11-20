<?php require_once("functions.php");?>
<?php akautocars::css();?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Car Blogs</title>
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css"/>
  <style>
    body {
        background: url("icon/bgp.png") center/cover no-repeat;
        font-family: 'Segoe UI', sans-serif;
    }
    #btlogin{
    margin-left: 290px;

}
.navbar-nav{
    margin-left:400px;

}
.blur-navbar {
      backdrop-filter: blur(5px);
      background-color: rgba(0, 0, 0, 0.1);
    }
    .blog-card {
  background: rgba(255, 255, 255, 0.15);
  backdrop-filter: blur(10px);
  -webkit-backdrop-filter: blur(10px);
  border-radius: 15px;
  border: 1px solid rgba(255, 255, 255, 0.3);
  overflow: hidden;
  box-shadow: 0 0 20px rgba(0,0,0,0.15);
  color: white;
}
.blog-card .card-body {
  background-color: rgba(0, 0, 0, 0.3);
}
.card-title, .card-text {
  color: white;
}

    .blog-header {
      color: white;
      text-shadow: 1px 1px 5px black;
      padding: 100px 0;
      text-align: center;
    }

    .blog-header h1 {
      font-size: 48px;
      font-weight: bold;
    }

    .blog-card img {
      height: 200px;
      object-fit: cover;
    }

    .card-title {
      font-size: 1.25rem;
    }

    .card-text {
      font-size: 0.95rem;
    }

    .read-more-btn {
      background-color: #007bff;
      color: white;
    }

    .read-more-btn:hover {
      background-color: #0056b3;
    }
    html{
							scroll-behavior: smooth !important;
						}
  </style>
</head>
<body>
    <!-- navbar start -->
<div class="row sticky-top">
    <div class="col-12">
    <nav class="navbar navbar-expand-lg blur-navbar text-white border-bottom">
  <div class="container-fluid">
    <a class="navbar-brand text-white"  href="#"><img src="icon/jeep.png" height="70px" width="75px">  Akautocars</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <div class="navbar-nav">
        <a class="nav-link active text-white" aria-current="page" href="index.php#home">Home</a>
        <a class="nav-link text-white" href="index.php#Best Deals">Best Deals</a>
        <a class="nav-link text-white" href="index.php#about">About US</a>
        <a class="nav-link text-white" href="blogs.php">Blogs</a>
         <a class="nav-link text-white" href="feedback.php">feedback</a>

        <div id="btlogin">
        <a button type="button" class="btn btn-success" href="login.php">Login</button></a>
        <a button type="button" class="btn btn-success" href="registration.php">Register</button></a>
        </div>
      </div>
  </div>
  </div>
</nav>
    </div>
    
 </div>
 <!-- navbar end -->

  <!-- Header Section -->
  <div class="blog-header">
    <h1>Explore the Latest Car Blogs</h1>
    <p>News, Reviews & More from the Automotive World</p>
  </div>

  <!-- Blog Cards Section -->
  <div class="container my-5">
    <div class="row g-4">
      
      <!-- Blog Post 1 -->
      <div class="col-md-4">
        <div class="card blog-card shadow-sm">
          <img src="icon/sports.jpg" class="card-img-top" alt="Sports Car">
          <div class="card-body">
            <h5 class="card-title">Top 10 Sports Cars in 2025</h5>
            <p class="card-text">From Ferrari to Porsche, here’s our list of the most thrilling sports cars this year...</p>
            <a href="login.php" class="btn read-more-btn">Read More</a>
          </div>
        </div>
      </div>

      <!-- Blog Post 2 -->
      <div class="col-md-4">
        <div class="card blog-card shadow-sm">
          <img src="icon/Electric-Car.png" class="card-img-top" alt="Electric Car">
          <div class="card-body">
            <h5 class="card-title">Why Electric Cars Are Taking Over</h5>
            <p class="card-text">Electric vehicles are becoming more popular than ever. Here’s why they’re the future...</p>
            <a href="login.php" class="btn read-more-btn">Read More</a>
          </div>
        </div>
      </div>

      <!-- Blog Post 3 -->
      <div class="col-md-4">
        <div class="card blog-card shadow-sm">
          <img src="icon/Rolls.jpg" class="card-img-top" alt="Luxury Car">
          <div class="card-body">
            <h5 class="card-title">Luxury Cars That Define Elegance</h5>
            <p class="card-text">Explore the most luxurious cars in the world and what makes them so special...</p>
            <a href="login.php" class="btn read-more-btn">Read More</a>
          </div>
        </div>
      </div>

    </div>
  </div>

  <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
 <?php akautocars::footer();?>
</body>
</html>
