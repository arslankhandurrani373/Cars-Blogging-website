<?php
session_start();
require_once("require/database_connection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Get user data
$sql = "SELECT * FROM user WHERE user_id = $user_id";
$result = mysqli_query($connection, $sql);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    die("User not found");
}

$message = '';

if (isset($_POST['submit'])) {
    // Get data from form
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $dob = $_POST['date_of_birth'];
    $address = $_POST['address'];

    // Profile picture upload
    $user_image = $user['user_image']; // default to current image
    if (isset($_FILES['user_image']) && $_FILES['user_image']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['user_image']['tmp_name'];
        $file_name = basename($_FILES['user_image']['name']);
        $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
        $new_file_name = "profile_" . $user_id . "_" . time() . "." . $file_ext;
        $upload_dir = "uploads/profile_pics/";

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true); // create folder if not exists
        }

        $upload_path = $upload_dir . $new_file_name;

        if (move_uploaded_file($file_tmp, $upload_path)) {
            $user_image = $upload_path;
        }
    }

    // Update query
    $update_sql = "UPDATE user SET
        first_name='$first_name',
        last_name='$last_name',
        email='$email',
        gender='$gender',
        date_of_birth='$dob',
        address='$address',
        user_image='$user_image'
        WHERE user_id=$user_id";

    if (mysqli_query($connection, $update_sql)) {
        $message = "Profile updated successfully!";
        // Refresh user data
        $result = mysqli_query($connection, $sql);
        $user = mysqli_fetch_assoc($result);
    } else {
        $message = "Error updating profile.";
    }
}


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
      border-radius: 10%;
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
    .ak{
        margin-top: 50px;
        margin-left: 200px;
        margin-right: 200px;
        backdrop-filter: blur(5px);
      background-color: rgba(0, 0, 0, 0.5);
      border: 1px solid rgba(255, 255, 255, 0.3);
        color: white;
    }
   
  </style>
</head>
<body>
<div class="container-fluid">
  <div class="row">

    <!-- Main Content -->
    <div class="col-12 sticky-top">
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
              <li><a class="dropdown-item" href="admin_edit_profile.php">Edit Profile</a></li>
              <li><a class="dropdown-item" href="logout.php">Logout</a></li>
            </ul>
          </div>
        </div>
      </nav>
    </div>
  </div>
</div>
<div class="ak">
        <h2 class="text-light">Edit Profile</h2>

    <?php if ($message != '') {
        echo "<div class='alert alert-info'>$message</div>";
    } ?>

    <!-- Display current profile picture -->
    <?php if (!empty($user['user_image']) && file_exists($user['user_image'])): ?>
        <div class="mb-3">
            <img src="<?php echo $user['user_image']; ?>" width="150" class="img-thumbnail" alt="Profile Picture">
        </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label>First Name</label>
            <input type="text" name="first_name" value="<?php echo $user['first_name']; ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Last Name</label>
            <input type="text" name="last_name" value="<?php echo $user['last_name']; ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" value="<?php echo $user['email']; ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Gender</label>
            <select name="gender" class="form-select" required>
                <option value="Male" <?php if ($user['gender'] == 'Male') echo 'selected'; ?>>Male</option>
                <option value="Female" <?php if ($user['gender'] == 'Female') echo 'selected'; ?>>Female</option>
                <option value="Other" <?php if ($user['gender'] == 'Other') echo 'selected'; ?>>Other</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Date of Birth</label>
            <input type="date" name="date_of_birth" value="<?php echo $user['date_of_birth']; ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Address</label>
            <textarea name="address" class="form-control" required><?php echo $user['address']; ?></textarea>
        </div>

        <div class="mb-3">
            <label>Profile Picture</label>
            <input type="file" name="user_image" accept="image/*" class="form-control">
        </div>

        <button type="submit" name="submit" class="btn btn-primary">Update Profile</button>
    </form>

</div>
</div>
<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html> 
