<?php
require_once 'functions.php';

$holidays = get_holidays();

$type_labels = [
    'national' => 'National',
    'religious' => 'Religious',
    'school' => 'School'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Holidays 2026–2027 — SoliCode Log</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<main class="page-main">
    <div class="container">
        <div class="page-card">
            <div class="page-header">
                <h1>🎉 Holidays Schedule 2026–2027</h1>
                <a href="index.php" class="btn btn-primary">← Back to Home</a>
            </div>
            <p class="page-subtitle">Official holiday schedule for OFPPT institutions for the 2026–2027 training year.</p>

            <?php if (empty($holidays)): ?>
                <p class="empty-msg">No holidays available.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Occasion</th>
                                <th>Type</th>
                                <th>Days</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($holidays as $h): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($h['name']) ?></strong></td>
                                    <td><span class="holiday-badge type-<?= htmlspecialchars($h['type']) ?>"><?= htmlspecialchars($type_labels[$h['type']]) ?></span></td>
                                    <td><?= htmlspecialchars($h['days']) ?></td>
                                    <td><?= htmlspecialchars($h['date']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>
<script src="functions.js"></script>
</body>
</html>
