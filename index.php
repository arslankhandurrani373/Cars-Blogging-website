<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AK Auto Cars</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css"/>
    <style>
      #btlogin{
    margin-left: 330px;

}
.navbar-nav{
    margin-left:400px;
}
#car{
margin-left: 500px;}
.blur-navbar {
      backdrop-filter: blur(5px);
      background-color: rgba(0, 0, 0, 0.1);
    }
    .blur-header {
      backdrop-filter: blur(5px);           
      background-color: rgba(0, 0, 0, 0.1);   
     
    }
    .deals{
      backdrop-filter: blur(5px);
      background-color: rgba(0, 0, 0, 0.1);
      text-align: center;
       color:white;
       border: 1px solid rgba(255, 255, 255, 0.3);
       border-radius: 10px;
      margin-right: 120px;
      margin-left: 120px;
    }
    .blurred-cards .card {
    backdrop-filter: blur(5px);
    background-color: rgba(0, 0, 0, 0.1);
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.3);

  }
  .about{
      backdrop-filter: blur(5px);
      background-color: rgba(0, 0, 0, 0.1);
      text-align: center;
      color:white;
      border: 1px solid rgba(255, 255, 255, 0.3);
      border-radius: 10px;
      margin-right: 110px;
      margin-left: 110px;
    }
    #about{
      backdrop-filter: blur(5px);
      background-color: rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.3);
      border-radius: 20px;
    }
    #footer{
      backdrop-filter: blur(5px);
      background-color: rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.3);

    }
    html{
							scroll-behavior: smooth !important;
						}


body{
    background-image: url("icon/bgp.png");
    background-size: cover;
    background-position: center;

}
    </style>
</head>
<body>
    <div class="container-fluid">
<!-- Header -->
 <div class="row fs-2" id="home">
    <div class="col-12  text-light blur-header border-bottom ">
        <span id="car" ><img src="icon/fire.png" height="85px" width="85px"> Wellcome To AK Auto Carspot</span>
      </div> 
</div>
</div>
<!-- Header end -->
<!-- Navbar -->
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
        <a class="nav-link active text-white" aria-current="page" href="#home">Home</a>
        <a class="nav-link text-white" href="#Best Deals">Best Deals</a>
        <a class="nav-link text-white" href="#about">About US</a>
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



  <!-- slider start -->
<div class="container mt-3">
  <div class="row">
    <div class="col-2"></div>
    <div class="col-8">
      <div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="3000">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="icon/s1.jpg" class="d-block w-100" alt="Slide 1">
          </div>
          <div class="carousel-item">
            <img src="icon/s2.jpg" class="d-block w-100" alt="Slide 2">
          </div>
          <div class="carousel-item">
            <img src="icon/s4.jpg" class="d-block w-100" alt="Slide 3">
          </div>
        </div>
      </div>
    </div>
    <div class="col-2"></div>
  </div>
</div>
<!-- slider end -->


 <!-- Available feature -->
  <h1 class="deals" id="Best Deals">Best Deals</h1>
<div class="container">
  <div class="row">
    <div class="col-12">
    <div class="card-group blurred-cards">
  <div class="card">
    <img src="icon/alto.png" class="card-img-top" alt="...">
    <div class="card-body">
      <h5 class="card-title">Alto Vxr 2023 Model</h5>
      <p class="card-text">Alto Vxr 2023 Model Available in Best Price</p>
    </div>
    <div class="card-footer">
      <small class="text-body-light">Last updated 5 mins ago</small>
    </div>
  </div>
  <div class="card">
    <img src="icon/Civic.png" class="card-img-top" alt="...">
    <div class="card-body">
      <h5 class="card-title">Honda Civic 2023</h5>
      <p class="card-text">Honda Civic 2023 Model Available in Best Price</p>
    </div>
    <div class="card-footer">
      <small class="text-body-light">Last updated 3 mins ago</small>
    </div>
  </div>
  <div class="card">
    <img src="icon/corolla.jpg" class="card-img-top" alt="...">
    <div class="card-body">
      <h5 class="card-title">Totota Hybrid</h5>
      <p class="card-text">Totota Hybrid 2024 Model Available in Best Price</p>
    </div>
    <div class="card-footer">
      <small class="text-body-light">Last updated 10 mins ago</small>
    </div>
  </div>
</div>
    </div>
  </div>
</div>
 <!-- Available feature end -->
  <!-- About start -->
   <h1 class="about mt-2">About US </h1>
  <div class="container" id="about">
    <div class="row">
				<div class="col-12 my-2 ">
				</div>
        <div class="col-md-6 d-flex justify-content-center text-light">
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

      <!-- footer Start -->
       <div class="container-fluid" id="footer">
        <div class="row mt-1">
        <div class="col-4 text-light">
            <span><img src="icon/smartphone(1).png" height="50px" width="55px"> +92-303-3078890</span>
          </div>
          <div class="col-4 text-light">
            <span><img src="icon/gmail.png" height="50px" width="55px">    Akautocars123@gmaill.com</span>
          </div>
          <div class="col-4 mt-2 text-light">
            <span><p>&copy;2025 AK Website. All Rights Reserved.</p></span>
          </div>
        
       </div>
       </div>
       <!-- footer end -->


<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>