/* =========================================================
   UI COMPONENTS (components.js)
========================================================= */

function initMobileNavigation() {
    const menuBtn = document.querySelector(".menu-btn");
    const navLinks = document.querySelector(".nav-links");
    const menuOverlay = document.querySelector(".menu-overlay");
    const closeBtn = document.querySelector(".nav-close-btn");

    if (navLinks) {
        const closeMenu = () => {
            navLinks.classList.remove("active");
            if (menuOverlay) menuOverlay.classList.remove("active");
            if (menuBtn) menuBtn.classList.remove("active");
            document.body.style.overflow = '';
        };

        if (menuBtn) {
            menuBtn.addEventListener("click", (e) => {
                e.stopPropagation();
                const isActive = navLinks.classList.toggle("active");
                if (menuOverlay) menuOverlay.classList.toggle("active", isActive);
                menuBtn.classList.toggle("active", isActive);
                document.body.style.overflow = isActive ? 'hidden' : '';
            });
        }

        if (closeBtn) {
            closeBtn.addEventListener("click", (e) => {
                e.stopPropagation();
                closeMenu();
            });
        }

        if (menuOverlay) {
            menuOverlay.addEventListener("click", closeMenu);
        }

        navLinks.querySelectorAll("a:not(.dropdown-toggle)").forEach((link) => {
            link.addEventListener("click", closeMenu);
        });

        // Close on ESC key
        document.addEventListener("keydown", (e) => {
            if (e.key === "Escape" && navLinks.classList.contains("active")) {
                closeMenu();
            }
        });
    }
}

function initDropdowns() {
    const megaMenuItems = document.querySelectorAll('.has-mega-menu');
    
    megaMenuItems.forEach(item => {
        let hoverTimer = null;
        const toggle = item.querySelector('.dropdown-toggle');

        // Desktop: Graceful hover with intent timeout so diagonal mouse movements don't close the dropdown
        item.addEventListener('mouseenter', () => {
            if (window.innerWidth > 991) {
                if (hoverTimer) clearTimeout(hoverTimer);
                item.classList.add('hover-open');
            }
        });

        item.addEventListener('mouseleave', () => {
            if (window.innerWidth > 991) {
                hoverTimer = setTimeout(() => {
                    item.classList.remove('hover-open');
                }, 220); // 220ms grace period so moving cursor to dropdown links never drops the menu
            }
        });

        // Mobile: tap to toggle accordion
        if (toggle) {
            toggle.addEventListener('click', (e) => {
                if (window.innerWidth <= 991) {
                    e.preventDefault();
                    item.classList.toggle('active');
                }
            });
        }
    });
}

function initAccordions() {
    const faqItems = document.querySelectorAll('.pu-faq-item');
    if (faqItems.length > 0) {
        faqItems.forEach(item => {
            const question = item.querySelector('.pu-faq-question-wrap');
            if (question) {
                question.addEventListener('click', () => {
                    item.classList.toggle('active');
                });
            }
        });
    }
}

function initNavigationTicker() {
    const tickerContent = document.querySelector(".ticker-content");

    if (tickerContent) {
        tickerContent.style.textOverflow = 'clip';
        
        // Clone content for seamless looping
        const contentHtml = tickerContent.innerHTML;
        tickerContent.innerHTML = `
            <div class="ticker-scroll-wrapper" style="display: flex; width: max-content;">
                <div class="ticker-scroll-item" style="padding-right: 50px; white-space: nowrap;">${contentHtml}</div>
                <div class="ticker-scroll-item" style="padding-right: 50px; white-space: nowrap;">${contentHtml}</div>
            </div>`;
        
        const wrapper = tickerContent.querySelector('.ticker-scroll-wrapper');
        let scrollPos = 0;
        let isHovered = false;

        function animate() {
            if (!isHovered) {
                scrollPos += 0.4; // Slower speed of scroll
                const itemWidth = wrapper.children[0].offsetWidth;
                if (scrollPos >= itemWidth) {
                    scrollPos -= itemWidth;
                }
                wrapper.style.transform = `translateX(-${scrollPos}px)`;
            }
            requestAnimationFrame(animate);
        }
        
        requestAnimationFrame(animate);
        
        tickerContent.addEventListener('mouseenter', () => isHovered = true);
        tickerContent.addEventListener('mouseleave', () => isHovered = false);
    }
}

// Ensure global accessibility for main.js initialization
window.VyasaComponents = {
    initMobileNavigation,
    initDropdowns,
    initAccordions,
    initNavigationTicker,
    initFaqFilters,
    initNewsletter
};

function initFaqFilters() {
    const filterBtns = document.querySelectorAll('.faq-filter-btn');
    const sections = document.querySelectorAll('section.faq-section');

    if (filterBtns.length > 0 && sections.length > 0) {
        // Initially show only the section matching the active button, or the first one
        let activeBtn = document.querySelector('.faq-filter-btn.active') || filterBtns[0];
        let initialTargetId = activeBtn.getAttribute('href').substring(1);
        
        filterBtns.forEach(b => b.classList.remove('active'));
        activeBtn.classList.add('active');

        sections.forEach(sec => {
            if (sec.id === initialTargetId) {
                sec.style.display = 'block';
            } else {
                sec.style.display = 'none';
            }
        });

        filterBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                
                filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                const targetId = btn.getAttribute('href').substring(1);

                sections.forEach(sec => {
                    if (sec.id === targetId) {
                        sec.style.display = 'block';
                        sec.style.animation = 'fadeIn 0.4s ease-in-out';
                    } else {
                        sec.style.display = 'none';
                        sec.style.animation = ''; // reset
                    }
                });
            });
        });
    }
}

function initNewsletter() {
    const newsletterForms = document.querySelectorAll('.footer-subscribe-form');
    
    if (newsletterForms.length > 0) {
        newsletterForms.forEach(form => {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                
                const input = form.querySelector('input[type="email"]');
                const btn = form.querySelector('button[type="submit"]');
                const originalBtnContent = btn.innerHTML;
                
                if (input && input.value.trim() !== '') {
                    // Visual feedback
                    btn.innerHTML = 'Subscribed! <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>';
                    btn.style.backgroundColor = '#10b981'; // Success green
                    
                    // Reset after 3 seconds
                    setTimeout(() => {
                        input.value = '';
                        btn.innerHTML = originalBtnContent;
                        btn.style.backgroundColor = ''; // Reset to default
                    }, 3000);
                }
            });
        });
    }
}
