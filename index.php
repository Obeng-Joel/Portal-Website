<?php
// This is the landing page
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-text-container" style="display: flex; align-items: center; padding: 100px;  gap: 40px; flex-wrap: wrap;">
        <!-- Content -->
        <div class="hero-content">
            <h1 class="hero-title">Student Main Portal</h1>
            <p class="hero-subtitle">
                 Official MTCE Student Portal registration, sign now<br> to pay your fees and get your wi-fi Credentials
            </p>
            <a href="form.php" class="btn-hero">
                Get Started <i class="fas fa-arrow-right"></i>
            </a>
        </div>
          
        <!-- Image -->
        <div class="section-image">
            <img src="assets/images/College.png" alt="Student Portal Illustration">
        </div>
    </div>
</section>

<?php
include 'includes/footer.php';
?>