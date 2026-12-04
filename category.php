<?php
$data = json_decode(file_get_contents(__DIR__ . '/data/clubs.json'), true);
$catId = $_GET['cat'] ?? '';

$selectedCategory = null;
foreach ($data['categories'] ?? [] as $cat){
    if ($cat['id'] === $catId) {
        $selectedCategory = $cat;
        break;
    }
}

$filteredClubs = array_values(array_filter($data['clubs'] ?? [], fn($c) => $c['categoryId'] === $catId));
$isDirectEvents = !empty($selectedCategory['directToEvents']);

$mppEvents = [];
if ($isDirectEvents && !empty($filteredClubs)) {
    $mppClubIds = array_column($filteredClubs, 'id');
    $mppEvents = array_values(array_filter($data['events'] ?? [], fn($e) => in_array($e['clubId'], $mppClubIds)));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($selectedCategory['name'] ?? 'Category') ?> - USIM Club House</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <a href="index.php" class="back-link">&larr; Back to Home</a>
            <h1><?= htmlspecialchars($selectedCategory['name'] ?? 'Category Not Found') ?></h1>
            <?php if ($selectedCategory): ?>
                <p><?= htmlspecialchars($selectedCategory['description']) ?></p>
            <?php endif; ?>
        </div>
    </header>

    <main class="container">
        <?php if (!$selectedCategory): ?>
            <p>Category not found. <a href="index.php">Return home</a>.</p>

        <?php elseif ($isDirectEvents): ?>
            <h2>Programs &amp; Events</h2>
            <div class="event-grid">
                <?php foreach ($mppEvents as $event): ?>
                    <article class="event-card">
                        <img src="<?= htmlspecialchars($event['poster']) ?>" alt="<?= htmlspecialchars($event['name']) ?> poster">
                        <div class="event-body">
                            <h3><?= htmlspecialchars($event['name']) ?></h3>
                            <p><strong>Date:</strong> <?= htmlspecialchars($event['date']) ?></p>
                            <p><strong>Venue:</strong> <?= htmlspecialchars($event['venue']) ?></p>
                            <p><?= htmlspecialchars($event['details']) ?></p>
                            <a href="<?= htmlspecialchars($event['registration']) ?>" target="_blank" rel="noopener" class="btn">Register Now</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

        <?php else: ?>
            <div class="search-bar">
                <input type="text" id="clubSearch" placeholder="Search clubs in this category...">
            </div>

            <div class="club-grid" id="clubGrid">
                <?php foreach ($filteredClubs as $club): ?>
                    <a href="club.php?id=<?= urlencode($club['id']) ?>" class="club-tile" data-name="<?= htmlspecialchars(strtolower($club['name'])) ?>">
                        <img src="<?= htmlspecialchars($club['logo']) ?>" alt="<?= htmlspecialchars($club['name']) ?> logo">
                        <h3><?= htmlspecialchars($club['name']) ?></h3>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <script src="js/main.js"></script>
</body>
</html>