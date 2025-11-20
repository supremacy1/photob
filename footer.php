
<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<style>
  /* Footer Styles */
.site-footer {
  background: #1F3C58;
  color: #fff;
  padding: 50px 20px 25px;
  margin-top: 50px;
  text-align: center;
}

.footer-container {
  display: flex;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 30px;
  max-width: 1100px;
  margin: 0 auto;
  text-align: left;
}

.site-footer h3,
.site-footer h4 {
  margin-bottom: 15px;
}

.footer-about {
  flex: 1 1 250px;
}

.footer-links ul {
  list-style: none;
  padding: 0;
}

.footer-links ul li {
  margin-bottom: 8px;
}

.footer-links ul li a {
  color: #ccc;
  text-decoration: none;
  transition: 0.3s;
}

.footer-links ul li a:hover {
  color: #fff;
  padding-left: 5px;
}

.footer-social .social-icons a {
  color: #ccc;
  margin-right: 12px;
  font-size: 20px;
  transition: 0.3s;
}

.footer-social .social-icons a:hover {
  color: #fff;
  transform: scale(1.15);
}

.site-footer hr {
  border: none;
  border-top: 1px solid #333;
  margin: 25px 0;
}

.footer-bottom p {
  color: #bbb;
  font-size: 14px;
}

/* Responsive */
@media (max-width: 768px) {
  .footer-container {
    flex-direction: column;
    text-align: center;
  }

  .footer-links ul li a:hover {
    padding-left: 0;
  }
}

</style>
<body>
  
</body>
</html>

<footer class="site-footer">
    <div class="footer-container">

        <div class="footer-about">
             <div class="logo">
        <a href="index.php" style="display: flex; align-items: center; text-decoration: none; color: inherit;">
            <img src="<?php echo $baseURL; ?>/public/images/va.PNG" alt="Aperture Logo" width="50" height="50" />
            <span style="color: #fff;">PHOTO<span class="a">BRIDGE</span></span>
        </a>
    </div>
            <p>Your trusted platform for photographers and creative services.</p>
        </div>

        <div class="footer-links">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="features.php">Features</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="about.php">About</a></li>
            </ul>
        </div>

        <div class="footer-social">
            <h4>Follow Us</h4>
            <div class="social-icons">
                <a href="https://web.facebook.com/profile.php?id=61583975943395"><i class="fab fa-facebook"></i></a>
                <!-- <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-linkedin"></i></a> -->
            </div>
        </div>

    </div>

    <hr>

    <div class="footer-bottom">
        <p>&copy; <?php echo date("Y"); ?> supremeTech. All rights reserved.</p>
    </div>
</footer>
