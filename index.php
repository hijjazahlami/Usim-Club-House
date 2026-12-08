<?php
$data = json_decode(file_get_contents(__DIR__ . '/data/clubs.json'), true);
$categories = $data['categories'] ?? [];
$clubs = $data['clubs'] ?? [];
$events = $data['events'] ?? [];

// Map club names by ID for display on event cards
$clubNames = [];
foreach ($clubs as $c) {
    $clubNames[$c['id']] = $c['name'];
}

// Filter upcoming events (date >= today) and sort soonest-first
$today = date('Y-m-d');
$upcomingEvents = array_values(array_filter($events, fn($e) => ($e['date'] ?? '') >= $today));
usort($upcomingEvents, fn($a, $b) => strcmp($a['date'], $b['date']));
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
                <button type="button" id="navSearchBtn" class="nav-search" aria-label="Search clubs" aria-expanded="false">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </button>
            </nav>
        </div>
        
        <!-- Expandable Homepage Search Bar -->
        <div class="container header-search-bar" id="headerSearchBar">
            <input type="text" id="homeClubSearch" placeholder="Search clubs by name..." autocomplete="off">
            <div class="search-results" id="homeSearchResults">
                <?php foreach ($clubs as $club): ?>
                    <a href="club.php?id=<?= urlencode($club['id']) ?>" class="search-result-item" data-name="<?= htmlspecialchars(strtolower($club['name'])) ?>">
                        <img src="<?= htmlspecialchars($club['logo']) ?>" alt="<?= htmlspecialchars($club['name']) ?> logo">
                        <span><?= htmlspecialchars($club['name']) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </header>

    <div class="page-bg">
        <main class="container content-glass">
            <!-- Moving Club Logo Carousel -->
            <section class="section">
                <h2>All Clubs</h2>
                <div class="carousel-wrapper" id="logoCarousel">
                    <div class="carousel-track">
                        <?php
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

            <!-- Moving Upcoming Events Carousel -->
            <section class="section" style="margin-bottom: 0;">
                <h2>Upcoming Events</h2>
                <?php if (empty($upcomingEvents)): ?>
                    <p>No upcoming events scheduled right now.</p>
                <?php else: ?>
                    <div class="carousel-wrapper">
                        <div class="carousel-track event-carousel-track">
                            <?php
                            // Repeat enough times for a smooth continuous loop
                            $loopEvents = array_merge($upcomingEvents, $upcomingEvents, $upcomingEvents, $upcomingEvents);
                            foreach ($loopEvents as $event):
                                $hostClub = $clubNames[$event['clubId']] ?? '';
                            ?>
                                <a href="club.php?id=<?= urlencode($event['clubId']) ?>" class="event-carousel-item">
                                    <img src="<?= htmlspecialchars($event['poster']) ?>" alt="<?= htmlspecialchars($event['name']) ?> poster">
                                    <div class="event-carousel-info">
                                        <span class="event-date"><?= htmlspecialchars($event['date']) ?></span>
                                        <h3><?= htmlspecialchars($event['name']) ?></h3>
                                        <?php if ($hostClub): ?>
                                            <p class="event-host"><?= htmlspecialchars($hostClub) ?></p>
                                        <?php endif; ?>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </section>
        </main>
    </div>

    <script src="js/main.js"></script>
</body>
</html>
