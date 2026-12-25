<?php
require_once 'functions.php';

$faqs = get_faqs();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ — SoliCode Log</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<main class="page-main">
    <div class="container">
        <div class="page-card">
            <div class="page-header">
                <h1>❓ FAQ</h1>
                <a href="index.php" class="btn btn-primary">← Back to Home</a>
            </div>
            <p class="page-subtitle">Frequently asked questions about SoliCode Log.</p>

            <?php foreach ($faqs as $faq): ?>
                <div class="legal-section">
                    <h2><?= htmlspecialchars($faq['question']) ?></h2>
                    <div class="legal-content">
                        <p><?= htmlspecialchars($faq['answer']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="legal-footer">
                <a href="support.php" class="btn btn-secondary">Support</a>
                <a href="guide.php" class="btn btn-secondary">Trainee Guide</a>
            </div>
        </div>
    </div>
</main>
</body>
</html>
