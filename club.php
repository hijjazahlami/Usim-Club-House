<?php
$data = json_decode(file_get_contents(__DIR__ . '/data/clubs.json'), true);
$clubId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$club = null;
foreach ($data['clubs'] ?? [] as $c) {
    if ((int)$c['id'] === $clubId) {
        $club = $c;
        break;
    }
}

$clubEvents = array_values(array_filter($data['events'] ?? [], fn($e) => (int)$e['clubId'] === $clubId));
?>;

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($club['name'] ?? 'Club Details') ?> - USIM Club House</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <a href="index.php" class="back-link">&larr; Back to Home</a>
            <?php if ($club): ?>
                <a href="category.php?cat=<?= urlencode($club['categoryId']) ?>" class="back-link" style="margin-left: 1rem;">&larr; Back to Category</a>
            <?php endif; ?>
        </div>
    </header>

    <main class="container">
        <?php if (!$club): ?>
            <p>Club not found. <a href="index.php">Return home</a>.</p>
        <?php else: ?>
            <section class="club-profile">
                <img src="<?= htmlspecialchars($club['logo']) ?>" alt="<?= htmlspecialchars($club['name']) ?> logo" class="club-profile-logo">
                <div>
                    <h1><?= htmlspecialchars($club['name']) ?></h1>
                    <p><?= htmlspecialchars($club['description']) ?></p>
                    <p><strong>Contact:</strong> <?= htmlspecialchars($club['contact']) ?></p>
                </div>
            </section>

            <section class="section">
                <h2>Programs &amp; Events</h2>
                <?php if (empty($clubEvents)): ?>
                    <p>No upcoming events listed yet.</p>
                <?php else: ?>
                    <div class="event-grid">
                        <?php foreach ($clubEvents as $event): ?>
                            <article class="event-card">
                                <img src="<?= htmlspecialchars($event['poster']) ?>" alt="<?= htmlspecialchars($event['name']) ?> poster">
                                <div class="event-body">
                                    <h3><?= htmlspecialchars($event['name']) ?></h3>
                                    <p><strong>Date:</strong> <?= htmlspecialchars($event['date']) ?></p>
                                    <p><strong>Venue:</strong> <?= htmlspecialchars($event['venue']) ?></p>
                                    <p><?= htmlspecialchars($event['details']) ?></p>
                                    <a href="<?= htmlspecialchars($event['registration']) ?>" target="_blank" rel="noopener" class="btn">Register</a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>