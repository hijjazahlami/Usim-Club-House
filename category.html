<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category - USIM Club House</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container" id="categoryHeader">
            <a href="index.html" class="back-link">&larr; Back to Home</a>
            <h1 id="categoryTitle">Loading...</h1>
        </div>
    </header>

    <main class="container" id="categoryMain"></main>

    <script>
        function escapeHtml(str) {
            return String(str ?? '').replace(/[&<>"']/g, m => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
            }[m]));
        }

        const params = new URLSearchParams(window.location.search);
        const catId = params.get('cat') || '';

        fetch('data/clubs.json')
            .then(res => res.json())
            .then(data => {
                const selectedCategory = (data.categories || []).find(cat => cat.id === catId);
                const header = document.getElementById('categoryHeader');
                const main = document.getElementById('categoryMain');

                if (!selectedCategory) {
                    document.title = 'Category - USIM Club House';
                    document.getElementById('categoryTitle').textContent = 'Category Not Found';
                    main.innerHTML = `<p>Category not found. <a href="index.html">Return home</a>.</p>`;
                    return;
                }

                document.title = `${selectedCategory.name} - USIM Club House`;
                document.getElementById('categoryTitle').textContent = selectedCategory.name;
                header.innerHTML += `<p>${escapeHtml(selectedCategory.description)}</p>`;

                const filteredClubs = (data.clubs || []).filter(c => c.categoryId === catId);
                const isDirectEvents = Boolean(selectedCategory.directToEvents);

                if (isDirectEvents) {
                    const mppClubIds = new Set(filteredClubs.map(c => c.id));
                    const mppEvents = (data.events || []).filter(e => mppClubIds.has(e.clubId));

                    main.innerHTML = `
                        <h2>Programs &amp; Events</h2>
                        <div class="event-grid">
                            ${mppEvents.map(event => `
                                <article class="event-card">
                                    <img src="${escapeHtml(event.poster)}" alt="${escapeHtml(event.name)} poster">
                                    <div class="event-body">
                                        <h3>${escapeHtml(event.name)}</h3>
                                        <p><strong>Date:</strong> ${escapeHtml(event.date)}</p>
                                        <p><strong>Venue:</strong> ${escapeHtml(event.venue)}</p>
                                        <p>${escapeHtml(event.details)}</p>
                                        <a href="${escapeHtml(event.registration)}" target="_blank" rel="noopener" class="btn">Register Now</a>
                                    </div>
                                </article>
                            `).join('')}
                        </div>
                    `;
                } else {
                    main.innerHTML = `
                        <div class="search-bar">
                            <input type="text" id="clubSearch" placeholder="Search clubs in this category...">
                        </div>
                        <div class="club-grid" id="clubGrid">
                            ${filteredClubs.map(club => `
                                <a href="club.html?id=${encodeURIComponent(club.id)}" class="club-tile" data-name="${escapeHtml(club.name.toLowerCase())}">
                                    <img src="${escapeHtml(club.logo)}" alt="${escapeHtml(club.name)} logo">
                                    <h3>${escapeHtml(club.name)}</h3>
                                </a>
                            `).join('')}
                        </div>
                    `;
                }

                document.dispatchEvent(new Event('dataLoaded'));
            });
    </script>
    <script src="js/main.js"></script>
</body>
</html>
