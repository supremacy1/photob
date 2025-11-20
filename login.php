<?php
session_start();

// If user is already logged in, redirect to dashboard
// if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
//     header("location: dashboard.php");
//     exit;
// }

require_once "db.php";

$email = $password = "";
$email_err = $password_err = $login_err = $verification_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validate email
    if (empty(trim($_POST["email"]))) {
        $email_err = "Please enter your email address.";
    } elseif (!filter_var(trim($_POST["email"]), FILTER_VALIDATE_EMAIL)) {
        $email_err = "Please enter a valid email address.";
    } else {
        $email = trim($_POST["email"]);
    }

    // Validate password
    if (empty(trim($_POST["password"]))) {
        $password_err = "Please enter your password.";
    } else {
        $password = trim($_POST["password"]);
    }

    // Validate credentials
    if (empty($email_err) && empty($password_err)) {
        try {
            $sql = "SELECT id, username, password, is_verified FROM users WHERE email = :email";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            
            if ($stmt->execute()) {
                if ($stmt->rowCount() == 1) {
                    $user = $stmt->fetch();
                    if (password_verify($password, $user['password'])) { // Password is correct
                        if ($user['is_verified'] == 1) { // Check if verified
                            // Store data in session variables
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $user['id'];
                            $_SESSION["username"] = $user['username'];                            
                            
                            // Redirect user to dashboard page
                            header("location: dashboard.php");
                            exit;
                        } else {
                            $login_err = "Please verify your email address before logging in.";
                        }
                    } else {
                        $password_err = "The password you entered was not valid.";
                    }
                } else {
                    $email_err = "No account found with that email address.";
                }
            }
        } catch (PDOException $e) {
            $login_err = "Oops! Something went wrong. Please try again later.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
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
        <h2>Login</h2>
        <p>Please fill in your credentials to login.</p>
        <?php if(!empty($verification_msg)){ echo '<div class="message" style="text-align:center; padding-bottom: 15px; color: green;">' . $verification_msg . '</div>'; } ?>
        <?php if(!empty($login_err)){ echo '<div class="error" style="text-align:center; padding-bottom: 15px;">' . $login_err . '</div>'; } ?>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" value="<?php echo $email; ?>">
                <span class="error"><?php echo $email_err; ?></span>
            </div>    
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password">
                <span class="error"><?php echo $password_err; ?></span>
            </div>
            <div class="form-group">
                <input type="submit" class="btn" value="Login">
            </div>
            <p style="color:#1F3C58">Don't have an account? <a href="register.php">Sign up now</a>.</p>
            <p><a href="forgot-password.php">Forgot Password?</a></p>
        </form>
        </div>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>