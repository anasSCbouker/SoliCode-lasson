<?php
$attendance_rows = [
    ['Late arrival (after 15 min grace)', '-0.25', 'Per late', 'Counted in the attendance grid'],
    ['Absence of one session', '-0.5', 'Per session', 'Counted in the attendance grid'],
    ['Full-day absence (3 sessions)', '-1.5', 'Sum of sessions', 'Counted in the attendance grid'],
    ['Partial absence (early leave after 15 min grace)', 'By minutes missed', 'Share of session penalty', 'Counted in the attendance grid'],
    ['Total lost -1 / -2', '-', 'First / second warning', 'Administrator'],
    ['Total lost -3 / -4', '-', 'First / second notice', 'Director'],
    ['Total lost -5', '-', 'Reprimand — referred to the council', 'Disciplinary Council'],
    ['Total lost -6', '-', 'Two-day suspension by council decision', 'Disciplinary Council'],
    ['Total lost -7', '-', 'Temporary or final suspension by council decision', 'Disciplinary Council'],
    ['Total lost -15 (grid exhausted)', '-', 'Council decides on expulsion', 'Disciplinary Council'],
    ['More than 10 days of unjustified absence', '-', 'Referred to the disciplinary council', 'Disciplinary Council'],
    ['More than 10 days of justified absence', '-', 'Pedagogical suspension until readiness test', 'Teacher']
];

$conduct_rows = [
    ['Conduct violation no. 1', '-1', 'Warning', 'Administrator'],
    ['Conduct violation no. 2', '-1', 'Notice', 'Director'],
    ['Conduct violation no. 3', '-1', 'Reprimand', 'Director'],
    ['Conduct violation no. 4', '-1', '2-day suspension', 'Director'],
    ['Conduct violation no. 5', '-1', 'Automatic expulsion (may be appealed)', 'Director']
];

$equivalences = [
    'One session = 2.5 hours',
    'One day = 7.5 hours (3 sessions)',
    'One lateness = -0.25 points',
    'One session absence = -0.5 points',
    'Initial balance = 20 points'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Internal Regulations — SoliCode Log</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<main class="page-main">
    <div class="container">
        <div class="page-card">
            <div class="page-header">
                <h1>📜 Internal Regulations</h1>
                <a href="index.php" class="btn btn-primary">← Back to Home</a>
            </div>
            <p class="page-subtitle">Official published summary of the center internal regulations. The full paper version is available at the administration office.</p>

            <h2 class="section-title">Attendance (15-point grid)</h2>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Case</th>
                            <th>Points Deducted</th>
                            <th>Sanction</th>
                            <th>Decision Authority</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($attendance_rows as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row[0]) ?></td>
                                <td><?= htmlspecialchars($row[1]) ?></td>
                                <td><?= htmlspecialchars($row[2]) ?></td>
                                <td><?= htmlspecialchars($row[3]) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <h2 class="section-title">Conduct (5-point grid)</h2>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Case</th>
                            <th>Points Deducted</th>
                            <th>Sanction</th>
                            <th>Decision Authority</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($conduct_rows as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row[0]) ?></td>
                                <td><?= htmlspecialchars($row[1]) ?></td>
                                <td><?= htmlspecialchars($row[2]) ?></td>
                                <td><?= htmlspecialchars($row[3]) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <h2 class="section-title">Official Equivalences</h2>
            <ul class="eq-list">
                <?php foreach ($equivalences as $eq): ?>
                    <li><?= htmlspecialchars($eq) ?></li>
                <?php endforeach; ?>
            </ul>

            <div class="sched-note">Any appeal or justification is submitted at the administration office according to the adopted procedure.</div>
        </div>
    </div>
</main>
</body>
</html>
