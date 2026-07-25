/* ==========================================================================
   ATMIYA DESIGN WORLD - INTERACTIVE JAVASCRIPT & ANIMATIONS
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Initialize AOS Scroll Animation Library
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            offset: 100
        });
    }

    // 2. Scroll Progress Bar
    const progressBar = document.getElementById('scroll-progress');
    if (progressBar) {
        window.addEventListener('scroll', () => {
            const winScroll = document.documentElement.scrollTop || document.body.scrollTop;
            const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const scrolled = (winScroll / height) * 100;
            progressBar.style.width = scrolled + '%';
        });
    }

    // 3. GSAP Hero Text Animation
    if (typeof gsap !== 'undefined') {
        gsap.from(".hero-content h1", { duration: 1, y: 50, opacity: 0, ease: "power3.out", delay: 0.2 });
        gsap.from(".hero-content p", { duration: 1, y: 30, opacity: 0, ease: "power3.out", delay: 0.4 });
        gsap.from(".hero-content .hero-btns", { duration: 1, y: 20, opacity: 0, ease: "power3.out", delay: 0.6 });

        // Number Counters Animation
        const counters = document.querySelectorAll('.counter-number');
        counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            gsap.to(counter, {
                innerText: target,
                duration: 2.5,
                snap: { innerText: 1 },
                scrollTrigger: {
                    trigger: counter,
                    start: "top 85%"
                }
            });
        });
    }

    // 4. Initialize Swiper Carousels
    if (typeof Swiper !== 'undefined') {
        // Hero Slider
        new Swiper('.hero-swiper', {
            loop: true,
            autoplay: { delay: 5000, disableOnInteraction: false },
            effect: 'fade',
            fadeEffect: { crossFade: true },
            pagination: { el: '.swiper-pagination', clickable: true },
            navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' }
        });

        // Bestseller Products Carousel
        new Swiper('.products-swiper', {
            slidesPerView: 1,
            spaceBetween: 20,
            loop: false,
            pagination: { el: '.products-swiper-pagination', clickable: true },
            breakpoints: {
                576: { slidesPerView: 2 },
                992: { slidesPerView: 3 },
                1200: { slidesPerView: 4 }
            }
        });

        // Testimonials Swiper
        new Swiper('.testimonial-swiper', {
            slidesPerView: 1,
            spaceBetween: 30,
            loop: true,
            autoplay: { delay: 4000 },
            breakpoints: {
                768: { slidesPerView: 2 }
            }
        });
    }

    // 5. AJAX Live Search Autocomplete
    const searchInput = document.getElementById('live-search-input');
    const searchResults = document.getElementById('live-search-results');

    if (searchInput && searchResults) {
        let debounceTimer;
        searchInput.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            const query = this.value.trim();
            if (query.length < 2) {
                searchResults.innerHTML = '';
                searchResults.style.display = 'none';
                return;
            }

            debounceTimer = setTimeout(() => {
                fetch(`shop.php?ajax_search=1&query=${encodeURIComponent(query)}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.length > 0) {
                            let html = '<div class="list-group shadow-lg rounded-3 overflow-hidden">';
                            data.forEach(item => {
                                html += `
                                    <a href="product.php?slug=${item.slug}" class="list-group-item list-group-item-action d-flex align-items-center gap-3 p-3">
                                        <img src="uploads/products/${item.image}" alt="${item.title}" style="width:50px; height:50px; object-fit:cover;" class="rounded">
                                        <div>
                                            <h6 class="mb-0 text-dark fw-bold">${item.title}</h6>
                                            <span class="text-primary fw-bold">₹ ${item.price}</span>
                                        </div>
                                    </a>`;
                            });
                            html += '</div>';
                            searchResults.innerHTML = html;
                            searchResults.style.display = 'block';
                        } else {
                            searchResults.innerHTML = '<div class="p-3 bg-white text-muted text-center rounded">No gifts found matching your search.</div>';
                            searchResults.style.display = 'block';
                        }
                    });
            }, 300);
        });
    }

    // 6. Global AJAX Add to Cart
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('.btn-add-cart');
        if (btn) {
            e.preventDefault();
            const productId = btn.getAttribute('data-product-id');
            const qtyInput = document.getElementById('product-qty');
            const qty = qtyInput ? qtyInput.value : 1;
            const customTextInput = document.getElementById('custom-text-input');
            const customText = customTextInput ? customTextInput.value : '';
            const customFileInput = document.getElementById('custom-file-input');

            const formData = new FormData();
            formData.append('action', 'add');
            formData.append('product_id', productId);
            formData.append('quantity', qty);
            formData.append('custom_text', customText);

            if (customFileInput && customFileInput.files.length > 0) {
                formData.append('custom_image', customFileInput.files[0]);
            }

            fetch('cart.php', {
                method: 'POST',
                body: formData
            })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        showToast('success', data.message);
                        updateCartBadge(data.cart_count);
                    } else {
                        showToast('warning', data.message);
                    }
                });
        }
    });

    // 7. Global AJAX Wishlist Toggle
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('.btn-toggle-wishlist');
        if (btn) {
            e.preventDefault();
            const productId = btn.getAttribute('data-product-id');

            fetch('wishlist.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `action=toggle&product_id=${productId}`
            })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'added') {
                        btn.classList.add('active');
                        showToast('success', 'Added to your Wishlist!');
                        updateWishlistBadge(data.wishlist_count);
                    } else if (data.status === 'removed') {
                        btn.classList.remove('active');
                        showToast('info', 'Removed from your Wishlist.');
                        updateWishlistBadge(data.wishlist_count);
                    } else if (data.status === 'login_required') {
                        showToast('warning', 'Please log in to save items to your wishlist.');
                    }
                });
        }
    });

    // Toast Generator
    window.showToast = function (type, message) {
        let container = document.querySelector('.toast-container');
        if (!container) {
            container = document.createElement('div');
            container.className = 'toast-container';
            document.body.appendChild(container);
        }

        const toast = document.createElement('div');
        toast.className = `adw-toast border-${type}`;
        const icon = type === 'success' ? 'fa-check-circle text-success' : 'fa-info-circle text-info';
        toast.innerHTML = `<i class="fas ${icon} fa-lg"></i> <span class="fw-medium">${message}</span>`;
        container.appendChild(toast);

        setTimeout(() => {
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    };

    function updateCartBadge(count) {
        const badge = document.querySelector('.cart-badge-count');
        if (badge) badge.innerText = count;
    }

    function updateWishlistBadge(count) {
        const badge = document.querySelector('.wishlist-badge-count');
        if (badge) badge.innerText = count;
    }
});
