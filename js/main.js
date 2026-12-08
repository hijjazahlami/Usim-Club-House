const navSearchBtn = document.getElementById('navSearchBtn');
const headerSearchBar = document.getElementById('headerSearchBar');
const homeClubSearch = document.getElementById('homeClubSearch');
const homeSearchResults = document.getElementById('homeSearchResults');

if (navSearchBtn && headerSearchBar && homeClubSearch && homeSearchResults) {
    const resultItems = homeSearchResults.querySelectorAll('.search-result-item');

    navSearchBtn.addEventListener('click', () => {
        const isOpen = headerSearchBar.classList.toggle('open');
        navSearchBtn.setAttribute('aria-expanded', String(isOpen));

        if (isOpen) {
            homeClubSearch.focus();
        } else {
            homeClubSearch.value = '';
            homeSearchResults.classList.remove('visible');
        }
    });

    homeClubSearch.addEventListener('input', (e) => {
        const query = e.target.value.trim().toLowerCase();
        let hasMatch = false;

        if (!query) {
            homeSearchResults.classList.remove('visible');
            return;
        }

        resultItems.forEach((item) => {
            const match = (item.dataset.name || '').includes(query);
            item.style.display = match ? 'flex' : 'none';
            if (match) hasMatch = true;
        });

        homeSearchResults.classList.toggle('visible', hasMatch);
    });
}
