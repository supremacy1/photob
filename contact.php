<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$contact_message = '';
$contact_error = '';
$baseURL = "http://" . $_SERVER['HTTP_HOST'] . "/photobridge";

// Image data for the hero slideshow
$images = [
    ['src' => '/public/images/p1.jpeg', 'alt' => 'Drone'],
    ['src' => '/public/images/p2.jpg', 'alt' => 'Elephant'],
    ['src' => '/public/images/c3.jpg', 'alt' => 'Cat'],
    ['src' => '/public/images/c2.jpg', 'alt' => 'Dog'],
    ['src' => '/public/images/pp.jpg', 'alt' => 'Portrait'],
    ['src' => '/public/images/p4.jpg', 'alt' => 'Dance']
];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['contact_submit'])) {
    $name = strip_tags(trim($_POST["name"] ?? ''));
    $email = filter_var(trim($_POST["email"] ?? ''), FILTER_SANITIZE_EMAIL);
    $subject = strip_tags(trim($_POST["subject"] ?? ''));
    $message_body = strip_tags(trim($_POST["message"] ?? ''));

    if (empty($name) || empty($subject) || empty($message_body) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $contact_error = "Please fill out all fields correctly.";
    } else {
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'photobridge.com.ng';
            $mail->SMTPAuth = true;
            $mail->Username = 'info@photobridge.com.ng';
            $mail->Password = 'andybestdigita@1';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('info@photobridge.com.ng', 'Contact Form');
            $mail->addAddress('info@photobridge.com.ng', 'PhotoBridge Admin');
            $mail->addReplyTo($email, $name);

            $mail->isHTML(true);
            $mail->Subject = "New Contact Form Submission: " . $subject;
            $mail->Body    = "<h2>New Message from PhotoBridge Contact Form</h2>" .
                           "<p><b>Name:</b> " . htmlspecialchars($name) . "</p>" .
                           "<p><b>Email:</b> " . htmlspecialchars($email) . "</p>" .
                           "<p><b>Message:</b><br>" . nl2br(htmlspecialchars($message_body)) . "</p>";
            $mail->AltBody = "Name: {$name}\nEmail: {$email}\n\nMessage:\n{$message_body}";

            $mail->send();
            $contact_message = 'Thank you for your message! We will get back to you shortly.';
        } catch (Exception $e) {
            $contact_error = "Message could not be sent. Please try again later.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - PhotoBridge</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="landingpage.css">
    <style>
        /* Style for the hero section on internal pages */
        .hero.page-hero { min-height: 40vh; }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <!-- Hero Slideshow Section -->
    <section id="hero-section" class="hero page-hero">
        <div class="hero-content">
            <h1>Contact Us</h1>
        </div>
    </section>

    <section id="contact" class="contact-section">
        <div class="contact-container">
            <h2>Contact Us</h2>
            <p>Have a question or want to work with us? Drop us a line!</p>

            <?php if ($contact_message): ?><div class="contact-success"><?php echo $contact_message; ?></div><?php endif; ?>
            <?php if ($contact_error): ?><div class="contact-error"><?php echo $contact_error; ?></div><?php endif; ?>

            <form action="contact.php" method="post" class="contact-form">
                <div class="form-group"><input type="text" name="name" placeholder="Your Name" required></div>
                <div class="form-group"><input type="email" name="email" placeholder="Your Email" required></div>
                <div class="form-group"><input type="text" name="subject" placeholder="Subject" required></div>
                <div class="form-group"><textarea name="message" placeholder="Your Message" rows="5" required></textarea></div>
                <button type="submit" name="contact_submit" class="joinButton">Send Message</button>
            </form>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <script>
        // Pass image data to JavaScript for the slideshow
        const images = <?php echo json_encode($images); ?>;
        const baseURL = "<?php echo $baseURL; ?>";

        document.addEventListener('DOMContentLoaded', function() {
            const heroSection = document.getElementById('hero-section');
            if (heroSection && images.length > 0) {
                let currentImageIndex = 0;
                heroSection.style.backgroundImage = `url('${baseURL}${images[currentImageIndex].src}')`;
                setInterval(() => {
                    currentImageIndex = (currentImageIndex + 1) % images.length;
                    heroSection.style.backgroundImage = `url('${baseURL}${images[currentImageIndex].src}')`;
                }, 5000); // Change image every 5 seconds
            }
        });
    </script>
</body>
</html>