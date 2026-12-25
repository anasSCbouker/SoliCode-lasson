<?php
require_once 'functions.php';

$modules = get_guide();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trainee Guide — SoliCode Log</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<main class="page-main">
    <div class="container">
        <div class="page-card">
            <div class="page-header">
                <h1>📘 Trainee Guide</h1>
                <a href="index.php" class="btn btn-primary">← Back to Home</a>
            </div>
            <p class="page-subtitle">Overview of the SoliCode training program modules and skills.</p>

            <div class="guide-grid">
                <?php foreach ($modules as $module): ?>
                    <article class="guide-card">
                        <h2><?= htmlspecialchars($module['title']) ?></h2>
                        <p><?= htmlspecialchars($module['description']) ?></p>
                        <div class="guide-tags">
                            <?php foreach ($module['tags'] as $tag): ?>
                                <span class="guide-tag"><?= htmlspecialchars($tag) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="legal-footer">
                <a href="faq.php" class="btn btn-secondary">FAQ</a>
                <a href="support.php" class="btn btn-secondary">Support</a>
            </div>
        </div>
    </div>
</main>
</body>
</html>
