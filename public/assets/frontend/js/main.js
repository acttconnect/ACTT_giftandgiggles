
        // Page Navigation
    function showPage(pageId) {
        // Hide all pages
        document.querySelectorAll('.page-content').forEach(page => {
            page.classList.add('hidden');
        });

    // Show selected page
    document.getElementById(pageId).classList.remove('hidden');

            // Update active tab
            document.querySelectorAll('.tab-btn').forEach(tab => {
        tab.classList.remove('border-b-2', 'border-[#2F058C]', 'text-[#2F058C]');
    tab.classList.add('text-gray-600');
            });

    // Set active tab
    if (pageId === 'homePage') {
        document.getElementById('tabHome').classList.add('border-b-2', 'border-[#2F058C]', 'text-[#2F058C]');
            } else if (pageId === 'ordersPage') {
        document.getElementById('tabOrders').classList.add('border-b-2', 'border-[#2F058C]', 'text-[#2F058C]');
            } else if (pageId === 'vendorRegPage') {
        document.getElementById('tabVendorReg').classList.add('border-b-2', 'border-[#2F058C]', 'text-[#2F058C]');
            } else if (pageId === 'vendorDashboardPage') {
        document.getElementById('tabVendorDashboard').classList.add('border-b-2', 'border-[#2F058C]', 'text-[#2F058C]');
            } else if (pageId === 'createOrderPage') {
        document.getElementById('tabCreateOrder').classList.add('border-b-2', 'border-[#2F058C]', 'text-[#2F058C]');
            }
        }

        // Tab Click Events
        document.getElementById('tabHome').addEventListener('click', () => showPage('homePage'));
        document.getElementById('tabOrders').addEventListener('click', () => showPage('ordersPage'));
        document.getElementById('tabVendorReg').addEventListener('click', () => showPage('vendorRegPage'));
        document.getElementById('tabVendorDashboard').addEventListener('click', () => showPage('vendorDashboardPage'));
        document.getElementById('tabCreateOrder').addEventListener('click', () => showPage('createOrderPage'));

  

    // Form Validation for Vendor Registration
    document.querySelector('form').addEventListener('submit', function(e) {
        e.preventDefault();

    // Basic validation
    const requiredFields = this.querySelectorAll('[required]');
    let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
        field.classList.add('border-red-500');
    isValid = false;
                } else {
        field.classList.remove('border-red-500');
                }
            });

    if (isValid) {
        alert('Application submitted successfully! We will contact you within 24 hours.');
                // Here you would typically send data to server
            } else {
        alert('Please fill all required fields marked with *');
            }
        });

        // Remove error on input
        document.querySelectorAll('input, textarea, select').forEach(field => {
        field.addEventListener('input', function () {
            this.classList.remove('border-red-500');
        });
        });

    // Create Order Functionality
    function updateOrderTotal() {
            // This function would calculate order total
            const quantityInputs = document.querySelectorAll('input[type="number"]');
    let total = 0;
            
            quantityInputs.forEach(input => {
                const price = parseFloat(input.closest('tr').querySelector('td:nth-child(2)').textContent.replace('$', ''));
    const quantity = parseInt(input.value);
    const rowTotal = price * quantity;
    input.closest('tr').querySelector('td:nth-child(4)').textContent = '$' + rowTotal.toFixed(2);
    total += rowTotal;
            });

    // Update summary
    const subtotal = total;
    const shipping = 9.99;
    const tax = subtotal * 0.08;
    const finalTotal = subtotal + shipping + tax;

    document.querySelector('.order-summary .subtotal').textContent = '$' + subtotal.toFixed(2);
    document.querySelector('.order-summary .shipping').textContent = '$' + shipping.toFixed(2);
    document.querySelector('.order-summary .tax').textContent = '$' + tax.toFixed(2);
    document.querySelector('.order-summary .total').textContent = '$' + finalTotal.toFixed(2);
        }

        // Initialize order functionality
        document.querySelectorAll('input[type="number"]').forEach(input => {
        input.addEventListener('change', updateOrderTotal);
        });

        // Quantity buttons
        document.querySelectorAll('.quantity-btn').forEach(button => {
        button.addEventListener('click', function () {
            const input = this.parentElement.querySelector('input[type="number"]');
            if (this.textContent === '+') {
                input.value = parseInt(input.value) + 1;
            } else {
                if (input.value > 1) {
                    input.value = parseInt(input.value) - 1;
                }
            }
            updateOrderTotal();
        });
        });

    // Add to Cart Simulation
    function addToCart(productName, price) {
        alert(`${productName} added to cart for $${price}`);
        }

    // Quick View Product
    function quickView(productId) {
        alert(`Quick view for product ${productId}`);
        }
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('reviewContainer');
    const loadMoreBtn = document.getElementById('loadMoreBtn');
    const catFilter = document.getElementById('categoryFilter');
    const ratFilter = document.getElementById('ratingFilter');

    if (!container) return;

    function applyFilters() {
        const catVal = catFilter ? catFilter.value.toLowerCase() : 'all';
        const ratVal = ratFilter ? ratFilter.value : 'all';
        const items = container.querySelectorAll('.review-item');
        let visibleItems = [];

        items.forEach(item => {
            const itemCat = item.getAttribute('data-category');
            const itemRat = parseInt(item.getAttribute('data-rating'));

            const catMatch = (catVal === 'all' || itemCat === catVal);
            const ratMatch = (ratVal === 'all' || itemRat >= parseInt(ratVal));

            if (catMatch && ratMatch) {
                item.style.display = 'flex'; // Reset display to flex
                visibleItems.push(item);
            } else {
                item.style.display = 'none';
            }
        });

        // Load More logic based on filtered result
        visibleItems.forEach((item, index) => {
            if (index >= 10) {
                item.style.display = 'none';
                item.classList.add('hidden-item');
            } else {
                item.classList.remove('hidden-item');
            }
        });

        const loadMoreContainer = document.getElementById('loadMoreContainer');
        if (loadMoreContainer) {
            loadMoreContainer.style.display = (visibleItems.length > 10) ? 'block' : 'none';
        }
    }

    // Event Listeners
    if (catFilter) catFilter.addEventListener('change', applyFilters);
    if (ratFilter) ratFilter.addEventListener('change', applyFilters);

    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', function () {
            const hiddenInView = container.querySelectorAll('.review-item:not([style*="display: none"]).hidden-item');
            for (let i = 0; i < 10 && i < hiddenInView.length; i++) {
                hiddenInView[i].classList.remove('hidden-item');
                hiddenInView[i].style.display = 'flex';
            }
            if (container.querySelectorAll('.review-item:not([style*="display: none"]).hidden-item').length === 0) {
                document.getElementById('loadMoreContainer').style.display = 'none';
            }
        });
    }
});