<?php
require_once "db.php";

$token = $_GET['token'] ?? '';
$password_err = $confirm_password_err = "";
$message = "";
$show_form = false;

// On GET request, validate the token
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    if (!empty($token)) {
        try {
            $sql = "SELECT id FROM users WHERE reset_token = ? AND reset_token_expires_at > NOW()";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$token]);
            if ($stmt->rowCount() == 1) {
                $show_form = true;
            } else {
                $message = "This password reset link is invalid or has expired.";
            }
        } catch (PDOException $e) {
            $message = "An error occurred. Please try again.";
        }
    } else {
        $message = "No reset token provided.";
    }
}

// On POST request, update the password
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $token = $_POST['token'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty(trim($password))) {
        $password_err = "Please enter a password.";
    } elseif (strlen(trim($password)) < 6) {
        $password_err = "Password must have at least 6 characters.";
    }

    if (empty(trim($confirm_password))) {
        $confirm_password_err = "Please confirm password.";
    } elseif (empty($password_err) && ($password != $confirm_password)) {
        $confirm_password_err = "Passwords did not match.";
    }

    if (empty($password_err) && empty($confirm_password_err)) {
        try {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET password = ?, reset_token = NULL, reset_token_expires_at = NULL WHERE reset_token = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$hashed_password, $token]);

            header("location: login.php?password_reset=1");
            exit;
        } catch (PDOException $e) {
            $message = "An error occurred. Please try again.";
        }
    }
    // If there were errors, we need to show the form again
    $show_form = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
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
            min-height: calc(100vh - 200px); /* Push footer down */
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
            <h2>Reset Password</h2>
            <?php if ($show_form): ?>
                <p>Please enter your new password.</p>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>"/>
                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" name="password">
                        <span class="error"><?php echo $password_err; ?></span>
                    </div>
                    <div class="form-group">
                        <label>Confirm New Password</label>
                        <input type="password" name="confirm_password">
                        <span class="error"><?php echo $confirm_password_err; ?></span>
                    </div>
                    <div class="form-group">
                        <input type="submit" class="btn" value="Reset Password">
                    </div>
                </form>
            <?php else: ?>
                <p class="error"><?php echo htmlspecialchars($message); ?></p>
                <a href="forgot-password.php">Try again</a>
            <?php endif; ?>
        </div>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>