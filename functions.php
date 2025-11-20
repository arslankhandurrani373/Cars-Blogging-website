<?php 
class akautocars{
    // css start
    public static function css(){
        ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <style>
                  #btlogin{
    margin-left: 290px;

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
    
</body>
</html>
<!-- css end -->
        <?php
    }
public static function header(){
    ?>
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AK Auto Cars</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css"/>
    <style>
    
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

    <?php
}
public static function navbar(){
?>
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
        <a class="nav-link active text-white" aria-current="page" href="index.php">Home</a>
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
<?php
 }
 public static function footer(){
?>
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



<?php

 }
 public static function slider(){
    ?>
        <!-- slider start -->
  <div class="contaner">
  
    <div class="row mt-1">
      <div class="col-2">
      </div>
      <div class="col-8">
      <div id="carouselExampleDark" class="carousel carousel-light slide p-3 mb-5 bg-body-dark rounded">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active" data-bs-interval="1000">
      <img src="icon/s1.jpg" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <h5>Toyota Grande 1.8</h5>
        <p>Available at AK Auto Carspot</p>
      </div>
    </div>
    <div class="carousel-item" data-bs-interval="1000">
      <img src="icon/s2.jpg" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <h5>Indus Corolla 1999 Model 1.5</h5>
        <p>Available at AK Auto Carspot</p>
      </div>
    </div>
    <div class="carousel-item"data-bs-interval="1000">
      <img src="icon/s4.jpg" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <h5>Toyota Revo</h5>
        <p>Available at AK Auto Carspot</p>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
  </div>
</div>

      </div>
    </div>
  </div>
  <div class="col-2">
  </div>
 <!-- slider end -->
  <?php
 }
 public static function cards(){
?>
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

<?php

 }
 public static function navbar_admin(){
?>
<!-- Navbar -->
 <!-- Required Bootstrap CSS -->
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css"/>

<!-- Navbar -->
<div class="container-fluid">
  <div class="row sticky-top mt-1">
    <div class="col-12 me-5">
      <nav class="navbar navbar-expand-lg blur-navbar text-white border-bottom">
        <div class="container-fluid" id="ak">
          <!-- Brand -->
          <a class="navbar-brand text-white" href="#">
            <img src="icon/jeep.png" height="70" width="75" alt="Logo"> Akautocars
          </a>

          <!-- Toggler -->
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>

          <!-- Navbar Links and Dropdown -->
          <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
            <div class="navbar-nav me-auto">
              <a class="nav-link active text-white ms-2 me-3" href="user_dashboard.php">Home</a>
              <a class="nav-link text-white" href="about.php">About Us</a>
              <a class="nav-link text-white ms-2 me-3" href="#">Feedback</a>
            </div>

            <!-- Admin Name and Profile Dropdown -->
            <div class="dropdown d-flex align-items-center">
              <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="adminProfileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="text-end me-2">
                  <div style="font-size: 14px; font-weight: 500;">Admin Name</div>
                  <div style="font-size: 12px;">Admin</div>
                </div>
                <img src="icon/IMG_dp.jpg" alt="Profile" width="45" height="45" class="">
              </a>
              <ul class="dropdown-menu dropdown-menu-end text-dark" aria-labelledby="adminProfileDropdown">
                <li><a class="dropdown-item" href="#">Edit Profile</a></li>
                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
              </ul>
            </div>

          </div>
        </div>
      </nav>
    </div>
  </div>
</div>

<!-- Required Bootstrap JS -->
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- navbar end -->
<?php
 }
 public static function navbar_u(){
?>
<!-- Navbar -->
 <!-- Required Bootstrap CSS -->
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css"/>

<!-- Navbar -->
<?php
// session_start();

$first_name = isset($_SESSION['first_name']) ? $_SESSION['first_name'] : "Guest";

if (isset($_SESSION['user_image']) && !empty($_SESSION['user_image'])) {
    if (strpos($_SESSION['user_image'], 'uploads/') === 0) {
        
        $user_image = $_SESSION['user_image'];
    } else {
        
        $user_image = "uploads/users/" . $_SESSION['user_image'];
    }
} else {
    $user_image = "icon/IMG_dp.jpg";
}
?>


<div class="container-fluid">
  <div class="row sticky-top mt-1">
    <div class="col-12 me-5">
      <nav class="navbar navbar-expand-lg blur-navbar text-white border-bottom">
        <div class="container-fluid" id="ak">
          <!-- Brand -->
          <a class="navbar-brand text-white" href="#">
            <img src="icon/jeep.png" height="70" width="75" alt="Logo"> Akautocars
          </a>

          <!-- Toggler -->
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>

          <!-- Navbar Links -->
          <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
            <div class="navbar-nav me-auto">
              <a class="nav-link active text-white ms-2 me-3" href="user_dashboard.php">Home</a>
              <a class="nav-link text-white" href="about.php">About Us</a>
              <a class="nav-link text-white ms-2 me-3" href="#">Feedback</a>
            </div>

            <!-- User Name and Profile Image -->
            <div class="dropdown d-flex align-items-center">
              <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="adminProfileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="text-end me-2">
                  <div style="font-size: 14px; font-weight: 500;"><?= htmlspecialchars($first_name) ?></div>
                  <div style="font-size: 12px;">User</div>
                </div>
                <img src="<?= htmlspecialchars($user_image) ?>" alt="Profile" width="45" height="45" class="rounded-circle border">
              </a>
              <ul class="dropdown-menu dropdown-menu-end text-dark" aria-labelledby="adminProfileDropdown">
                <li><a class="dropdown-item" href="user_edit_profile.php">Edit Profile</a></li>
                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
              </ul>
            </div>
          </div>
        </div>
      </nav>
    </div>
  </div>
</div>


        

<!-- Required Bootstrap JS -->
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- navbar end -->
<?php

}
 public static function navbar_admin_dashbord(){
?>
<?php
session_start();
require_once("require/database_connection.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: login.php");
    exit();
}

$first_name = isset($_SESSION['first_name']) ? $_SESSION['first_name'] : "Guest";

$user_image = "icon/IMG_dp.jpg";  

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    $sql = "SELECT first_name, user_image FROM users WHERE user_id = ?";
    $stmt = $connection->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->bind_result($f_name, $img);
        if ($stmt->fetch()) {
            if (!empty($f_name)) {
                $first_name = $f_name;
                $_SESSION['first_name'] = $f_name;  
            }
            if (!empty($img)) {
                if (file_exists($img)) {
                    $user_image = $img;
                    $_SESSION['user_image'] = $img;
                } elseif (file_exists("uploads/users/" . $img)) {
                    $user_image = "uploads/users/" . $img;
                    $_SESSION['user_image'] = $user_image;
                }
            }
        }
        $stmt->close();
    }
}

if (isset($_SESSION['user_image']) && file_exists($_SESSION['user_image'])) {
    $user_image = $_SESSION['user_image'];
}

$role_text = ($_SESSION['role_id'] == 1) ? "Admin" : "User";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css"/>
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
      border-radius: 50%;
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
      <a href="category.php?user_id=<?= htmlspecialchars($_SESSION['user_id']); ?>">Manage Categories</a>
      <a href="comments.php">Manage Comments</a>
      <a href="manage_feedback.php">Feedback</a>
      <a href="blogs_create.php?user_id=<?= htmlspecialchars($_SESSION['user_id']); ?>">Blogs Management</a>
    </div>

    <!-- Main Content -->
    <div class="col-9 sticky-top">
      <!-- Navbar -->
      <nav class="navbar navbar-expand-lg blur-navbar text-white border-bottom">
        <div class="container-fluid">
          <a class="navbar-brand text-white" href="#">
            <img src="icon/jeep.png" height="70" width="75" alt="Logo"> Akautocars
          </a>

          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                  data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" 
                  aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>

          <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
            <div class="navbar-nav">
              <a class="nav-link active text-white" href="admin_dashboard.php">Home</a>
              <a class="nav-link text-white" href="about.php">About Us</a>
            </div>
          </div>

          <!-- User Info -->
          <div class="text-end me-3" style="font-size: 14px; font-weight: 500;">
            <?= ($role_text !== $first_name) ? htmlspecialchars($role_text) . " - " : ""; ?>
            <?= htmlspecialchars($first_name); ?>
          </div>

          <div class="dropdown">
            <img src="<?= htmlspecialchars($user_image); ?>" class="profile-pic dropdown-toggle"
                 id="adminProfileDropdown" data-bs-toggle="dropdown" alt="Profile">
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminProfileDropdown">
              <li><a class="dropdown-item" href="#">Edit Profile</a></li>
              <li><a class="dropdown-item" href="logout.php">Logout</a></li>
            </ul>
          </div>
        </div>
      </nav>
    </div>
  </div>
</div>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php

 }
}
?>