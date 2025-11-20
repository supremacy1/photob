<?php
session_start();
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Features - PhotoBridge</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="landingpage.css">
     <link rel="icon" type="image/svg" href="public/images/svg.svg">
    <style>
        /* Style for the hero section on internal pages */
        .hero.page-hero { min-height: 40vh; }
    </style>
    <style>
        .main-content {
            padding: 4rem 2rem;
        }
        .main-content h1 {
            text-align: center;
            margin-bottom: 3rem;
            color: #1F3C58;
        }
        .info-boxes {
            background-color: #fff;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <!-- Hero Slideshow Section -->
    <section id="hero-section" class="hero page-hero">
        <div class="hero-content">
            <h1>Our Features</h1>
        </div>
    </section>

    <div class="main-content">
        <h1>Our Features</h1>
        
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
    </div>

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