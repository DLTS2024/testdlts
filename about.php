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
    <meta name="description" content="About KV Wood Works - Learn about our craftsmanship and team">
    <title>KV Wood Works | About Us</title>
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
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php" class="active">About</a></li>
            </ul>
        </div>
    </nav>

    <!-- About Hero -->
    <section class="about-hero">
        <div class="hero-bg-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
        </div>
        <div class="about-hero-content">
            <span class="hero-badge">🌳 Our Story</span>
            <h1 class="hero-title">
                The Art of <span class="gradient-text">Woodcraft</span>
            </h1>
            <p class="hero-subtitle">
                For over 15 years, KV Wood Works has been transforming raw timber into
                stunning works of art. Our passion for woodworking drives every piece we create.
            </p>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="mission">
        <div class="mission-grid">
            <div class="mission-card">
                <div class="mission-icon">🎯</div>
                <h3>Our Mission</h3>
                <p>To craft exceptional wooden pieces that combine traditional craftsmanship
                    with modern design, creating furniture that becomes part of your family's story.</p>
            </div>
            <div class="mission-card">
                <div class="mission-icon">💎</div>
                <h3>Quality Promise</h3>
                <p>Every piece is handcrafted using premium hardwoods and time-honored techniques,
                    ensuring durability and beauty that lasts generations.</p>
            </div>
            <div class="mission-card">
                <div class="mission-icon">🌿</div>
                <h3>Sustainability</h3>
                <p>We source our wood responsibly from sustainable forests and minimize waste
                    through careful planning and creative upcycling.</p>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team">
        <div class="section-header">
            <span class="section-badge">Meet the Craftsmen</span>
            <h2 class="section-title">Our Skilled Team</h2>
        </div>
        <div class="team-grid">
            <div class="team-card">
                <div class="team-avatar">
                    <div class="avatar-placeholder">👨‍🔧</div>
                </div>
                <h4>Karthik V</h4>
                <span class="team-role">Master Craftsman & Founder</span>
                <p>25+ years of woodworking expertise and vision.</p>
            </div>
            <div class="team-card">
                <div class="team-avatar">
                    <div class="avatar-placeholder">👨‍🎨</div>
                </div>
                <h4>Rajan S</h4>
                <span class="team-role">Design Specialist</span>
                <p>Creating unique designs that blend art with function.</p>
            </div>
            <div class="team-card">
                <div class="team-avatar">
                    <div class="avatar-placeholder">👷</div>
                </div>
                <h4>Suresh M</h4>
                <span class="team-role">Senior Carpenter</span>
                <p>Expert in traditional joinery techniques.</p>
            </div>
            <div class="team-card">
                <div class="team-avatar">
                    <div class="avatar-placeholder">🧑‍💼</div>
                </div>
                <h4>Priya K</h4>
                <span class="team-role">Client Relations</span>
                <p>Ensuring every client's vision is perfectly realized.</p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact">
        <div class="contact-content">
            <h2>Visit Our Workshop</h2>
            <p>Come see our craftsmen at work and discuss your project!</p>
            <div class="contact-info">
                <div class="contact-item">
                    <span class="contact-icon">📧</span>
                    <span>info@kvwoodworks.com</span>
                </div>
                <div class="contact-item">
                    <span class="contact-icon">📱</span>
                    <span>+91 98765 43210</span>
                </div>
                <div class="contact-item">
                    <span class="contact-icon">📍</span>
                    <span>Chennai, Tamil Nadu</span>
                </div>
            </div>
            <a href="index.php" class="btn btn-primary btn-large">
                Back to Home
                <span class="btn-icon">←</span>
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