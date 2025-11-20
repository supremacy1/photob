<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

require_once "db.php";

$fullname = $studio = $address = $phone = $username = $email = $password = "";
$confirm_password = "";
$fullname_err = $username_err = $email_err = $password_err = $confirm_password_err = "";
$studio_err = $address_err = $phone_err = ""; // Added for completeness, though not used for blocking
$registration_success = false;


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validate fullname
    if (empty(trim($_POST["fullname"]))) {
        $fullname_err = "Please enter your full name.";
    } else {
        $fullname = trim($_POST["fullname"]);
    }

    // Process optional fields - no validation needed unless you have specific rules for them
    $studio = trim($_POST["studio"]);
    $address = trim($_POST["address"]);
    $phone = trim($_POST["phone"]);

    // Validate username
    if (empty(trim($_POST["username"]))) {
        $username_err = "Please enter a username.";
    } else {
        // The uniqueness check for username has been removed as requested.
        $username = trim($_POST["username"]);
    }

    // Validate email
    if(empty(trim($_POST["email"]))){
        $email_err = "Please enter an email.";
    } elseif (!filter_var(trim($_POST["email"]), FILTER_VALIDATE_EMAIL)) {
        $email_err = "Please enter a valid email address.";
    } else {
        try {
            $sql = "SELECT id FROM users WHERE email = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([trim($_POST["email"])]);
            if ($stmt->rowCount() > 0) {
                $email_err = "This email is already taken.";
            } else {
                $email = trim($_POST["email"]);
            }
        } catch (PDOException $e) {
            $email_err = "Oops! Something went wrong. Please try again later.";
        }
    }

    // Validate password
    if (empty(trim($_POST["password"]))) {
        $password_err = "Please enter a password.";
    } elseif (strlen(trim($_POST["password"])) < 6) {
        $password_err = "Password must have at least 6 characters.";
    } else {
        $password = trim($_POST["password"]);
    }

    // Validate confirm password
    if (empty(trim($_POST["confirm_password"]))) {
        $confirm_password_err = "Please confirm password.";
    } else {
        $confirm_password = trim($_POST["confirm_password"]);
        if (empty($password_err) && ($password != $confirm_password)) {
            $confirm_password_err = "Passwords did not match.";
        }
    }

    // Check input errors before inserting in database
    if (empty($fullname_err) && empty($username_err) && empty($email_err) && empty($password_err) && empty($confirm_password_err)) {
        $mail = new PHPMailer(true);
        try {
            $verification_token = bin2hex(random_bytes(50));
            $param_password = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (fullname, studio, address, phone, username, email, password, verification_token) VALUES (:fullname, :studio, :address, :phone, :username, :email, :password, :token)";
            $stmt = $pdo->prepare($sql);
            
            $stmt->bindParam(':fullname', $fullname, PDO::PARAM_STR);
            $stmt->bindParam(':studio', $studio, PDO::PARAM_STR);
            $stmt->bindParam(':address', $address, PDO::PARAM_STR);
            $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
            $stmt->bindParam(':username', $username, PDO::PARAM_STR);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':password', $param_password, PDO::PARAM_STR);
            $stmt->bindParam(':token', $verification_token, PDO::PARAM_STR);
            
            $stmt->execute();

            // --- Send Verification Email ---
            // IMPORTANT: Configure these SMTP settings for your email provider
            // Enable verbose debug output for troubleshooting
            // $mail->SMTPDebug = \PHPMailer\PHPMailer\SMTP::DEBUG_SERVER;

            $mail->isSMTP();
            $mail->Host = 'photobridge.com.ng'; // Example for Gmail
            $mail->SMTPAuth = true;
            $mail->Username = 'info@photobridge.com.ng'; // Your SMTP username
            $mail->Password = 'andybestdigita@1'; // Your SMTP app password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            //Recipients
            $mail->setFrom('info@photobridge.com.ng', 'PhotoBridge');
            $mail->addAddress($email, $fullname);

            //Content
            $mail->isHTML(true);
            $mail->Subject = 'Verify Your Email Address';
            $verification_link = "http://" . $_SERVER['HTTP_HOST'] . "/photobridge/verify.php?token=" . $verification_token;
            $mail->Body    = "<h2>Welcome to PhotoBridge!</h2><p>Please click the link below to verify your email address and complete your registration:</p><p><a href='{$verification_link}'>Verify My Email</a></p>";
            $mail->AltBody = "Please copy and paste this link into your browser to verify your email: {$verification_link}";

            $mail->send();

            $registration_success = true;

        } catch (Exception $e) {
            // Provide specific feedback for email failure
            $email_err = "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
            // You can also log the full error for your own review: error_log($e->getMessage());
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign Up - PhotoBridge</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="form.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="landingpage.css">
     <link rel="icon" type="image/svg" href="public/images/svg.svg">
    <style>
        .wrapper {
            display: flex;
            width: 90%; /* Use percentage for better scaling */
            max-width: 900px; /* Reduced max-width for a more centered look */
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
            background: #fff;
            height: 100vh;
            
          
            
        }
        .form-image-container {
            flex: 1;
            display: flex;
        }
        .form-image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .form-content {
            flex: 1;
            padding: 10px 40px; /* Reduced vertical padding to make content fit */
          
           
        }
        .form-content .form-group {
            margin-bottom: 4px; /* Reduced space between form fields */
            position: relative;
            font-size: 14px;
        }
        .form-content .form-group label {
            color: #1F3C58;
            font-size: 14px;
            font-weight: 600;
        }
        .form-content h2 {
            margin-top: 0px; /* Reduce space above the main title */
            margin-bottom: 5px; /* Reduce space between title and paragraph */
        }
        .form-content > p { /* Target the introductory paragraph */
            margin-top: 0;
            margin-bottom: 10px; /* Reduce space before the form starts */
        }

        .main-content {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem 1rem; /* Add some spacing */
            min-height: calc(100vh - 150px); /* Adjust based on header/footer height */
        }

        body {
            display: block; /* Override flex centering from form.css */
            height: auto;
            /* The body style override is no longer needed */
        }
        .btn {
            background-color: #1F3C58;
            color: white;
            width: 100%;
            padding: 12px;
            font-size: 16px;
        }
        .form-content input[type="submit"] {
            background-color: #1F3C58;
            color: white;
            width: 100%;
            padding: 12px;
            font-size: 16px;
        }
        a {
           
            color: #1F3C58;
            text-decoration: none;
        }
        .a:hover {
            text-decoration: underline;
        }
        .modal__content h2, .modal__content p {
            color: #1F3C58;
            text-align: center;
        }
        .modal__content .btn {
            background-color: #1F3C58;
            color: white;
            width: 100%;
            padding: 12px;
            font-size: 16px;
        }



        /* Responsive design for smaller screens */
        @media (max-width: 768px) {
            .form-image-container {
                display: none; /* Hide the image on smaller screens */
            }
            .form-content {
                padding: 20px; /* Adjust padding for smaller screens */
            }
            .wrapper {
                flex-direction: column;
                max-width: 400px; /* Adjust for single column view */
            }
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="main-content">
        <div class="wrapper">
            <div class="form-image-container">
                <!-- TODO: Replace with your desired image -->
                <img src="public/images/c2.jpg" alt="A beautiful photograph representing the service.">
            </div>
            <div class="form-content">
                <h2>Sign Up</h2>
                <p>Please fill this form to create an account.</p>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="fullname" value="<?php echo $fullname; ?>">
                        <span class="error"><?php echo $fullname_err; ?></span>
                    </div>
                    <div class="form-group">
                        <label>Studio Name (Optional)</label>
                        <input type="text" name="studio" value="<?php echo $studio; ?>">
                    </div>
                    <div class="form-group">
                        <label>Address (Optional)</label>
                        <input type="text" name="address" value="<?php echo $address; ?>">
                    </div>
                    <div class="form-group">
                        <label>Phone (Optional)</label>
                        <input type="text" name="phone" value="<?php echo $phone; ?>">
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" value="<?php echo $username; ?>">
                        <span class="error"><?php echo $username_err; ?></span>
                    </div>    
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?php echo $email; ?>">
                        <span class="error"><?php echo $email_err; ?></span>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password">
                        <span class="error"><?php echo $password_err; ?></span>
                    </div>
                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" name="confirm_password">
                        <span class="error"><?php echo $confirm_password_err; ?></span>
                    </div>
                    <div class="form-group">
                        <input type="submit" class="btn" value="Submit">
                    </div>
                    <p style="color: #1F3C58;">Already have an account? <a href="login.php">Login here</a>.</p>
                    <p><a href="forgot-password.php">Forgot Password?</a></p>
                </form>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <!-- Success Modal -->
    <div id="successModal" class="modal">
        <div class="modal-content">
            <h2>Registration Successful!</h2>
            <p>A verification link has been sent to your email address. Please check your inbox to complete the process.</p>
            <button id="modalOkButton" class="btn">OK</button>
        </div>
    </div>

    <script>
        // Check if registration was successful and show the modal, then redirect to landing page
        const registrationSuccess = <?php echo json_encode($registration_success); ?>;
        if (registrationSuccess) {
            const modal = document.getElementById('successModal');
            modal.style.display = 'flex';

            const okButton = document.getElementById('modalOkButton');
            okButton.addEventListener('click', () => {
                window.location.href = 'login.php';
            });
        }
    </script>
    
</body>
</html>