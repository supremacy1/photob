<?php
// We need to access session variables, so we'll start it if it's not already running.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$baseURL = "http://" . $_SERVER['HTTP_HOST'] . "/photobridge";
$isLoggedIn = isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true;
?>
<nav class="navbar">
    <div class="logo">
        <a href="index.php" style="display: flex; align-items: center; text-decoration: none; color: inherit;">
            <img src="<?php echo $baseURL; ?>/public/images/va.PNG" alt="Aperture Logo" width="50" height="50" />
            <span class="b">PHOTO<span class="a">BRIDGE</span></span>
        </a>
    </div>
    <button class="menuButton" id="menu-toggle-button">
        &#9776;
    </button>
    <ul class="navLinks" id="nav-links">
        <li><a href="<?php echo $baseURL; ?>/index">Home</a></li>
        <li><a href="<?php echo $baseURL; ?>/allUsersDashboard">Photographers</a></li>
        <!-- Logged-in user links -->
        <li class="nav-item-dashboard" <?php if (!$isLoggedIn) echo 'style="display:none;"'; ?>><a href="<?php echo $baseURL; ?>/dashboard">My Dashboard</a></li>
        <li class="nav-item-logout" <?php if (!$isLoggedIn) echo 'style="display:none;"'; ?>><a href="<?php echo $baseURL; ?>/logout">Logout</a></li>
        
        <!-- Logged-out user links -->
        <li class="nav-item-login" <?php if ($isLoggedIn) echo 'style="display:none;"'; ?>><a href="<?php echo $baseURL; ?>/login">Login</a></li>
        <li class="nav-item-register" <?php if ($isLoggedIn) echo 'style="display:none;"'; ?>><a href="<?php echo $baseURL; ?>/register">Register</a></li>
    </ul>
</nav>
<script>
    // --- Mobile Menu Toggle ---
    // This script is self-contained and will work on any page including this header.
    document.addEventListener('DOMContentLoaded', function() {
        const menuToggleButton = document.getElementById('menu-toggle-button');
        const navLinks = document.getElementById('nav-links');
        menuToggleButton.addEventListener('click', () => {
            navLinks.classList.toggle('showMenu');
        });
    });
</script>