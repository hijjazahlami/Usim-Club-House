<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Club Details - USIM Club House</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container" id="headerNav">
            <a href="index.html" class="back-link">&larr; Back to Home</a>
        </div>
    </header>

    <div class="page-bg">
        <main class="container content-glass" id="clubMain">
            <p>Loading club details...</p>
        </main>
    </div>

    <script>
        function escapeHtml(str) {
            return String(str ?? '').replace(/[&<>"']/g, m => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
            }[m]));
        }

        const params = new URLSearchParams(window.location.search);
        const clubId = parseInt(params.get('id'), 10) || 0;

        fetch('data/clubs.json')
            .then(res => res.json())
            .then(data => {
                const club = (data.clubs || []).find(c => parseInt(c.id, 10) === clubId);
                const main = document.getElementById('clubMain');

                if (!club) {
                    main.innerHTML = `<p>Club not found. <a href="index.html">Return home</a>.</p>`;
                    return;
                }

                document.title = `${club.name} - USIM Club House`;
                document.getElementById('headerNav').innerHTML += `
                    <a href="category.html?cat=${encodeURIComponent(club.categoryId)}" class="back-link" style="margin-left: 1rem;">&larr; Back to Category</a>
                `;

                const clubEvents = (data.events || []).filter(e => parseInt(e.clubId, 10) === clubId);
                const now = new Date();
                const today = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;

                const upcomingEvents = clubEvents
                    .filter(e => (e.date || '') >= today)
                    .sort((a, b) => a.date.localeCompare(b.date));

                const pastEvents = clubEvents
                    .filter(e => (e.date || '') < today)
                    .sort((a, b) => b.date.localeCompare(a.date));

                const upcomingHtml = upcomingEvents.length === 0
                    ? `<p>No upcoming events listed yet.</p>`
                    : `<div class="event-grid">${upcomingEvents.map(event => `
                        <article class="event-card">
                            ${event.poster ? `<img src="${escapeHtml(event.poster)}" alt="${escapeHtml(event.name)} poster">` : ''}
                            <div class="event-body">
                                <h3>${escapeHtml(event.name)}</h3>
                                <p><strong>Date:</strong> ${escapeHtml(event.date)}</p>
                                <p><strong>Venue:</strong> ${escapeHtml(event.venue)}</p>
                                <p>${escapeHtml(event.details)}</p>
                                ${event.registration ? `<a href="${escapeHtml(event.registration)}" target="_blank" rel="noopener" class="btn">Register</a>` : ''}
                            </div>
                        </article>
                    `).join('')}</div>`;

                const pastHtml = pastEvents.length === 0
                    ? `<p>No past events recorded yet.</p>`
                    : `<div class="event-grid">${pastEvents.map(event => `
                        <article class="event-card past-event-card">
                            ${event.poster ? `<img src="${escapeHtml(event.poster)}" alt="${escapeHtml(event.name)} poster">` : ''}
                            <div class="event-body">
                                <span class="badge-past">Completed</span>
                                <h3>${escapeHtml(event.name)}</h3>
                                <p><strong>Date:</strong> ${escapeHtml(event.date)}</p>
                                <p><strong>Venue:</strong> ${escapeHtml(event.venue)}</p>
                                <p>${escapeHtml(event.details)}</p>
                            </div>
                        </article>
                    `).join('')}</div>`;

                main.innerHTML = `
                    <section class="club-profile">
                        <img src="${escapeHtml(club.logo)}" alt="${escapeHtml(club.name)} logo" class="club-profile-logo">
                        <div>
                            <h1>${escapeHtml(club.name)}</h1>
                            <p>${escapeHtml(club.description)}</p>
                            <p><strong>Contact:</strong> ${escapeHtml(club.contact)}</p>
                        </div>
                    </section>

                    <section class="section events-section-box">
                        <h2>Upcoming Programs &amp; Events</h2>
                        ${upcomingHtml}
                    </section>

                    <section class="section events-section-box" style="margin-bottom: 0;">
                        <h2>Past Programs &amp; Events</h2>
                        ${pastHtml}
                    </section>
                `;
            });
    </script>
</body>
</html>
