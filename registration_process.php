<?php 
session_start();
require_once("require/database_connection.php");
// echo "<pre>";
// print_r($_FILES);
// echo "</pre>";
// temporary stop fur

// Include PHPMailer files
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Include FPDF library for generating PDF
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';
require_once("fpdf/fpdf.php");

// Database connection
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

// Get form data
$first_name    = $_POST['first_name'];
$last_name     = $_POST['last_name'];
$gender        = $_POST['gender'];
$date_of_birth = $_POST['date_of_birth'];
$email         = $_POST['email'];
$password_raw  = $_POST['password'];  // The raw password entered by the user
$address       = $_POST['address'];
//  $image_path = '';
// Check if the email already exists in the database
$email_check_query = "SELECT user_id FROM user WHERE email = ?";
$stmt_check = $connection->prepare($email_check_query);
$stmt_check->bind_param("s", $email);
$stmt_check->execute();
$stmt_check->store_result();

// If the email already exists, display an error
if ($stmt_check->num_rows > 0) {
    echo "Error: This email is already registered.";
    exit(); // Stop further execution
}

$stmt_check->close();

// Upload image
$user_image = '';
if (isset($_FILES['user_image']) && $_FILES['user_image']['error'] == 0) {
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir); // Create uploads folder if not exists
    }

    $image_name = basename($_FILES["user_image"]["name"]);
    $target_file = $target_dir . uniqid() . "_" . $image_name;

    if (move_uploaded_file($_FILES["user_image"]["tmp_name"], $target_file)) {
        $user_image = $target_file;
    }
}


// Default values
$role_id = 2;
$is_active = "InActive";  // Account is inactive initially
$is_approved = "Pending"; // Account approval is pending

// Insert into DB (store raw password)
$sql = "INSERT INTO user (role_id, first_name, last_name, gender, date_of_birth, email, password, address, user_image, is_active, is_approved) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $connection->prepare($sql);
$stmt->bind_param("issssssssss", $role_id, $first_name, $last_name, $gender, $date_of_birth, $email, $password_raw, $address, $user_image, $is_active, $is_approved);

if ($stmt->execute()) {
    // Generate PDF
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont("Arial", "B", 16);
    $pdf->Cell(0, 10, "User Registration Details", 0, 1, "C");

    // Add user information to PDF
    $pdf->SetFont("Arial", "", 12);
    $pdf->Cell(0, 10, "First Name: " . $first_name, 0, 1);
    $pdf->Cell(0, 10, "Last Name: " . $last_name, 0, 1);
    $pdf->Cell(0, 10, "Gender: " . $gender, 0, 1);
    $pdf->Cell(0, 10, "Date of Birth: " . $date_of_birth, 0, 1);
    $pdf->Cell(0, 10, "Email: " . $email, 0, 1);
    $pdf->Cell(0, 10, "Address: " . $address, 0, 1);
    
    // Output PDF to a file
    $pdf_file = "uploads/" . uniqid() . "_user_registration.pdf";
    $pdf->Output("F", $pdf_file); // Save PDF to a file

    // Send email using PHPMailer
    $mail = new PHPMailer(true);
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->Port = 587;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->SMTPAuth = true;

        $mail->Username = '21bsit10_nf@student.sbbusba.edu.pk';  
         $mail->Password = 'hcjgqkagdsphfxlx';
        // user
        $mail->setFrom('21bsit10_nf@student.sbbusba.edu.pk', 'Admin');
        $mail->addAddress($email, $first_name . ' ' . $last_name); // user email address
	    //   $mail->addCc("ak@gmail.com","AK");
	    //  $mail->addCc("sk@gmail.com","SK");

	    // $mail->addBcc("nonobhai123@gmail.com","Arslan");
        // Content
        $mail->Subject = 'Registration Confirmation Mail';
        $mail->isHTML(true);
        $mail->Body    = "<h2>Welcome, " . htmlspecialchars($first_name) . "!</h2>
                          <p>Thank you for registering at our platform.</p>
                          <p>Your account is under review and you will be notified once it's approved.</p>
                          <p>Best Regards,<br>The Admin Team</p>";

        // Attach the PDF file
        $mail->addAttachment($pdf_file);

        // Send email
        if ($mail->send()) {
            echo 'Registration successful! A confirmation email has been sent with the PDF attachment.';
        } else {
            echo 'Error in sending confirmation email: ' . $mail->ErrorInfo;
        }
    } catch (Exception $e) {
        echo "Error: Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }

    // Add session message about pending account
    $_SESSION['message'] = 'Your account is pending approval. Please wait for the admin to approve and activate it.';
    header("Location: login.php?success=1");
 // Redirect to login page
    exit();
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$connection->close();
?>
