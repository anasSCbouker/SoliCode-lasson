<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - SoliCode Log</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <header class="main-header">
        <div class="container header-content">
            <div class="logo">
                <a href="index.php"><span class="logo-blue">SoliCode</span><span class="logo-yellow">Log</span></a>
            </div>
            <nav class="main-nav">
                <a href="index.php" class="nav-link">Home</a>
                <a href="schedule.php" class="nav-link">Schedule</a>
                <a href="holidays.php" class="nav-link">Holidays</a>
            </nav>
            <div class="header-actions">
                <a href="login.php" class="btn btn-primary">Login</a>
            </div>
        </div>
    </header>

    <main class="legal-page">
        <div class="container">
            <div class="legal-card">
                <h1><?= htmlspecialchars($pageTitle) ?></h1>

                <?php if (count($rows) == 0): ?>
                    <div class="empty-state"><p>No records found</p></div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <?php if ($pageTitle == 'Schedule'): ?>
                                        <th>Group</th>
                                        <th>Day</th>
                                        <th>Session</th>
                                    <?php else: ?>
                                        <th>Name</th>
                                        <th>Type</th>
                                    <?php endif; ?>
                                    <th>Start</th>
                                    <th>End</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rows as $row): ?>
                                    <tr>
                                        <?php if ($pageTitle == 'Schedule'): ?>
                                            <?php $group = get_record($groups, $row['group_id']); ?>
                                            <td>
                                                <?php if ($group): ?>
                                                    <?= htmlspecialchars($group['name']) ?>
                                                <?php else: ?>
                                                    <?= htmlspecialchars($row['group_id']) ?>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= htmlspecialchars($row['day']) ?></td>
                                            <td><?= htmlspecialchars($row['session']) ?></td>
                                        <?php else: ?>
                                            <td><?= htmlspecialchars($row['name']) ?></td>
                                            <td><?= htmlspecialchars($row['type']) ?></td>
                                        <?php endif; ?>
                                        <td><?= htmlspecialchars($row['start']) ?></td>
                                        <td><?= htmlspecialchars($row['end']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

                <div class="legal-footer">
                    <a class="btn btn-primary" href="index.php">Home</a>
                </div>
            </div>
        </div>
    </main>

</body>
</html>
