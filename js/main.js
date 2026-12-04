const searchInput = document.getElementById('clubSearch');
if (searchInput) {
    const tiles = document.querySelectorAll('.club-tile');
    searchInput.addEventListener('input', (e) => {
        const query = e.target.value.trim().toLowerCase();
        tiles.forEach((tile) => {
            const name = tile.dataset.name || '';
            tile.style.display = name.includes(query) ? 'flex' : 'none';
        });
    });
}