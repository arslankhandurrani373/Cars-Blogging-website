<?php 
session_start();
require_once("functions.php");?>
<?php akautocars::css();

if (isset($_SESSION['error_message'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">'
        . $_SESSION['error_message'] .
        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
    unset($_SESSION['error_message']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login Form</title>
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css"/>
  <style>
    body {
      background:url(icon/bgp.png);
    }

    .login-container {
      max-width: 400px;
      margin: 80px auto;
      padding: 30px;
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(12px);
      border-radius: 16px;
      box-shadow: 0 0 25px rgba(0, 0, 0, 0.2);
      border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .form-title {
      text-align: center;
      margin-bottom: 25px;
      color: #fff;
    }

    label, .form-check-label {
      color: #fff;
    }

    .form-control {
      background-color: rgba(255, 255, 255, 0.8);
    }

    .links {
      text-align: center;
      margin-top: 15px;
    }

    .links a {
      color: #ffffff;
      text-decoration: underline;
      display: block;
    }

    .links a:hover {
      color: #cceeff;
    }
    .invalid-feedback {
  display: none;
}

  </style>
  	<script src="validation/email_validation.js"></script>
</head>
<body>
    <?php akautocars::navbar(); ?>
<!-- "return validateLogin(event)" -->
  <div class="container">
    <div class="login-container">
      <h2 class="form-title">Login</h2>
      <form id="loginForm" action="log_proc.php" method="POST" >

      <div class="mb-3">
        <label for="email" class="form-label">Email address</label>
        <input type="text" id="email" name="email" class="form-control" required>
        <div class="invalid-feedback" id="email-error">Please enter a valid email (e.g. user@example.com).</div>
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" id="password" name="password" class="form-control" required>
        <div class="invalid-feedback" id="password-error">
          Password must be at least 8 character.
        </div>
      </div>


      <div class="d-grid">
        <button type="submit" class="btn btn-primary">Login</button>
      </div>
      <div class="links mt-3">
          <a href="#">Forgot Password?</a>
          <a href="registration.php">Don't have an account? Register here</a>
        </div>
    </form>
    </div>
  </div>

  <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
   <?php akautocars::footer();?>

</body>
</html>
