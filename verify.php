<?php
require_once "db.php";
$message = "";

if (isset($_GET['token']) && !empty($_GET['token'])) {
    $token = $_GET['token'];

    try {
        $sql = "SELECT id FROM users WHERE verification_token = ? AND is_verified = 0";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$token]);

        if ($stmt->rowCount() == 1) {
            // Token is valid, update user
            $updateSql = "UPDATE users SET is_verified = 1, verification_token = NULL WHERE verification_token = ?";
            $updateStmt = $pdo->prepare($updateSql);
            $updateStmt->execute([$token]);

            // Redirect to login page with a success message
            header("location: login.php?verified=1");
            exit;
        } else {
            $message = "This verification link is invalid or has already been used.";
        }
    } catch (PDOException $e) {
        $message = "An error occurred. Please try again.";
    }
} else {
    $message = "Invalid verification link.";
}

// If we reach here, something went wrong. Display a simple error page.
echo "<!DOCTYPE html><html><head><title>Verification Error</title><link rel='stylesheet' href='public/css/form.css'></head><body><div class='wrapper'><h2>Error</h2><p>" . htmlspecialchars($message) . "</p><a href='landingpage.php'>Go to Homepage</a></div></body></html>";
?>