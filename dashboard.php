<?php
session_start();
require_once "db.php";

// --- Security Check: Ensure user is logged in ---
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

$userId = $_SESSION['id'];
$message = '';
$baseURL = "http://" . $_SERVER['HTTP_HOST'] . "/photobridge";

// --- Define Upload Directory ---
$uploadDir = 'public/uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// --- Handle POST Requests (Uploads and Deletes) ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- Profile Picture Upload ---
    if (isset($_FILES['profilePicture']) && $_FILES['profilePicture']['error'] == 0) {
        $file = $_FILES['profilePicture'];
        $fileName = uniqid() . '-' . basename($file['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            try {
                $sql = "UPDATE users SET profile_picture = ? WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$targetPath, $userId]);
                $message = "Profile picture updated successfully.";
            } catch (PDOException $e) {
                $message = "Error updating database: " . $e->getMessage();
            }
        } else {
            $message = "Error uploading profile picture.";
        }
    }

    // --- User Details Update ---
    if (isset($_POST['update_details'])) {
        $fullname = trim($_POST['fullname']);
        $studio = trim($_POST['studio']);
        $address = trim($_POST['address']);
        $phone = trim($_POST['phone']);
        $about_me = trim($_POST['about_me']);

        try {
            $sql = "UPDATE users SET fullname = ?, studio = ?, address = ?, phone = ?, about_me = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$fullname, $studio, $address, $phone, $about_me, $userId]);
            $message = "Your details have been updated successfully.";
        } catch (PDOException $e) {
            $message = "Error updating details: " . $e->getMessage();
        }
    }

    // --- Gallery Image Upload ---
    if (isset($_FILES['images'])) {
        // Get current image count to enforce the limit
        $sqlCount = "SELECT COUNT(*) FROM images WHERE user_id = ?";
        $stmtCount = $pdo->prepare($sqlCount);
        $stmtCount->execute([$userId]);
        $currentImageCount = $stmtCount->fetchColumn();

        $limit = 20;
        $slotsAvailable = $limit - $currentImageCount;

        if ($slotsAvailable <= 0) {
            $message = "Image upload failed. You have already reached the maximum limit of 20 images.";
        } else {
            $files = $_FILES['images'];
            $fileCount = count($files['name']);
            $uploadedCount = 0;

            for ($i = 0; $i < min($fileCount, $slotsAvailable); $i++) {
                if ($files['error'][$i] == 0) {
                    $fileName = uniqid() . '-' . basename($files['name'][$i]);
                    $targetPath = $uploadDir . $fileName;

                    if (move_uploaded_file($files['tmp_name'][$i], $targetPath)) {
                        try {
                            $sql = "INSERT INTO images (user_id, image_path) VALUES (?, ?)";
                            $stmt = $pdo->prepare($sql);
                            $stmt->execute([$userId, $targetPath]);
                            $uploadedCount++;
                        } catch (PDOException $e) {
                            $message .= " Error saving image " . ($i + 1) . " to database.";
                        }
                    }
                }
            }

            $message = "{$uploadedCount} image(s) uploaded successfully.";
            if ($fileCount > $slotsAvailable) {
                $message .= " Some images were not uploaded as you have reached the 20 image limit.";
            }
        }
    }

    // --- Image Deletion ---
    if (isset($_POST['delete_selected']) && !empty($_POST['delete_ids'])) {
        $imageIds = $_POST['delete_ids'];
        // Ensure it's an array
        if (!is_array($imageIds)) {
            $imageIds = [$imageIds];
        }

        try {
            // Use IN clause to get all image paths at once
            $placeholders = implode(',', array_fill(0, count($imageIds), '?'));
            $sqlSelect = "SELECT image_path FROM images WHERE id IN ($placeholders) AND user_id = ?";
            $stmtSelect = $pdo->prepare($sqlSelect);
            $params = array_merge($imageIds, [$userId]);
            $stmtSelect->execute($params);
            $images_to_delete = $stmtSelect->fetchAll(PDO::FETCH_COLUMN);

            foreach ($images_to_delete as $image_path) {
                if (file_exists($image_path)) {
                    unlink($image_path); // Delete each file
                }
            }

            // Delete all records from the database in one query
            $sqlDelete = "DELETE FROM images WHERE id IN ($placeholders) AND user_id = ?";
            $stmtDelete = $pdo->prepare($sqlDelete);
            $stmtDelete->execute($params);
            $message = "Image deleted successfully.";
        } catch (PDOException $e) {
            $message = "Error deleting image.";
        }
    }
}

// --- Fetch Data for Rendering ---
try {
    // Fetch user details
    $sqlUser = "SELECT fullname, studio, address, phone, email, profile_picture, about_me FROM users WHERE id = ?";
    $stmtUser = $pdo->prepare($sqlUser);
    $stmtUser->execute([$userId]);
    $user = $stmtUser->fetch();
    $fullname = $user['fullname'] ?? 'User';
    $profilePicture = $user['profile_picture'] ?? null;
    $studio = $user['studio'] ?? '';
    $address = $user['address'] ?? '';
    $phone = $user['phone'] ?? '';
    $about_me = $user['about_me'] ?? '';

    // Fetch user's gallery images
    $sqlImages = "SELECT id, image_path FROM images WHERE user_id = ?";
    $stmtImages = $pdo->prepare($sqlImages);
    $stmtImages->execute([$userId]);
    $galleryImages = $stmtImages->fetchAll();
} catch (PDOException $e) {
    // In a real app, you'd log this error.
    die("Error fetching data: " . $e->getMessage());
}

unset($pdo);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow"> <!-- Tell search engines to ignore this page -->
    <title>My Dashboard</title>
    <link rel="icon" type="image/svg" href="public/images/svg.svg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="landingpage.css">
    <link rel="stylesheet" href="dashboard.css">
    <style>
        body {
            background-color: #f5f6f7;
        }
        /* Constrain gallery image height for a more uniform look */
        .imagesContainer .imageWrapper img {
            object-fit: cover; /* This will make images fill the container, creating a uniform grid */
            width: 100%;
            height: 100%;
            object-position: center;
            border-radius: 5px;
            
        }
        .imagesContainer {
            display: grid;
            /* Override dashboard.css to control the size from one place */
         grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
    gap: 0; /* closes the gap */
        }
        .imagesContainer .imageWrapper {
            height: 150px; /* Set a smaller, uniform height for all image containers */
            width: 100px;
            position: relative;
            overflow: hidden;
            border-radius: 5px;
        }
        /* Modal Styles */
        .modal {
            background-color: red;
            display: none; /* Hidden by default */
            position: fixed;
            z-index: 1002; /* Above everything else */
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.6);
        }
        .modal-content {
            background-color: #1F3C58;
            margin: 10% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 600px;
            border-radius: 8px;
            position: relative;
        }
        .modal .closeButton {
            top: 10px; right: 20px;
        }
        .modal .form-group {
            margin-bottom: 15px;
        }
        .modal .form-group label {
            display: block;
            margin-bottom: 5px;
        }
        .modal .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .modal .form-group textarea {   
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            resize: vertical;
        }
        .modal .form-group button {          
            background-color: #1F3C58;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .modal .form-group button:hover {
            background-color: #0468fdff;
        }
        .modal .form-group button:active {
            background-color: #0356d6ff;
        }
        .modal-content h3 {
            align-items: center;
            text-align: center;
            margin-top: 0;
            color: #1F3C58;
        }
        label {
            color: #f3f5f7ff;
        }
         button {
            background-color: #f4f5f7ff;
            color: #1F3C58;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            align-items: center;
            text-align: center;
        }
        .btn{
            background-color: #1F3C58;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn1{
            background-color: #f5f6f7;
            color: #1F3C58;
            padding: 10px 15px;
            border: 2px solid #1F3C58;
            border-radius: 5px;
            cursor: pointer;
        }
        .select-all-label {
            color: #1F3C58;
            font-weight: bold;
            margin-right: 10px;
        }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="container">
        <div class="welcome" style="color: #1F3C58;">Welcome Back, <?php echo htmlspecialchars($fullname); ?>!</div>
        <a href="logout.php" class="logout-button">Logout</a>

        <?php if ($message): ?>
            <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <!-- Profile Picture Section -->
        <div class="uploadContainer">
            <h3 style="color: #1F3C58;">Profile Picture</h3>
            <?php if ($profilePicture): ?>
                <img src="<?php echo $baseURL . '/' . htmlspecialchars($profilePicture); ?>" alt="Profile" class="profilePicture">
            <?php else: ?>
                <div class="profilePicture placeholder">No Image</div>
            <?php endif; ?>
            <form action="dashboard.php" method="post" enctype="multipart/form-data">
                <label for="profile-upload" style="color: #0468fdff;">Change Profile Picture:</label>
                <input type="file" id="profile-upload" name="profilePicture" accept="image/*" class="btn1">
                <button type="submit" class="btn">Update Picture</button>
            </form>
        </div>

        <!-- User Details Display Section -->
        <div class="uploadContainer">
            <div class="details-header">
                <h3 style="color: #1F3C58; font-weight: bold;">Your Details</h3>
                <button id="edit-details-btn" class="btn">Edit</button>
            </div>
            <p><strong>Full Name:</strong> <?php echo htmlspecialchars($fullname); ?></p>
            <p><strong>Studio Name:</strong> <?php echo htmlspecialchars($studio); ?></p>
            <p><strong>Address:</strong> <?php echo htmlspecialchars($address); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($phone); ?></p>
            <p><strong>About Me:</strong></p>
            <p><?php echo nl2br(htmlspecialchars($about_me)); ?></p>
        </div>

        <!-- Edit Details Modal -->
        <div id="edit-details-modal" class="modal">
            <div class="modal-content">
                <button id="close-modal-btn" class="closeButton">&times;</button>
                <h3>Edit Your Details</h3>
                <form action="dashboard.php" method="post">
                    <div class="form-group">
                        <label for="fullname">Full Name:</label>
                        <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($fullname); ?>">
                    </div>
                    <div class="form-group">
                        <label for="studio">Studio Name:</label>
                        <input type="text" id="studio" name="studio" value="<?php echo htmlspecialchars($studio); ?>">
                    </div>
                    <div class="form-group">
                        <label for="address">Address:</label>
                        <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($address); ?>">
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone:</label>
                        <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>">
                    </div>
                    <div class="form-group">
                        <label for="about_me">About Me:</label>
                        <textarea id="about_me" name="about_me" rows="5"><?php echo htmlspecialchars($about_me); ?></textarea>
                    </div>
                    <button type="submit" name="update_details">Save Changes</button>
                </form>
            </div>
        </div>

        <!-- Shareable Link Section -->
        <div class="uploadContainer">
            <h3 style="color: #1F3C58; font-size: 1.2rem; margin-bottom: 1rem;">Share Your Gallery</h3>
            <p style="color: #0381f7ff;">Use the link below to share your public gallery with others:</p>
            <div class="share-link-container">
                <input type="text" value="<?php echo $baseURL . '/profile.php?id=' . $userId; ?>" readonly id="share-link-input" class="btn1">
                <button onclick="copyLink()" class="btn">Copy Link</button>
            </div>
        </div>

        <!-- Gallery Upload Section -->
        <div class="uploadContainer" id="gallery-upload-container">
            <h3>My Gallery</h3>
            <?php 
                $imageCount = count($galleryImages);
                $isLimitReached = $imageCount >= 20;
            ?>
            <?php if ($isLimitReached): ?>
                <p style="color: #d9534f; font-weight: bold;">You have reached the maximum of 20 images.</p>
            <?php endif; ?>
            <form action="dashboard.php" method="post" enctype="multipart/form-data" id="gallery-upload-form">
                <label for="gallery-upload" class="btn <?php if ($isLimitReached) echo 'disabled'; ?>">Upload New Images:</label>
                <input type="file" id="gallery-upload" name="images[]" multiple accept="image/*" class="btn1" style="color: #1F3C58;" <?php if ($isLimitReached) echo 'disabled'; ?>>
                <button type="submit" class="btn" <?php if ($isLimitReached) echo 'disabled'; ?>>Upload Images</button>
            </form>
        </div>

        <!-- Gallery Display Section -->
        <form action="dashboard.php" method="post" id="gallery-form">
            <div class="gallery-actions">
                <label for="select-all-checkbox" class="select-all-label">
                    <input type="checkbox" id="select-all-checkbox" class="btn"> Select All
                </label>
                <button type="submit" name="delete_selected" class="delete-selected-button">Delete Selected</button>
            </div>
            <div class="imagesContainer">
                <?php if (empty($galleryImages)): ?>
                    <p style="color: #1F3C58;">Your gallery is empty. Upload some images to get started!</p>
                <?php else: ?>
                    <?php foreach ($galleryImages as $index => $image): ?>
                        <div class="imageWrapper">
                            <img 
                                src="<?php echo $baseURL . '/' . htmlspecialchars($image['image_path']); ?>" 
                                alt="User Upload" 
                                onclick="openImagePreview(<?php echo $index; ?>)"
                            >
                            <input type="checkbox" name="delete_ids[]" value="<?php echo $image['id']; ?>" class="delete-checkbox">
                            <button type="button" class="delete-button single-delete-btn" data-id="<?php echo $image['id']; ?>">&times;</button>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </form>

        <!-- Image Preview Lightbox -->
        <div id="preview-overlay" class="previewOverlay">
            <button id="prev-button" class="prevButton">&#10094;</button>
            <img id="preview-image" src="" alt="Preview">
            <button id="next-button" class="nextButton">&#10095;</button>
            <button id="close-button" class="closeButton">&times;</button>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script>
        function copyLink() {
            const linkInput = document.getElementById('share-link-input');
            linkInput.select();
            linkInput.setSelectionRange(0, 99999); // For mobile devices
            document.execCommand('copy');
            alert('Link copied to clipboard!');
        }

        // --- Edit Details Modal Logic ---
        const editDetailsModal = document.getElementById('edit-details-modal');
        const openModalBtn = document.getElementById('edit-details-btn');
        const closeModalBtn = document.getElementById('close-modal-btn');

        openModalBtn.onclick = function() {
            editDetailsModal.style.display = "block";
        }
        closeModalBtn.onclick = function() {
            editDetailsModal.style.display = "none";
        }
        window.onclick = function(event) {
            if (event.target == editDetailsModal) {
                editDetailsModal.style.display = "none";
            }
        }

        // Pass gallery data to JavaScript
        const galleryImages = <?php echo json_encode($galleryImages); ?>;
        const baseURL = "<?php echo $baseURL; ?>";

        // --- DOM Elements ---
        const previewOverlay = document.getElementById('preview-overlay');
        const previewImage = document.getElementById('preview-image');
        const prevButton = document.getElementById('prev-button');
        const nextButton = document.getElementById('next-button');
        const closeButton = document.getElementById('close-button');
        const galleryForm = document.getElementById('gallery-form');
        const selectAllCheckbox = document.getElementById('select-all-checkbox');

        let currentImageIndex = 0;

        // --- Gallery Image Preview ---
        function openImagePreview(index) {
            if (galleryImages.length === 0) return;
            currentImageIndex = index;
            previewImage.src = baseURL + '/' + galleryImages[currentImageIndex].image_path;
            previewOverlay.classList.add('show');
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

        // Handle multi-delete form submission
        galleryForm.addEventListener('submit', function(e) {
            const checkedBoxes = document.querySelectorAll('.delete-checkbox:checked');
            if (checkedBoxes.length === 0) {
                alert('Please select at least one image to delete.');
                e.preventDefault(); // Stop form submission
                return;
            }
            if (!confirm('Are you sure you want to delete the selected images?')) {
                e.preventDefault(); // Stop form submission
            }
        });

        // Handle single delete button clicks
        document.querySelectorAll('.single-delete-btn').forEach(button => {
            button.addEventListener('click', function() {
                if (confirm('Are you sure you want to delete this image?')) {
                    const imageId = this.getAttribute('data-id');
                    // Find the checkbox, check it, and submit the form
                    const checkbox = document.querySelector(`.delete-checkbox[value="${imageId}"]`);
                    checkbox.checked = true;
                    galleryForm.submit();
                }
            });
        });

        // Handle "Select All" checkbox
        selectAllCheckbox.addEventListener('change', function() {
            const allCheckboxes = document.querySelectorAll('.delete-checkbox');
            allCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });

        // Lightbox event listeners
        nextButton.addEventListener('click', showNextImage);
        prevButton.addEventListener('click', showPrevImage);
        closeButton.addEventListener('click', closeImagePreview);
        previewOverlay.addEventListener('click', (e) => {
            if (e.target === previewOverlay) closeImagePreview();
        });

        // --- Gallery Upload Limit Logic ---
        const galleryUploadContainer = document.getElementById('gallery-upload-container');
        galleryUploadContainer.addEventListener('click', function(e) {
            const target = e.target;
            // Check if a disabled element inside the container was clicked
            if (target.hasAttribute('disabled')) {
                alert('Image upload limit exceeded. You cannot upload more than 20 images.');
            }
        });
    </script>

</body>
</html>