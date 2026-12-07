<?php
$data = json_decode(file_get_contents(__DIR__ . '/data/clubs.json'), true);
$categories = $data['categories'] ?? [];
$clubs = $data['clubs'] ?? [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>USIM Club House</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <h1>USIM Club House</h1>
            <p>Discover USIM clubs, associations, and upcoming events in one place.</p>
        </div>
    </header>

    <main class="container">
        <!-- Moving announcement Carousel -->
        <section class="announcement-section">
            <div class="announcement-wrapper" >
                <div class="announcement-track">
                    <?php
                    // Duplicate list once for a seamless infinite loop
                    $loopAnnouncement = array_merge($annnouncement, $announcement);
                    foreach ($loopAnnouncements as $announcement):
                    ?>
                       <span class="announcement-item">
                            <?= htmlspecialchars($announcement['title']) ?>
                </span>
            <?php endforeach; ?>
        </div>
    </div>
</section>

        <!-- Club & Association Categories -->
        <section class="section">
            <h2>Browse by Category</h2>
            <div class="category-grid">
                <?php foreach ($categories as $cat): ?>
                    <a href="category.php?cat=<?= urlencode($cat['id']) ?>" class="category-card">
                        <h3><?= htmlspecialchars($cat['name']) ?></h3>
                        <p><?= htmlspecialchars($cat['description']) ?></p>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <script src="js/main.js"></script>
</body>
</html>
