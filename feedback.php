<?php require_once("functions.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Feedback System</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css"/>
  <style>
    body {
      background: url('icon/bgp.png') no-repeat center center fixed;
      background-size: cover;
    }

    .blur-container {
      backdrop-filter: blur(10px);
      color: white;
      backdrop-filter: blur(10px);
      background-color: rgba(0, 0, 0, 0.1);
      border-radius: 10px;
      border: 1px solid white;
      padding: 2rem;
      box-shadow: 0 0 20px rgba(0,0,0,0.2);
    }
  </style>
</head>
<body>
    <?php akautocars::css(); ?>
    <?php akautocars::navbar(); ?>

  <div class="container py-5">
    <div class="blur-container">
      <h2 class="mb-4">Send Feedback to Admin</h2>

      <!-- Feedback Form -->
      <form id="feedbackForm" action="feedback_process.php" method="POST">
        <div class="mb-3">
          <label for="username" class="form-label">Your Name</label>
          <input type="text" name="user_name" class="form-control" id="username" placeholder="Enter your name" required />
        </div>
        <div class="mb-3">
          <label for="email" class="form-label">Your Email</label>
          <input type="email" name="user_email"  class="form-control" id="email" placeholder="Enter your Email" required />
        </div>
        <div class="mb-3">
          <label for="feedback" class="form-label">Your Feedback</label>
          <textarea class="form-control" name="feedback" id="feedback" rows="4" placeholder="Write your feedback..." required></textarea>
        </div>
        <button type="submit" name="submit" class="btn btn-primary">Submit Feedback</button>
      </form>
      </div></div>



<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
<?php akautocars::footer() ?>

</body>
</html>

