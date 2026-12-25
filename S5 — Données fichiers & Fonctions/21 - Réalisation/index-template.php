<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SoliCode Log — Vocational Training Center</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="topnav">
    <div class="container nav-inner">
        <a class="brand" href="index.php">
            <span class="logo-blue">SoliCode</span><span class="logo-yellow">Log</span>
        </a>
        <button class="nav-toggle" id="navToggle" aria-label="menu">☰</button>
        <div class="nav-links" id="navLinks">
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="schedule.php">Schedule</a>
            <a href="holidays.php">Holidays</a>
            <a href="#contact">Contact</a>
            <a class="nav-login" href="login.php">🔐 Login</a>
        </div>
    </div>
</nav>

<header class="hero" id="home">
    <div class="container hero-grid">
        <div class="hero-text">
            <h1>Welcome to SoliCode Log</h1>
            <p>Your official digital gateway to connect with SoliCode center and discover our training programs for trainees and partners.</p>
            <div class="hero-btns">
                <a class="btn-y" href="#about">Discover More</a>
                <a class="btn-o" href="https://solicode.co/" target="_blank" rel="noopener">Register at Center ↗</a>
            </div>
        </div>
        <div class="hero-card">
            <img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=900&h=650&fit=crop" alt="SoliCode Log">
            <div class="hero-caption">
                <span class="cap-dot"></span>
                <span>A secure official platform for affiliates — services access with an admin-issued account</span>
            </div>
        </div>
    </div>
</header>

<section id="about">
    <div class="container">
        <div class="sec-head">
            <h2>About SoliCode</h2>
            <p>A leading training center dedicated to excellence in digital education</p>
        </div>
        <div class="about-grid">
            <div class="about-text">
                <h3>A leading training center dedicated to excellence in digital education</h3>
                <p>SoliCode is a specialized training center located in the heart of Tangier, Morocco. We offer comprehensive programs in web development, mobile application development, and other digital fields, preparing our trainees for the modern job market.</p>
                <p>Our mission is to provide high-quality, practical training that bridges the gap between education and professional life.</p>
                <div class="features">
                    <?php foreach ($features as $feature): ?>
                        <div class="feature">
                            <?= htmlspecialchars($feature['icon']) ?>
                            <?= htmlspecialchars($feature['label']) ?>
                        </div>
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
    <div class="container">
        <div class="sec-head">
            <h2>Contact Us</h2>
            <p>Get in touch with SoliCode</p>
        </div>
        <div class="contact-wrap">
            <div class="map-box">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3238.1868300078363!2d-5.822824037045183!3d35.74621242652113!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd0b87c216892bc7%3A0x48bdf85995e9c186!2sSolicode%20Tanger!5e0!3m2!1sen!2sma!4v1792752509553!5m2!1sen!2sma" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </div>
            <div class="contact-info">
                <div class="info-row">
                    <div class="ic">📍</div>
                    <div>
                        <h4>Address</h4>
                        <p>Tangier, Morocco</p>
                    </div>
                </div>
                <div class="info-row">
                    <div class="ic">📞</div>
                    <div>
                        <h4>Phone</h4>
                        <p>+212 (0) 5 39 30 88 85</p>
                    </div>
                </div>
                <div class="info-row">
                    <div class="ic">✉️</div>
                    <div>
                        <h4>Email</h4>
                        <p>solicodetng@gmail.com</p>
                    </div>
                </div>
                <div class="info-row">
                    <div class="ic">🕐</div>
                    <div>
                        <h4>Working Hours</h4>
                        <p>Mon – Thu: 09:00 – 17:00 | Fri: 08:00 – 16:00</p>
                    </div>
                </div>
                <div class="socials">
                    <a href="https://www.facebook.com/solicodetanger" target="_blank" rel="noopener" aria-label="Facebook">f</a>
                    <a href="https://www.instagram.com/solicodetanger" target="_blank" rel="noopener" aria-label="Instagram">📷</a>
                    <a href="https://www.linkedin.com/school/solicode-tanger" target="_blank" rel="noopener" aria-label="LinkedIn">in</a>
                    <a href="https://www.youtube.com/@SolicodeTanger" target="_blank" rel="noopener" aria-label="YouTube">▶</a>
                    <a href="https://wa.me/212634390505" target="_blank" rel="noopener" aria-label="WhatsApp">💬</a>
                </div>
            </div>
        </div>
    </div>
</section>

<footer>
    <div class="container">
        <div class="foot-grid">
            <div class="foot-brand">
                <a class="brand" href="index.php">
                    <span class="logo-blue">SoliCode</span><span class="logo-yellow">Log</span>
                </a>
                <p>The official digital platform of SoliCode center for communication and discovering our training programs.</p>
            </div>
            <div>
                <h4>Quick Links</h4>
                <a href="#home">Home</a>
                <a href="#about">About Us</a>
                <a href="schedule.php">Schedule</a>
                <a href="holidays.php">Holidays</a>
                <a href="#contact">Contact</a>
            </div>
            <div>
                <h4>Legal</h4>
                <a href="privacy.php">Privacy Policy</a>
                <a href="terms.php">Terms of Service</a>
                <a href="rules.php">Internal Regulations</a>
            </div>
            <div>
                <h4>Resources</h4>
                <a href="guide.php">Trainee Guide</a>
                <a href="faq.php">FAQ</a>
                <a href="support.php">Support</a>
                
            </div>
        </div>
        <div class="foot-bottom">
            <span>&copy; 2026 SoliCode Log. All rights reserved.</span>
            <span class="powered">Powered by <a href="https://www.instagram.com/anas._.bouker" target="_blank" rel="noopener">Anas Bouker</a></span>
        </div>
    </div>
</footer>
</body>
</html>
