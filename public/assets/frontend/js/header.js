// Mobile Menu Toggle
const menuBtn = document.getElementById('menuBtn');
const mobileMenu = document.getElementById('mobileMenu');
const panel = document.getElementById('mobileMenuPanel');
const closeMenu = document.getElementById('closeMenu');

// Safe Toggle Logic
menuBtn?.addEventListener('click', () => {
    if (mobileMenu && panel) {
        mobileMenu.classList.remove('hidden');
        setTimeout(() => panel.classList.remove('-translate-x-full'), 10);
    }
});

closeMenu?.addEventListener('click', closeMobileMenu);

mobileMenu?.addEventListener('click', (e) => {
    if (e.target === mobileMenu) closeMobileMenu();
});

function closeMobileMenu() {
    if (panel && mobileMenu) {
        panel.classList.add('-translate-x-full');
        setTimeout(() => mobileMenu.classList.add('hidden'), 300);
    }
}

// Bottom Nav Scroll Logic
let lastScroll = 0;
const bottomNav = document.getElementById('bottomNav');

window.addEventListener('scroll', () => {

    if (!bottomNav) return;

    const currentScroll = window.pageYOffset;

    if (currentScroll > lastScroll && currentScroll > 100) {
        // scrolling down - hide
        bottomNav.style.transform = 'translateY(-100%)';
    } else {
        // scrolling up - show
        bottomNav.style.transform = 'translateY(0)';
    }

    lastScroll = currentScroll;
});


document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('globalSearch');

    if (!searchInput) return;

    searchInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();

            const query = searchInput.value.trim();

            if (query.length < 2) return;

            //  Redirect to shop with search query
            window.location.href = `/shop?search=${encodeURIComponent(query)}`;
        }
    });
});
// Toast Auto-remove
setTimeout(() => {
    const toast = document.getElementById('toast');
    if (toast) toast.remove();
}, 2500);

function toggleMobileMenu() {
    const sidebar = document.getElementById('mobile-sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const content = document.getElementById('sidebar-content');
    const body = document.body;

    if (sidebar.classList.contains('invisible')) {
        // Open Sidebar
        sidebar.classList.remove('invisible');
        overlay.classList.replace('opacity-0', 'opacity-100');
        content.classList.replace('-translate-x-full', 'translate-x-0');
        body.style.overflow = 'hidden'; // Stop scrolling
    } else {
        // Close Sidebar
        overlay.classList.replace('opacity-100', 'opacity-0');
        content.classList.replace('translate-x-0', '-translate-x-full');
        body.style.overflow = ''; // Resume scrolling

        // Wait for animation to finish before hiding
        setTimeout(() => {
            sidebar.classList.add('invisible');
        }, 300);
    }
}