<?php 
require_once("functions.php");
?>
<?php
 akautocars::css();
  ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Registration Form</title>
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css" />
  <style>
    body {
      background: url(icon/bgp.png);
    }

    .form-container {
      max-width: 600px;
      margin: 40px auto;
      padding: 30px;
      background: #fff;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
      border-radius: 12px;
      backdrop-filter: blur(5px);
      background-color: rgba(0, 0, 0, 0.1);
      color: white;
      border: 1px solid rgba(255, 255, 255, 0.3);

    }

    .form-title {
      text-align: center;
      margin-bottom: 25px;
    }

    .btn-space {
      margin-right: 10px;
    }

    .forgot-password {
      text-align: right;
      margin-top: 10px;
    }
  </style>
  
<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="validation/validation.js"></script>

</head>
<body>
  <?php akautocars::navbar(); ?>
<!-- onsubmit="return validation()" -->
  <div class="container">
    <div class="form-container">
      <h2 class="form-title">Registration Form</h2>
      <form id="myForm" action="registration_process.php" method="POST" enctype="multipart/form-data" onsubmit="return validation();" >
        <div class="mb-3">
          <label for="first_name" class="form-label">First Name</label>
          <input type="text" name="first_name" id="first_name" class="form-control">
          <div id="first_name_msg" class="invalid-feedback"></div>
        </div>

        <div class="mb-3">
          <label for="last_name" class="form-label">Last Name</label>
          <input type="text" name="last_name" id="last_name" class="form-control">
          <div id="last_name_msg" class="invalid-feedback"></div>
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" name="email" id="email" class="form-control">
          <div id="email_msg" class="invalid-feedback"></div>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" name="password" id="password" class="form-control">
          <div id="password_msg" class="invalid-feedback"></div>
        </div>

        <div class="mb-3">
          <label class="form-label">Gender</label><br>
          <input type="radio" name="gender" value="male"> Male
          <input type="radio" name="gender" value="female"> Female
          <div id="gender_msg" class="invalid-feedback d-block"></div>
        </div>

        <div class="mb-3">
          <label for="dob" class="form-label">Date of Birth</label>
          <input type="date" name="date_of_birth" id="dob" class="form-control">
          <div id="dob_msg" class="invalid-feedback"></div>
        </div>

        <div class="mb-3">
          <label for="address" class="form-label">Address</label>
          <textarea id="address" name="address" class="form-control"></textarea>
          <div id="address_msg" class="invalid-feedback"></div>
        </div>
        <div class="mb-3">
          <label for="profile" class="form-label">Upload Profile Image</label>
          <input type="file" id="user_image" name="user_image" class="form-control" accept="image/*">
           <div id="file_msg" class="invalid-feedback"></div>

        </div>

        <div class="mb-3 text-center">
          <button type="reset" class="btn btn-secondary btn-space">Reset</button>
          <button type="submit" name="submit" id="submit" class="btn btn-primary">Submit</button>
        </div>
        <div class="text-center mt-3">
          <a href="login.php" style="color: white; text-decoration: underline;">Already have an account? Login here</a>
        </div>

      </form>
    </div>
  </div>

  <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
  <?php akautocars::footer(); ?>

</body>

</html>