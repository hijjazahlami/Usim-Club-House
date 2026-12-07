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
        <div class="container navbar">
            <!-- Left: USIM Logo -->
            <a href="index.php" class="brand-logo">
                <img src="images/logousim.png" alt="Universiti Sains Islam Malaysia">
            </a>

            <!-- Right: Navigation Links + Search Icon -->
            <nav class="nav-links">
                <a href="#about-usim">ABOUT USIM</a>
                <a href="#admission">ADMISSION</a>
                <a href="#kehidupan-kampus">CAMPUS LIFE</a>
                <a href="#research">RESEARCH</a>
                <a href="#alumni">ALUMNI</a>
                <a href="#search" class="nav-search" aria-label="Search">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </a>
            </nav>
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
