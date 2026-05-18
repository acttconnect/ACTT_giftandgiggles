document.addEventListener('DOMContentLoaded', () => {

    /* ================= MOBILE FILTER DRAWER ================= */
    const mobileFilterBtn = document.getElementById('mobileFilterBtn');
    const mobileDrawer = document.getElementById('mobileFilterDrawer');
    const mobileOverlay = document.getElementById('mobileFilterOverlay');
    const closeFilterBtn = document.getElementById('closeFilterDrawer');

  
    if (mobileFilterBtn && mobileDrawer && mobileOverlay) {
        mobileFilterBtn.addEventListener('click', () => {
            mobileDrawer.classList.remove('-translate-x-full');
            mobileOverlay.classList.remove('hidden');
        });

        closeFilterBtn?.addEventListener('click', closeMobileFilter);
        mobileOverlay.addEventListener('click', closeMobileFilter);
    }

    function closeMobileFilter() {
        if (mobileDrawer && mobileOverlay) {
            mobileDrawer.classList.add('-translate-x-full');
            mobileOverlay.classList.add('hidden');
        }
    }

    /* ================= CART SIDEBAR ================= */
    const cartBtn = document.getElementById('cartBtn');
    const cartSidebar = document.getElementById('cartSidebar');
    const closeCartBtn = document.getElementById('closeCart');


    if (cartBtn && cartSidebar && mobileOverlay) {
        cartBtn.addEventListener('click', () => {
            mobileOverlay.classList.remove('hidden');
            cartSidebar.classList.remove('translate-x-full');
            cartSidebar.classList.add('translate-x-0');
        });

        closeCartBtn?.addEventListener('click', closeCart);
      
    }

    function closeCart() {
        if (cartSidebar && mobileOverlay) {
            cartSidebar.classList.add('translate-x-full');
            cartSidebar.classList.remove('translate-x-0');
            mobileOverlay.classList.add('hidden');
        }
    }

    /* ================= BOTTOM NAV HIDE ON SCROLL ================= */
    const bottomNav = document.getElementById('bottomNav');
    let lastScroll = 0;

    if (bottomNav) { 
        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;

            if (currentScroll > lastScroll && currentScroll > 120) {
                bottomNav.style.transform = 'translateY(100%)';  
            } else {
                bottomNav.style.transform = 'translateY(0)';
            }
            lastScroll = currentScroll;
        });
    }

});