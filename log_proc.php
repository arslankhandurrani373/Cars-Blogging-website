<?php
session_start();
require_once("require/database_connection.php");

if (isset($_POST['email']) && isset($_POST['password'])) {
    $email = mysqli_real_escape_string($connection, $_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT * FROM user WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($connection, $query);

    if (!$result) {
        die("Query failed: " . mysqli_error($connection));
    }

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        if ($password === $user['password']) {

            if (strtolower(trim($user['is_approved'])) === 'pending') {
                $_SESSION['error_message'] = "Your account is still pending approval.";
                header("Location: login.php");
                exit();

            } elseif (strtolower(trim($user['is_approved'])) === 'approved') {

                if (strtolower(trim($user['is_active'])) === 'active') {
                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['role_id'] = $user['role_id'];
                    $_SESSION['first_name'] = $user['first_name'];
                    $_SESSION['user_image'] = !empty($user['user_image']) ? $user['user_image'] : 'IMG_dp.jpg';

                    if ($user['role_id'] == 1) {
                        header("Location: admin_dashboard.php");
                        exit();
                    } elseif ($user['role_id'] == 2) {
                        header("Location: user_dashboard.php");
                        exit();
                    } else {
                        $_SESSION['error_message'] = "Unknown user role.";
                        header("Location: login.php");
                        exit();
                    }
                } else {
                    $_SESSION['error_message'] = "Your account is not active. Please contact admin.";
                    header("Location: login.php");
                    exit();
                }

            } else {
                $_SESSION['error_message'] = "Your account has been rejected. Please contact support.";
                header("Location: login.php");
                exit();
            }

        } else {
            $_SESSION['error_message'] = "Incorrect password.";
            header("Location: login.php");
            exit();
        }

    } else {
        $_SESSION['error_message'] = "No account found with this email.";
        header("Location: login.php");
        exit();
    }
} else {
    $_SESSION['error_message'] = "Email and password are required.";
    header("Location: login.php");
    exit();
}
