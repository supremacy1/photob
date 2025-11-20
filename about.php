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
    <title>About Us - PhotoBridge</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="landingpage.css">
    <style>
        /* Style for the hero section on internal pages */
        .hero.page-hero { min-height: 40vh; }
    </style>
    <style>
        .main-content {
            padding: 4rem 2rem;
            max-width: 900px;
            margin: 0 auto;
            line-height: 1.8;
        }
        .main-content h1 {
            text-align: center;
            margin-bottom: 2rem;
            color: #1F3C58;
        }
        .main-content p {
            margin-bottom: 1.5rem;
            color: #333;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <!-- Hero Slideshow Section -->
    <section id="hero-section" class="hero page-hero">
        <div class="hero-content">
            <h1>About Us</h1>
        </div>
    </section>

    <div class="main-content">
        <h1>About PhotoBridge</h1>
        <p>
            Welcome to PhotoBridge, the premier digital marketplace designed to connect clients with talented photographers. Our mission is to bridge the gap between creative professionals and those in need of their skills, making it easier than ever to find the perfect match for any occasion.
        </p>
        <p>
            For clients, PhotoBridge offers a curated and searchable directory of certified photographers. Whether you're planning a wedding, a corporate event, or a personal photoshoot, you can browse portfolios, compare styles, and book with confidence.
        </p>
        <p>
            For photographers, we provide a powerful platform to showcase your work, manage your profile, and connect with a steady stream of potential clients. Our goal is to empower you to grow your business and focus on what you do best: creating stunning images.
        </p>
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