<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anas Bouker | Portfolio</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h2>Anas Bouker</h2>
        <nav>
            <a href="#about">About</a>
            <a href="#projects">Projects</a>
            <a href="#contact">Contact</a>
        </nav>
    </header>

    <main>
        <section id="about" class="hero">
            <h1>Hello, I'm Anas</h1>
            <p>Web development student building simple and useful websites.</p>
            <a href="#projects" class="button">View My Work</a>
        </section>

        <section id="projects">
            <h2>My Projects</h2>
            <div class="cards">
                <?php foreach ($projects as $project): ?>
                    <article>
                        <h3><?= htmlspecialchars($project['title']) ?></h3>
                        <?php if ($project['description'] != ''): ?>
                            <p><?= htmlspecialchars($project['description']) ?></p>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="contact" class="contact">
            <h2>Contact</h2>

            <ul class="contact-list">
                <li><a href="mailto:anasanasbouker@gmail.com">Email</a></li>
                <li><a href="tel:+212680975526">Phone</a></li>
                <li><a href="https://github.com/anasSCbouker" target="_blank" rel="noopener noreferrer">GitHub</a></li>
                <li><a href="https://wa.me/212680975526" target="_blank" rel="noopener noreferrer">WhatsApp</a></li>
            </ul>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Anas Bouker</p>
    </footer>
    <script src="functions.js"></script>
</body>
</html>
