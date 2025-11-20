<?php
session_start();
require_once "db.php";

// For this example, we'll assume a user is logged in.
// In a real app, you would protect this page:
// if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
//     header("location: login.php");
//     exit;
// }

$baseURL = "http://" . $_SERVER['HTTP_HOST'] . "/photobridge";
$selectedUser = null;
$users = [];

try {
    if (isset($_GET['id']) && !empty($_GET['id'])) {
        // --- Detail View ---
        $userId = $_GET['id'];

        // Fetch user details
        $sqlUser = "SELECT id, fullname, studio, address, phone, email,about_me, profile_picture FROM users WHERE id = ? AND is_verified = 1";
        $stmtUser = $pdo->prepare($sqlUser);
        $stmtUser->execute([$userId]);
        $user_data = $stmtUser->fetch();

        // Fetch user images
        $sqlImages = "SELECT image_path FROM images WHERE user_id = ?";
        $stmtImages = $pdo->prepare($sqlImages);
        $stmtImages->execute([$userId]);
        $images_data = $stmtImages->fetchAll();

        if ($user_data) {
            $selectedUser = [
                'user' => $user_data,
                'images' => $images_data
            ];
        }

    } else {
        // --- List View ---
        $sql = "SELECT id, fullname, studio, phone, email, profile_picture FROM users WHERE is_verified = 1";
        $stmt = $pdo->query($sql);
        $users = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    die("ERROR: Could not execute query. " . $e->getMessage());
}

// Unset the PDO object
unset($pdo);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certified Photographers | PhotoBridge</title>
    <meta name="description" content="Browse our directory of certified and professional photographers. Find the perfect talent for your next project or event.">
    <link rel="icon" type="image/svg" href="public/images/svg.svg">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $baseURL; ?>/allUsersDashboard.php">
    <meta property="og:title" content="Certified Photographers | PhotoBridge">
    <meta property="og:description" content="Browse our directory of certified and professional photographers.">
    <meta property="og:image" content="<?php echo $baseURL; ?>/public/images/c3.jpg">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="landingpage.css">
    <link rel="stylesheet" href="dashboard.css">
    <style>
           body{
            background-color: white;
           }
        /* Constrain gallery image height for a more uniform look */
        .imagesContainer .imageWrapper {
            height: 250px; /* Set a uniform height for all image containers */
            background-color: #f0f0f0; /* Light background for any letterboxing */
        }
        .imagesContainer .imageWrapper img {
            object-fit: cover; /* This will make images fill the container, creating a uniform grid */
            width: 100%;
            height: 100%;
        }
        .imagesContainer {
            display: grid;
            grid-template-columns: repeat(5, 1fr); /* Create a 5-column grid */
            gap: 10px;
        }
        strong {
            color: #1F3C58;
        }
        .about-section {
            background-color: #1F3C58;
            color: white;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            white-space: pre-wrap; /* Preserve line breaks */
        }
        .userCard:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }
    h2 {
        color: #fdfeffff;
        text-align: center;
        background-color: #1F3C58;
    }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="main-container">
    <div class="container">
        <?php if ($selectedUser): ?>
            <!-- Single User Detail View -->
            <div>
                <a href="allUsersDashboard.php" class="backButton" style="background-color:#1F3C58">Back to All Users</a>
                <h1 style="color:#1F3C58"><?php echo htmlspecialchars($selectedUser['user']['fullname']); ?>'s Profile</h1>
                
                <?php if ($selectedUser['user']['profile_picture']): ?>
                    <img 
                        src="<?php echo $baseURL . '/' . htmlspecialchars($selectedUser['user']['profile_picture']); ?>" 
                        alt="Profile" 
                        class="profilePicture large"
                        onclick="openProfilePreview('<?php echo $baseURL . '/' . htmlspecialchars($selectedUser['user']['profile_picture']); ?>')"
                    >
                <?php endif; ?>

                <p><strong>Studio:</strong> <?php echo htmlspecialchars($selectedUser['user']['studio']); ?></p>
                <p><strong>Address:</strong> <?php echo htmlspecialchars($selectedUser['user']['address']); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($selectedUser['user']['phone']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($selectedUser['user']['email']); ?></p>
                <p><strong>About Our Services:</strong></p>
                <div class="about-section">
                    <?php echo nl2br(htmlspecialchars($selectedUser['user']['about_me'])); ?>
                </div>
                <h2>Uploaded Works</h2>

                <div class="imagesContainer">
                    <?php foreach ($selectedUser['images'] as $index => $image): ?>
                        <div class="imageWrapper">
                            <img 
                                src="<?php echo $baseURL . '/' . htmlspecialchars($image['image_path']); ?>" 
                                alt="Uploaded work" 
                                onclick="openImagePreview(<?php echo $index; ?>)"
                            >
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        <?php else: ?>
            <!-- All Users List View -->
            
                <h1 style="color:#1F3C58">All Certified Photographers</h1>
                <div class="usersContainer">
                    <?php foreach ($users as $user): ?>
                        <a href="?id=<?php echo $user['id']; ?>" class="userCard">
                            <?php if ($user['profile_picture']): ?>
                                <img 
                                    src="<?php echo $baseURL . '/' . htmlspecialchars($user['profile_picture']); ?>" 
                                    alt="Profile" 
                                    class="profilePicture"
                                >
                            <?php endif; ?>
                            <h3><strong>Name:</strong> <?php echo htmlspecialchars($user['fullname']); ?></h3>
                            <p><strong>Studio Name:</strong> <?php echo htmlspecialchars($user['studio']); ?></p>
                            <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
                            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                            
                        </a>
                    <?php endforeach; ?>
                </div>
            
        <?php endif; ?>
    </div>

    <!-- Image Preview Lightbox -->
    <div id="preview-overlay" class="previewOverlay">
        <button id="prev-button" class="prevButton">&#10094;</button>
        <img id="preview-image" src="" alt="Preview">
        <button id="next-button" class="nextButton">&#10095;</button>
        <button id="close-button" class="closeButton">&times;</button>
    </div>

    <!-- Profile Preview Lightbox -->
    <div id="profile-preview-overlay" class="previewOverlay">
        <img id="profile-preview-image" src="" alt="Profile Preview">
        <button id="profile-close-button" class="closeButton">&times;</button>
    </div>
</div>

<?php include 'footer.php'; ?>

<?php if ($selectedUser): ?>
<script>
    // Pass data to JavaScript
    const userImages = <?php echo json_encode($selectedUser['images']); ?>;
    const baseURL = "<?php echo $baseURL; ?>";
</script>
<script>
    // --- DOM Elements ---
    const profilePreviewOverlay = document.getElementById('profile-preview-overlay');
    const profilePreviewImage = document.getElementById('profile-preview-image');
    const profileCloseButton = document.getElementById('profile-close-button');

    const previewOverlay = document.getElementById('preview-overlay');
    const previewImage = document.getElementById('preview-image');
    const prevButton = document.getElementById('prev-button');
    const nextButton = document.getElementById('next-button');
    const closeButton = document.getElementById('close-button');

    let currentImageIndex = 0;

    // --- Profile Picture Preview ---
    function openProfilePreview(src) {
        profilePreviewImage.src = src;
        profilePreviewOverlay.classList.add('show');
    }

    function closeProfilePreview() {
        profilePreviewOverlay.classList.remove('show');
    }

    profileCloseButton.addEventListener('click', closeProfilePreview);
    profilePreviewOverlay.addEventListener('click', (e) => {
        if (e.target === profilePreviewOverlay) closeProfilePreview();
    });

    // --- Gallery Image Preview ---
    function openImagePreview(index) {
        currentImageIndex = index;
        previewImage.src = baseURL + '/' + userImages[currentImageIndex].image_path;
        previewOverlay.classList.add('show');
    }

    function showNextImage() {
        currentImageIndex = (currentImageIndex + 1) % userImages.length;
        openImagePreview(currentImageIndex);
    }

    function showPrevImage() {
        currentImageIndex = (currentImageIndex - 1 + userImages.length) % userImages.length;
        openImagePreview(currentImageIndex);
    }

    function closeImagePreview() {
        previewOverlay.classList.remove('show');
    }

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