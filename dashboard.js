document.addEventListener('DOMContentLoaded', () => {
    // Check if we are on a detail page by seeing if userImages exists
    if (typeof userImages === 'undefined') {
        return; // Not on a detail page, so no JS needed.
    }

    let currentImageIndex = 0;

    // DOM Elements for Image Preview
    const previewOverlay = document.getElementById('preview-overlay');
    const previewImage = document.getElementById('preview-image');
    const closeButton = document.getElementById('close-button');
    const nextButton = document.getElementById('next-button');
    const prevButton = document.getElementById('prev-button');

    // DOM Elements for Profile Preview
    const profilePreviewOverlay = document.getElementById('profile-preview-overlay');
    const profilePreviewImage = document.getElementById('profile-preview-image');
    const profileCloseButton = document.getElementById('profile-close-button');

    function updatePreviewImage(index) {
        if (userImages && userImages[index]) {
            previewImage.src = `${baseURL}/${userImages[index].image_path}`;
            currentImageIndex = index;
        }
    }

    // --- Image Preview Functions ---
    window.openImagePreview = (index) => {
        updatePreviewImage(index);
        previewOverlay.classList.add('show');
    };

    const closeImagePreview = () => {
        previewOverlay.classList.remove('show');
    };

    const showNextImage = () => {
        const nextIndex = (currentImageIndex + 1) % userImages.length;
        updatePreviewImage(nextIndex);
    };

    const showPrevImage = () => {
        const prevIndex = (currentImageIndex - 1 + userImages.length) % userImages.length;
        updatePreviewImage(prevIndex);
    };

    // --- Profile Preview Functions ---
    window.openProfilePreview = (src) => {
        profilePreviewImage.src = src;
        profilePreviewOverlay.classList.add('show');
    };

    const closeProfilePreview = () => {
        profilePreviewOverlay.classList.remove('show');
    };

    // --- Event Listeners ---
    closeButton.addEventListener('click', closeImagePreview);
    nextButton.addEventListener('click', showNextImage);
    prevButton.addEventListener('click', showPrevImage);
    previewOverlay.addEventListener('click', (e) => {
        if (e.target === previewOverlay) {
            closeImagePreview();
        }
    });

    profileCloseButton.addEventListener('click', closeProfilePreview);
    profilePreviewOverlay.addEventListener('click', (e) => {
        if (e.target === profilePreviewOverlay || e.target === profileCloseButton) {
            closeProfilePreview();
        }
    });
});