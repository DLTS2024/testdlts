<?php
// Check if website is live, redirect to coming soon if not
$statusFile = __DIR__ . '/status.json';
if (file_exists($statusFile)) {
    $data = json_decode(file_get_contents($statusFile), true);
    if (($data['status'] ?? '') !== 'live') {
        header('Location: coming_soon.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="KV Wood Works - Premium handcrafted furniture and woodwork">
    <title>KV Wood Works | Home</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo">
                <span class="logo-icon">🪵</span>
                KV Wood Works
            </a>
            <ul class="nav-links">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="about.php">About</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-bg-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>
        <div class="hero-content">
            <span class="hero-badge">✨ Premium Woodcraft</span>
            <h1 class="hero-title">
                Welcome to <span class="gradient-text">KV Wood Works</span>
            </h1>
            <p class="hero-subtitle">
                Crafting timeless furniture and bespoke woodwork with passion and precision.
                From elegant custom pieces to stunning home interiors, we bring your vision to life.
            </p>
            <div class="hero-buttons">
                <a href="about.php" class="btn btn-primary">
                    Discover Our Work
                    <span class="btn-icon">→</span>
                </a>
                <a href="#services" class="btn btn-secondary">
                    Our Services
                </a>
            </div>
        </div>
        <div class="hero-stats">
            <div class="stat-card">
                <span class="stat-number">15+</span>
                <span class="stat-label">Years Experience</span>
            </div>
            <div class="stat-card">
                <span class="stat-number">500+</span>
                <span class="stat-label">Projects Completed</span>
            </div>
            <div class="stat-card">
                <span class="stat-number">100%</span>
                <span class="stat-label">Handcrafted</span>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="features">
        <div class="section-header">
            <span class="section-badge">Our Expertise</span>
            <h2 class="section-title">What We Create</h2>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">🪑</div>
                <h3>Custom Furniture</h3>
                <p>Bespoke tables, chairs, and cabinets designed to your exact specifications and style.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🚪</div>
                <h3>Doors & Windows</h3>
                <p>Handcrafted wooden doors and window frames that add elegance to any space.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🏠</div>
                <h3>Interior Woodwork</h3>
                <p>Complete wooden interiors including wall panels, ceilings, and decorative elements.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🛠️</div>
                <h3>Restoration</h3>
                <p>Expert restoration of antique furniture to preserve their timeless beauty.</p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="cta-content">
            <h2>Ready to Transform Your Space?</h2>
            <p>Let's discuss your dream project and bring it to life with premium craftsmanship.</p>
            <a href="about.php" class="btn btn-primary btn-large">
                Get in Touch
                <span class="btn-icon">→</span>
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-brand">
                <span class="logo-icon">🪵</span>
                <span>KV Wood Works</span>
            </div>
            <p class="footer-text">© <?php echo date('Y'); ?> KV Wood Works. All rights reserved.</p>
            <div class="footer-links">
                <a href="index.php">Home</a>
                <a href="about.php">About</a>
            </div>
        </div>
    </footer>
</body>

</html>