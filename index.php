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
<header class="site-header">
  <div class="container header-content">
    <img src="images/logousim.png" alt="USIM Logo" class="site-logo">
    <div class="header-text">
      <h1>USIM Club House</h1>
      <p>Discover USIM clubs, associations, and upcoming events in one place.</p>
    </div>
  </div>
</header>


    <main class="container">
        <!-- Moving Club Logo Carousel -->
        <section class="section">
            <h2>All Clubs</h2>
            <div class="carousel-wrapper" id="logoCarousel">
                <div class="carousel-track">
                    <?php
                    // Duplicate list once for a seamless infinite loop
                    $loopClubs = array_merge($clubs, $clubs);
                    foreach ($loopClubs as $club):
                    ?>
                        <a href="club.php?id=<?= urlencode($club['id']) ?>" class="carousel-item" title="<?= htmlspecialchars($club['name']) ?>">
                            <img src="<?= htmlspecialchars($club['logo']) ?>" alt="<?= htmlspecialchars($club['name']) ?> logo">
                            <span><?= htmlspecialchars($club['name']) ?></span>
                        </a>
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
