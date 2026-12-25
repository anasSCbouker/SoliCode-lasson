<?php
require_once 'functions.php';

$all_sessions = get_schedule();
$mon_thu = [];
$friday = [];

foreach ($all_sessions as $item) {
    if ($item['day_group'] == 'friday') {
        $friday[] = $item;
    } else {
        $mon_thu[] = $item;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Schedule — SoliCode Log</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<main class="page-main">
    <div class="container">
        <div class="page-card">
            <div class="page-header">
                <h1>📅 Daily Schedule</h1>
                <a href="index.php" class="btn btn-primary">← Back to Home</a>
            </div>
            <p class="page-subtitle">Official schedule adopted at SoliCode Tangier center.</p>

            <h2 class="section-title">Monday to Thursday</h2>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Session</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($mon_thu as $item): ?>
                            <tr class="<?php if ($item['is_break']) { echo 'break'; } ?>">
                                <td><?= htmlspecialchars($item['name']) ?></td>
                                <td><?= htmlspecialchars($item['time']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <h2 class="section-title section-title-friday">Friday Schedule</h2>
            <div class="table-responsive">
                <table class="data-table data-table-friday">
                    <thead>
                        <tr>
                            <th>Session</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($friday as $item): ?>
                            <tr class="<?php if ($item['is_break']) { echo 'break'; } ?>">
                                <td><?= htmlspecialchars($item['name']) ?></td>
                                <td><?= htmlspecialchars($item['time']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="sched-note">Schedule may vary during Ramadan.</div>
        </div>
    </div>
</main>
</body>
</html>
