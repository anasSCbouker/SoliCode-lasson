<!DOCTYPE html>
<html lang="en" dir="ltr" class="home-page">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SoliCode Log — Vocational Training Center</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <nav class="topnav">
        <div class="home-container nav-inner">
            <a class="brand" href="index.php"><span class="logo-blue">SoliCode</span><span class="logo-yellow">Log</span></a>
            <button class="nav-toggle" id="navToggle" aria-label="menu">☰</button>
            <div class="nav-links" id="navLinks">
                <a href="#home">Home</a>
                <a href="#about">Services</a>
                <a href="schedule.php">Schedule</a>
                <a href="holidays.php">Holidays</a>
                <a href="#contact">Location</a>
                <a class="nav-login" href="login.php">Login</a>
            </div>
        </div>
    </nav>

    <header class="hero" id="home">
        <div class="home-container hero-grid">
            <div class="home-hero-text">
                <h1>SoliCode Log</h1>
                <p>Class schedules and school holidays.</p>
                <div class="hero-btns">
                    <a class="btn-y" href="login.php">Login</a>
                    <a class="btn-o" href="schedule.php">Schedule</a>
                </div>
            </div>
            <div class="hero-card">
                <img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=900&h=650&fit=crop" alt="SoliCode Log">
                <div class="hero-caption">SoliCode</div>
            </div>
        </div>
    </header>

    <section id="about">
        <div class="home-container">
            <div class="sec-head">
                <h2>Services</h2>
            </div>
            <div class="about-grid">
                <div class="about-text">
                    <div class="features">
                        <?php foreach ($features as $feature): ?>
                            <a class="feature" href="<?= htmlspecialchars($feature['link']) ?>">
                                <?= htmlspecialchars($feature['title']) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="about-img">
                    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=600&h=400&fit=crop" alt="SoliCode">
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="alt">
        <div class="home-container">
            <div class="sec-head">
                <h2>Location</h2>
            </div>
            <div class="contact-wrap">
                <div class="map-box">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3238.1868300078363!2d-5.822824037045183!3d35.74621242652113!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd0b87c216892bc7%3A0x48bdf85995e9c186!2sSolicode%20Tanger!5e0!3m2!1sar!2sma!4v1792752509553!5m2!1sar!2sma"
                        allowfullscreen
                        loading="lazy"
                        referrerpolicy="strict-origin-when-cross-origin">
                    </iframe>
                </div>
                <div class="contact-info">
                    <div class="info-row">
                        <div class="ic">📍</div>
                        <div>
                            <h4>Address</h4>
                            <p>Tangier, Morocco</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="home-container">
            <div class="foot-grid">
                <div class="foot-brand">
                    <a class="brand" href="index.php"><span class="logo-blue">SoliCode</span><span class="logo-yellow">Log</span></a>
                </div>
                <div>
                    <h4>Quick Links</h4>
                    <a href="#home">Home</a>
                    <a href="#about">Services</a>
                    <a href="schedule.php">Schedule</a>
                    <a href="holidays.php">Holidays</a>
                    <a href="#contact">Location</a>
                </div>
            </div>
            <div class="foot-bottom">
                <span>© 2026 SoliCode Log. All rights reserved.</span>
            </div>
        </div>
    </footer>

    <script src="assets/js/menu.js"></script>
</body>
</html>
