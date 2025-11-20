<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$contact_message = '';
$contact_error = '';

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

// Image data, similar to the 'images' array in your React component
$images = [
    ['src' => '/public/images/p1.jpeg', 'alt' => 'Drone'],
    ['src' => '/public/images/p2.jpg', 'alt' => 'Elephant'],
    ['src' => '/public/images/c3.jpg', 'alt' => 'Cat'],
    ['src' => '/public/images/c2.jpg', 'alt' => 'Dog'],
    ['src' => '/public/images/pp.jpg', 'alt' => 'Portrait'],
    ['src' => '/public/images/p4.jpg', 'alt' => 'Dance']
];

// We can get the base URL to make paths more reliable
$baseURL = "http://" . $_SERVER['HTTP_HOST'] . "/photobridge";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PhotoBridge - Find & Book Professional Photographers</title>
    <meta name="description" content="The premier digital marketplace to discover, book, and connect with talented photographers for weddings, events, and photoshoots." />
    <link rel="icon" type="image/svg" href="public/images/svg.svg">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $baseURL; ?>/index.php">
    <meta property="og:title" content="PhotoBridge - Find & Book Professional Photographers">
    <meta property="og:description" content="The premier digital marketplace to discover, book, and connect with talented photographers.">
    <meta property="og:image" content="<?php echo $baseURL; ?>/public/images/p2.jpg">

    <!-- Font Awesome for social media icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="landingpage.css">

</head>
<style>
/* Info Boxes Section */
.info-boxes {
    display: flex;
    justify-content: space-around;
    padding: 4rem 2rem;
    background-color: #f9f9f9;
    text-align: center;
    flex-wrap: wrap;
    gap: 2rem;
}

.info-box {
    flex-basis: 300px;
    padding: 2rem;
}

.info-box i {
    color: #333;
    margin-bottom: 1rem;
}

.info-box h3 {
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
}

.info-box p {
    font-size: 1rem;
    color: #666;
}
.info-box:hover {
  transform: translateY(-10px) scale(1.05);
  box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.info-box i {
  color: #111;
  margin-bottom: 15px;
  transition: 0.3s ease;
}

/* Icon animation on hover */
.info-box:hover i {
  transform: scale(1.15);
}

.info-box h3 {
  margin: 12px 0 10px;
  font-size: 20px;
  color: #1F3C58;
}

.info-box p {
  color: #666;
  font-size: 15px;
  line-height: 1.5;
}
.joinButton {
    background-color: #1F3C58;
    color: #fff;
    border: none;
    </style>
<body>

    <?php
    // Create components directory if it doesn't exist
    if (!is_dir('components')) {
        mkdir('components', 0755, true);
    }
    include 'header.php';
    ?>

    <!-- Hero Section -->
    <section id="hero-section" class="hero">
        <h1 style="color: #f7f8faff">Photo<span style="color: #077cebff;">Bridge</span> A place to <br>find professional photographers</h1>
        <p style="background-color: rgba(10,20,10,0.15);">Your go-to platform for finding photographers.</p>
        <div class="features">
            <div>
                <a href="allUsersDashboard.php">
                    <button class="joinButton">Book a photographer</button>
                </a>
            </div>
            <div>
                <a href="register.php">
                    <button class="joinButton">I am a photographer</button>
                </a>
            </div>
            <div>
                <a href="login.php">
                    <button class="joinButton">Login</button>
                </a>
            </div>
        </div>
    </section>

    
    <!-- Image Gallery -->
    <section class="gallery">
        <?php foreach ($images as $img): ?>
            <div class="card" data-img-src="<?php echo $baseURL . $img['src']; ?>">
                <img src="<?php echo $baseURL . $img['src']; ?>" alt="<?php echo htmlspecialchars($img['alt']); ?>" width="400" height="300" class="image" />
            </div>
        <?php endforeach; ?>
    </section>

    <!-- Lightbox Preview -->
    <div id="lightbox" class="lightbox" style="display: none;">
        <div class="lightboxContent">
            <img id="lightbox-image" src="" alt="Preview" width="800" height="600" />
            <button id="close-button" class="closeButton">&times;</button>
        </div>
    </div>
<!-- Info Boxes Section -->
    <section class="info-boxes">
        <div class="info-box">
            <i class="fas fa-search-dollar fa-3x"></i>
            <h3>Find Photographers</h3>
            <p>Easily search, compare, and book professional photographers that fit your style and budget for any event.</p>
        </div>
        <div class="info-box">
            <i class="fas fa-camera-retro fa-3x"></i>
            <h3>Showcase Your Portfolio</h3>
            <p>A dedicated space for photographers to display their best work, attract new clients, and grow their business.</p>
        </div>
        <div class="info-box">
            <i class="fas fa-handshake fa-3x"></i>
            <h3>Connect Seamlessly</h3>
            <p>Our platform makes it simple to connect, communicate, and collaborate on creative projects securely.</p>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section id="contact" class="contact-section">
        <div class="contact-container">
            <h2>Contact Us</h2>
            <p>Have a question or want to work with us? Drop us a line!</p>

            <?php if ($contact_message): ?>
                <div class="contact-success"><?php echo $contact_message; ?></div>
            <?php endif; ?>
            <?php if ($contact_error): ?>
                <div class="contact-error"><?php echo $contact_error; ?></div>
            <?php endif; ?>

            <form action="index.php#contact" method="post" class="contact-form">
                <div class="form-group">
                    <input type="text" name="name" placeholder="Your Name" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" placeholder="Your Email" required>
                </div>
                <div class="form-group">
                    <input type="text" name="subject" placeholder="Subject" required>
                </div>
                <div class="form-group">
                    <textarea name="message" placeholder="Your Message" rows="5" required></textarea>
                </div>
                <button type="submit" name="contact_submit" class="joinButton">Send Message</button>
            </form>
        </div>
    </section>

    <?php 
        // Assuming footer.php is in a 'components' directory
        if (file_exists('footer.php')) {
            include 'footer.php'; 
        }
    ?>

    <script>
        // Pass landing page specific data to JavaScript
        const images = <?php echo json_encode($images); ?>;
        const baseURL = "<?php echo $baseURL; ?>";
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const heroSection = document.getElementById('hero-section');
            if (heroSection && images.length > 0) {
                let currentImageIndex = 0;

                // Set initial background
                heroSection.style.backgroundImage = `url('${baseURL}${images[currentImageIndex].src}')`;

                // Change image every 5 seconds
                setInterval(() => {
                    currentImageIndex = (currentImageIndex + 1) % images.length;
                    heroSection.style.backgroundImage = `url('${baseURL}${images[currentImageIndex].src}')`;
                }, 5000); // 5000 milliseconds = 5 seconds
            }
        });
    </script>
    <!-- This script contains the lightbox logic for the landing page gallery -->
    <script src="<?php echo $baseURL; ?>/public/js/landingpage.js"></script>
</body>
</html>