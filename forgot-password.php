<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
require_once "db.php";

$email = "";
$email_err = "";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty(trim($_POST["email"]))) {
        $email_err = "Please enter your email address.";
    } else {
        $email = trim($_POST["email"]);
    }

    if (empty($email_err)) {
        try {
            $sql = "SELECT id FROM users WHERE email = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$email]);

            if ($stmt->rowCount() == 1) { // Email exists
                try {
                    $reset_token = bin2hex(random_bytes(50));
                    $expires_at = date("Y-m-d H:i:s", strtotime('+1 hour'));

                    $updateSql = "UPDATE users SET reset_token = ?, reset_token_expires_at = ? WHERE email = ?";
                    $updateStmt = $pdo->prepare($updateSql);
                    $updateStmt->execute([$reset_token, $expires_at, $email]);

                    // Send the email
                    $mail = new PHPMailer(true);
                    // SMTP Configuration (same as your register.php)
                    $mail->isSMTP();
                    $mail->Host = 'photobridge.com.ng';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'info@photobridge.com.ng';
                    $mail->Password = 'andybestdigita@1';
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;

                    $mail->setFrom('info@photobridge.com.ng', 'PhotoBridge');
                    $mail->addAddress($email);

                    // Embed the logo
                    $logoPath = 'public/images/va.PNG'; // Corrected path to your logo
                    if (file_exists($logoPath)) {
                        $mail->addEmbeddedImage($logoPath, 'logo_cid');
                    }

                    $mail->isHTML(true);
                    $mail->Subject = 'Password Reset Request';
                    $reset_link = "http://" . $_SERVER['HTTP_HOST'] . "/photobridge/reset-password.php?token=" . $reset_token;
                    $mail->Body = "<div style='font-family: Arial, sans-serif; line-height: 1.6;'><img src='cid:logo_cid' alt='PhotoBridge Logo' style='max-width: 150px; margin-bottom: 20px;'><br><h2>Password Reset Request</h2><p>You requested a password reset. Click the link below to set a new password. This link is valid for 1 hour.</p><p><a href='{$reset_link}' style='background-color: #0070f3; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;'>Reset Password</a></p></div>";
                    
                    $mail->send();
                    $message = "A password reset link has been sent to your email.";
                } catch (Exception $e) {
                    // Don't reveal specific errors in production
                    $message = "An error occurred while sending the email. Please try again later.";
                }
            } else {
                // Email does not exist
                $email_err = "No account found with that email address.";
            }
        } catch (PDOException $e) {
            // Don't reveal specific errors in production
            $message = "An error occurred. Please try again later.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="landingpage.css">
    <link rel="stylesheet" href="form.css">
     <link rel="icon" type="image/svg" href="public/images/svg.svg">
    <style>
        body {
            /* Override form.css to allow header to be at the top */
            display: block;
            height: auto;

        }
        body::before {
            display: none; /* Remove the dark overlay */
        }
        .main-content {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem 1rem;
            min-height: calc(100vh - 150px); /* Adjust based on header/footer height */
        }
            a {
            
                color: #1F3C58;
                text-decoration: none;
            }
            .a:hover {
                text-decoration: underline;
            }
            .btn {
                background-color: #1F3C58;
                color: white;
                width: 100%;
                padding: 12px;
                font-size: 16px;
            }
        .wrapper h2, .wrapper p {
            color: #1F3C58;     
            text-align: center;
        }
        label {
            color: #1F3C58;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="main-content">
        <div class="wrapper">
            <h2>Forgot Password</h2>
            <p>Please enter your email address to receive a password reset link.</p>
            <?php if(!empty($message)){ echo '<div class="message" style="text-align:center; padding-bottom: 15px; color: green;">' . $message . '</div>'; } ?>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?php echo $email; ?>">
                    <span class="error"><?php echo $email_err; ?></span>
                </div>
                <div class="form-group">
                    <input type="submit" class="btn" value="Send Reset Link">
                </div>
                <p><a href="login.php">Back to Login</a></p>
            </form>
        </div>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>