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
            <a href="index.html" class="brand-logo">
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
            <div class="search-results" id="homeSearchResults"></div>
        </div>
    </header>

    <div class="page-bg">
        <main class="container content-glass">
            <!-- Moving Club Logo Carousel -->
            <section class="section">
                <h2>All Clubs</h2>
                <div class="carousel-wrapper" id="logoCarousel">
                    <div class="carousel-track" id="logoCarouselTrack"></div>
                </div>
            </section>

            <!-- Club & Association Categories -->
            <section class="section">
                <h2>Browse by Category</h2>
                <div class="category-grid" id="categoryGrid"></div>
            </section>

            <!-- Moving Upcoming Events Carousel -->
            <section class="section" style="margin-bottom: 0;" id="upcomingEventsSection">
                <h2>Upcoming Events</h2>
            </section>
        </main>
    </div>

    <script>
        function escapeHtml(str) {
            return String(str ?? '').replace(/[&<>"']/g, m => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
            }[m]));
        }

        fetch('data/clubs.json')
            .then(res => res.json())
            .then(data => {
                const categories = data.categories || [];
                const clubs = data.clubs || [];
                const events = data.events || [];

                // Map club names by ID
                const clubNames = {};
                clubs.forEach(c => { clubNames[c.id] = c.name; });

                // Populate Search Results
                const searchResults = document.getElementById('homeSearchResults');
                searchResults.innerHTML = clubs.map(club => `
                    <a href="club.html?id=${encodeURIComponent(club.id)}" class="search-result-item" data-name="${escapeHtml(club.name.toLowerCase())}">
                        <img src="${escapeHtml(club.logo)}" alt="${escapeHtml(club.name)} logo">
                        <span>${escapeHtml(club.name)}</span>
                    </a>
                `).join('');

                // Populate Moving Club Logo Carousel
                const loopClubs = [...clubs, ...clubs];
                document.getElementById('logoCarouselTrack').innerHTML = loopClubs.map(club => `
                    <a href="club.html?id=${encodeURIComponent(club.id)}" class="carousel-item" title="${escapeHtml(club.name)}">
                        <img src="${escapeHtml(club.logo)}" alt="${escapeHtml(club.name)} logo">
                        <span>${escapeHtml(club.name)}</span>
                    </a>
                `).join('');

                // Populate Categories
                document.getElementById('categoryGrid').innerHTML = categories.map(cat => `
                    <a href="category.html?cat=${encodeURIComponent(cat.id)}" class="category-card">
                        <h3>${escapeHtml(cat.name)}</h3>
                        <p>${escapeHtml(cat.description)}</p>
                    </a>
                `).join('');

                // Filter & Sort Upcoming Events (local YYYY-MM-DD)
                const now = new Date();
                const today = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;
                const upcomingEvents = events
                    .filter(e => (e.date || '') >= today)
                    .sort((a, b) => a.date.localeCompare(b.date));

                const eventsSection = document.getElementById('upcomingEventsSection');
                if (upcomingEvents.length === 0) {
                    eventsSection.innerHTML += `<p>No upcoming events scheduled right now.</p>`;
                } else {
                    const loopEvents = [...upcomingEvents, ...upcomingEvents, ...upcomingEvents, ...upcomingEvents];
                    const cardsHtml = loopEvents.map(event => {
                        const hostClub = clubNames[event.clubId] || '';
                        return `
                            <a href="club.html?id=${encodeURIComponent(event.clubId)}" class="event-carousel-item">
                                <img src="${escapeHtml(event.poster)}" alt="${escapeHtml(event.name)} poster">
                                <div class="event-carousel-info">
                                    <span class="event-date">${escapeHtml(event.date)}</span>
                                    <h3>${escapeHtml(event.name)}</h3>
                                    ${hostClub ? `<p class="event-host">${escapeHtml(hostClub)}</p>` : ''}
                                </div>
                            </a>
                        `;
                    }).join('');

                    eventsSection.innerHTML += `
                        <div class="carousel-wrapper">
                            <div class="carousel-track event-carousel-track">${cardsHtml}</div>
                        </div>
                    `;
                }

                document.dispatchEvent(new Event('dataLoaded'));
            });
    </script>
    <script src="js/main.js"></script>
</body>
</html>
