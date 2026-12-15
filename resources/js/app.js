// Tiny, dependency-free enhancements. The site works without any of this.

// Highlight today's opening-hours row. Done in the browser (not Blade) so full-page
// caching never serves yesterday's highlight.
document.querySelectorAll('[data-hours] [data-day]').forEach((row) => {
    const today = (new Date().getDay() + 6) % 7; // Monday = 0, as Google lists them
    if (Number(row.dataset.day) === today) {
        row.classList.add('is-today');
        row.insertAdjacentHTML('beforeend', '<span class="sr-only"> (today)</span>');
    }
});

// Close the mobile menu after choosing a link.
document.querySelectorAll('[data-mobile-menu] a').forEach((a) => {
    a.addEventListener('click', () => a.closest('details')?.removeAttribute('open'));
});

// Maps: Leaflet is a separate chunk, fetched only for pages with a map and only when it scrolls into view.
const mapEls = document.querySelectorAll('[data-map]');
if (mapEls.length) {
    const load = (el) => import('./map.js').then((m) => m.default(el));
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach((e) => {
                if (e.isIntersecting) {
                    io.unobserve(e.target);
                    load(e.target);
                }
            });
        }, { rootMargin: '250px' });
        mapEls.forEach((el) => io.observe(el));
    } else {
        mapEls.forEach(load);
    }
}
