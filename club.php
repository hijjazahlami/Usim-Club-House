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

$today = date('Y-m-d');
$upcomingEvents = array_values(array_filter($clubEvents, fn($e) => ($e['date'] ?? '') >= $today));
$pastEvents = array_values(array_filter($clubEvents, fn($e) => ($e['date'] ?? '') < $today));

// Sort upcoming soonest-first, and past most-recent-first
usort($upcomingEvents, fn($a, $b) => strcmp($a['date'], $b['date']));
usort($pastEvents, fn($a, $b) => strcmp($b['date'], $a['date']));
?>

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

    <div class="page-bg">
        <main class="container content-glass">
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

                <!-- Upcoming Programs & Events -->
                <section class="section events-section-box">
                    <h2>Upcoming Programs &amp; Events</h2>
                    <?php if (empty($upcomingEvents)): ?>
                        <p>No upcoming events listed yet.</p>
                    <?php else: ?>
                        <div class="event-grid">
                            <?php foreach ($upcomingEvents as $event): ?>
                                <article class="event-card">
                                    <?php if (!empty($event['poster'])): ?>
                                        <img src="<?= htmlspecialchars($event['poster']) ?>" alt="<?= htmlspecialchars($event['name']) ?> poster">
                                    <?php endif; ?>
                                    <div class="event-body">
                                        <h3><?= htmlspecialchars($event['name']) ?></h3>
                                        <p><strong>Date:</strong> <?= htmlspecialchars($event['date']) ?></p>
                                        <p><strong>Venue:</strong> <?= htmlspecialchars($event['venue']) ?></p>
                                        <p><?= htmlspecialchars($event['details']) ?></p>
                                        <?php if (!empty($event['registration'])): ?>
                                            <a href="<?= htmlspecialchars($event['registration']) ?>" target="_blank" rel="noopener" class="btn">Register</a>
                                        <?php endif; ?>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>

                <!-- Past Programs & Events -->
                <section class="section events-section-box" style="margin-bottom: 0;">
                    <h2>Past Programs &amp; Events</h2>
                    <?php if (empty($pastEvents)): ?>
                        <p>No past events recorded yet.</p>
                    <?php else: ?>
                        <div class="event-grid">
                            <?php foreach ($pastEvents as $event): ?>
                                <article class="event-card past-event-card">
                                    <?php if (!empty($event['poster'])): ?>
                                        <img src="<?= htmlspecialchars($event['poster']) ?>" alt="<?= htmlspecialchars($event['name']) ?> poster">
                                    <?php endif; ?>
                                    <div class="event-body">
                                        <span class="badge-past">Completed</span>
                                        <h3><?= htmlspecialchars($event['name']) ?></h3>
                                        <p><strong>Date:</strong> <?= htmlspecialchars($event['date']) ?></p>
                                        <p><strong>Venue:</strong> <?= htmlspecialchars($event['venue']) ?></p>
                                        <p><?= htmlspecialchars($event['details']) ?></p>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
