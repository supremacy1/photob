<?php
require_once "db.php";

$userId = null;
$user = null;
$galleryImages = [];
$baseURL = "http://" . $_SERVER['HTTP_HOST'] . "/photobridge";

// --- Get User ID from URL ---
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $userId = (int)$_GET['id'];
}

if ($userId) {
    try {
        // Fetch user details
        $sqlUser = "SELECT fullname, profile_picture, about_me FROM users WHERE id = ?";
        $stmtUser = $pdo->prepare($sqlUser);
        $stmtUser->execute([$userId]);
        $user = $stmtUser->fetch();

        if ($user) {
            // Fetch user's gallery images
            $sqlImages = "SELECT id, image_path FROM images WHERE user_id = ?";
            $stmtImages = $pdo->prepare($sqlImages);
            $stmtImages->execute([$userId]);
            $galleryImages = $stmtImages->fetchAll();
        }
    } catch (PDOException $e) {
        // In a real app, you'd log this error. For now, we can just stop.
        die("Error fetching data: " . $e->getMessage());
    }
}

unset($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $user ? htmlspecialchars($user['fullname']) . ' - Photographer | PhotoBridge' : 'User Not Found'; ?></title>
    <?php if ($user): ?>
    <meta name="description" content="<?php echo htmlspecialchars(substr(strip_tags($user['about_me']), 0, 160)); ?>...">
    <link rel="icon" type="image/svg" href="public/images/svg.svg">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="profile">
    <meta property="og:url" content="<?php echo $baseURL . '/profile.php?id=' . $userId; ?>">
    <meta property="og:title" content="<?php echo htmlspecialchars($user['fullname']) . ' - Photographer | PhotoBridge'; ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars(substr(strip_tags($user['about_me']), 0, 160)); ?>...">
    <meta property="og:image" content="<?php echo $baseURL . '/' . htmlspecialchars($user['profile_picture'] ?? 'public/images/va.PNG'); ?>">
    <?php endif; ?>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="landingpage.css">
    <link rel="stylesheet" href="dashboard.css">
    <style>
        /* 
         * On this public profile page, we want to ensure a consistent
         * experience for all visitors. We will hide the logged-in user
         * links and show the public links.
         * We use `display: list-item` to restore the default display
         * for list items, overriding any inline styles.
        */
        .nav-item-dashboard,
        .nav-item-logout {
            display: none !important;
        }
        .nav-item-login,
        .nav-item-register {
            display: list-item !important;
        }
    </style>
    <style>
        .profile-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .profile-header .profilePicture {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 1rem;
        }
        .imagesContainer .imageWrapper img {
            object-fit: cover;
            width: 100%;
            height: 100%;
            object-position: center;
            border-radius: 5px;
        }
        .imagesContainer {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 10px;
        }
        .imagesContainer .imageWrapper {
            height: 150px;
            position: relative;
            overflow: hidden;
            border-radius: 5px;
        }
        .about-section {
            max-width: 800px;
            margin: 0 auto 2rem auto;
            text-align: center;
            line-height: 1.6;
        }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="container">
        <?php if ($user): ?>
            <div class="profile-header">
                <?php if ($user['profile_picture']): ?>
                    <img src="<?php echo $baseURL . '/' . htmlspecialchars($user['profile_picture']); ?>" alt="Profile" class="profilePicture">
                <?php else: ?>
                    <div class="profilePicture placeholder">No Image</div>
                <?php endif; ?>
                <h1><?php echo htmlspecialchars($user['fullname']); ?>'s Gallery</h1>
            </div>

            <!-- About Me Section -->
            <div class="about-section">
                <?php if (!empty($user['about_me'])): ?>
                    <p><?php echo nl2br(htmlspecialchars($user['about_me'])); ?></p>
                <?php endif; ?>
            </div>

            <div class="imagesContainer">
                <?php if (empty($galleryImages)): ?>
                    <p>This gallery is empty.</p>
                <?php else: ?>
                    <?php foreach ($galleryImages as $index => $image): ?>
                        <div class="imageWrapper">
                            <img src="<?php echo $baseURL . '/' . htmlspecialchars($image['image_path']); ?>" 
                                 alt="User Upload"
                                 onclick="openImagePreview(<?php echo $index; ?>)"
                            >
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="welcome">User not found.</div>
            <p>The profile you are looking for does not exist or the link is incorrect.</p>
        <?php endif; ?>
    </div>

    <!-- Image Preview Lightbox -->
    <div id="preview-overlay" class="previewOverlay">
        <button id="prev-button" class="prevButton">&#10094;</button>
        <img id="preview-image" src="" alt="Preview">
        <button id="next-button" class="nextButton">&#10095;</button>
        <button id="close-button" class="closeButton">&times;</button>
    </div>

    <?php include 'footer.php'; ?>

    <?php if ($user && !empty($galleryImages)): ?>
    <script>
        // Pass gallery data to JavaScript
        const galleryImages = <?php echo json_encode($galleryImages); ?>;
        const baseURL = "<?php echo $baseURL; ?>";
        let currentImageIndex = 0;

        // --- DOM Elements ---
        const previewOverlay = document.getElementById('preview-overlay');
        const previewImage = document.getElementById('preview-image');
        const prevButton = document.getElementById('prev-button');
        const nextButton = document.getElementById('next-button');
        const closeButton = document.getElementById('close-button');

        // --- Gallery Image Preview ---
        function openImagePreview(index) {
            currentImageIndex = index;
            if (galleryImages[currentImageIndex]) {
                previewImage.src = baseURL + '/' + galleryImages[currentImageIndex].image_path;
                previewOverlay.classList.add('show');
            }
        }

        function showNextImage() {
            currentImageIndex = (currentImageIndex + 1) % galleryImages.length;
            openImagePreview(currentImageIndex);
        }

        function showPrevImage() {
            currentImageIndex = (currentImageIndex - 1 + galleryImages.length) % galleryImages.length;
            openImagePreview(currentImageIndex);
        }

        function closeImagePreview() {
            previewOverlay.classList.remove('show');
        }

        // Lightbox event listeners
        nextButton.addEventListener('click', showNextImage);
        prevButton.addEventListener('click', showPrevImage);
        closeButton.addEventListener('click', closeImagePreview);
        previewOverlay.addEventListener('click', (e) => {
            if (e.target === previewOverlay) closeImagePreview();
        });
    </script>
    <?php endif; ?>
    
</body>
</html>