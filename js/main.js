/* =========================================================
   MAIN APPLICATION LOGIC (main.js)
========================================================= */

function initRevealAnimations() {
    // Check for reduced motion
    const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    if (prefersReducedMotion) {
        document.documentElement.classList.add("reduce-motion");
        return;
    }

    // Prepare Sections (Reveal Up)
    const revealSections = document.querySelectorAll(`
        section:not([class*="hero"]),
        .legacy-section, .features-section, .achievements-section, .milestones-section,
        .showcase-section, .resources-section, .alumni-section, .insights-section,
        .admissions-process-section, .campus-experience-section, .educators-section,
        .leadership-section, .academic-framework-section, .cohorts-section,
        .pedagogy-section, .care-section, .infra-section, .cocurricular-section,
        .campus-life-section, .admissions-section, .faq-section
    `);
    
    if (revealSections.length > 0) {
        revealSections.forEach((section) => {
            section.classList.add("reveal", "reveal-up", "reveal-section");
        });
    }

    // Directional Reveals (Left)
    const revealLeftElements = document.querySelectorAll(`
        .v-timeline-item.left, .about-leadership-grid:not(.reverse) .leadership-image,
        .about-leadership-grid.reverse .leadership-content, .sr-image, .af-left-col,
        .pedagogy-quote-col, .admissions-cta-card, .gallery-img-large,
        .pu-stream-content > div:first-child, .pu-coaching-blue-card,
        .pu-stats-blue-card, .pu-admissions-guidelines
    `);

    if (revealLeftElements.length > 0) {
        revealLeftElements.forEach((element) => {
            element.classList.add("reveal", "reveal-left", "reveal-timeline");
        });
    }

    // Directional Reveals (Right)
    const revealRightElements = document.querySelectorAll(`
        .v-timeline-item.right, .about-leadership-grid:not(.reverse) .leadership-content,
        .about-leadership-grid.reverse .leadership-image, .sr-content, .af-right-col,
        .pedagogy-cards-col, .admissions-steps, .gallery-img-medium,
        .pu-stream-content > div:last-child, .pu-coaching-light-card,
        .pu-board-toppers-wrapper
    `);

    if (revealRightElements.length > 0) {
        revealRightElements.forEach((element) => {
            element.classList.add("reveal", "reveal-right", "reveal-timeline");
        });
    }

    // Section Headers (Reveal Up)
    const sectionHeaders = document.querySelectorAll(`
        .legacy-content, .features-header, .achievements-header, .showcase-header,
        .resources-header, .alumni-header, .af-header, .cohorts-header,
        .leadership-header, .pedagogy-header-split, .care-header-split,
        .infra-header-split, .cocurricular-header-split, .campus-header-split,
        .admissions-header-split, .faq-header-split, .pu-section-header, .pu-cta-card
    `);

    if (sectionHeaders.length > 0) {
        sectionHeaders.forEach((header) => {
            header.classList.add("reveal", "reveal-up", "reveal-heading");
        });
    }

    // Staggered Cards (Reveal Up with delays)
    const staggerGroups = document.querySelectorAll(`
        .cards-container, .features-gallery, .achievements-grid, .showcase-grid,
        .alumni-grid, .insights-grid, .leadership-grid, .programs-grid,
        .facilities-grid, .values-grid, .pillars-grid, .team-grid,
        .advisory-grid, .awards-grid, .advantage-grid, .vm-grid,
        .careers-list, .contact-info, .chronology-timeline, .af-left-col,
        .cohorts-grid, .care-grid, .infra-grid, .cocurricular-grid,
        .faq-list, .admissions-steps, .pu-faculty-grid, .pu-labs-grid,
        .pu-placement-grid, .pu-faq-list, .pu-admissions-steps,
        .pu-board-topper-grid, .pu-topper-grid,
        .results-cards-grid, .mun-cards-grid, .coaching-cards-grid
    `);

    if (staggerGroups.length > 0) {
        staggerGroups.forEach((group) => {
            const cards = group.querySelectorAll(`
                .pillar-card, .team-card, .advantage-card, .c-item, .job-card,
                .vm-card, .info-block, .card, .feature-card, .achievement-card,
                .af-card, .cohort-card, .leader-card, .care-card, .infra-card,
                .cocurricular-card, .gallery-img-small, .step-card, .faq-item,
                .pu-faculty-card, .pu-lab-card, .pu-placement-card, .pu-faq-item,
                .pu-step-card, .pu-board-topper-card, .pu-topper-card
            `);

            const elementsToStagger = cards.length > 0 ? cards : group.children;

            Array.from(elementsToStagger).forEach((card, index) => {
                if (!card.classList.contains("reveal-left") && !card.classList.contains("reveal-right")) {
                    card.classList.add("reveal", "reveal-up", "reveal-card");
                }
                const delay = Math.min(index * 250, 1000);
                card.style.setProperty("--reveal-delay", `${delay}ms`);
            });
        });
    }

    // Initialize Intersection Observer
    const revealElements = document.querySelectorAll(".reveal");
    if (revealElements.length === 0) return;

    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add("active");
            } else {
                if (entry.boundingClientRect.top > 0) {
                    entry.target.classList.remove("active");
                }
            }
        });
    }, {
        threshold: 0.12,
        rootMargin: "0px 0px -60px 0px"
    });

    revealElements.forEach((element) => {
        revealObserver.observe(element);
    });
}

// ---------------------------------------------------------
// Application Initialization
// ---------------------------------------------------------
document.addEventListener("DOMContentLoaded", () => {
    // Initialize components if available
    if (window.VyasaComponents) {
        window.VyasaComponents.initMobileNavigation();
        window.VyasaComponents.initDropdowns();
        window.VyasaComponents.initAccordions();
        window.VyasaComponents.initNavigationTicker();
        if (window.VyasaComponents.initFaqFilters) {
            window.VyasaComponents.initFaqFilters();
        }
        if (window.VyasaComponents.initNewsletter) {
            window.VyasaComponents.initNewsletter();
        }
    }

    // Initialize core animations
    initRevealAnimations();

    // Sticky Navbar Logic (Smart Sticky - show only on scroll up)
    let lastScrollY = window.scrollY || 0;
    
    window.addEventListener('scroll', () => {
        const currentScrollY = window.scrollY;
        const navbars = document.querySelectorAll('.navbar');
        
        navbars.forEach(navbar => {
            if (currentScrollY > 150) {
                // Scrolling Down -> Hide Navbar
                if (currentScrollY > lastScrollY) {
                    navbar.classList.remove('sticky');
                } 
                // Scrolling Up -> Show Navbar
                else {
                    navbar.classList.add('sticky');
                }
            } else {
                // At the top -> Remove sticky to revert to normal inline navbar
                navbar.classList.remove('sticky');
            }
        });
        
        lastScrollY = currentScrollY;
    });

    // Initialize Enquiry Popup
    initEnquiryPopup();
    
    // Initialize Campus Visit Popup
    initCampusVisitPopup();
    
    // Initialize Resume / CV Upload Popup
    initResumePopup();
    
    // Initialize Download Toast
    initDownloadToast();
    
    // Initialize Newsletter Filters & Real-Time Search
    initNewsletterFilterAndSearch();

    // Initialize Circulars / Notice Board Filters
    initNoticeBoardFilter();
    
    // Initialize Global Form Success Modal
    initGlobalFormSuccess();
    
    // Initialize EmailJS
    initEmailJS();
});

function initEmailJS() {
    const script = document.createElement('script');
    script.src = 'https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js';
    script.type = 'text/javascript';
    script.onload = function() {
        emailjs.init({
            publicKey: "knUMKXBtOMdBph3Za", // REPLACE WITH YOUR PUBLIC KEY
        });
    };
    document.head.appendChild(script);
}

function initEnquiryPopup() {
    // 1. Create popup HTML dynamically with Option 1: Vyasa Heritage Light Theme
    const popupHTML = `
    <div class="enquiry-modal-overlay" id="enquiryModal">
        <div class="enquiry-modal enquiry-interactive-modal" style="max-width: 580px; padding: 24px 30px 26px; border-radius: 20px; background: #ffffff !important; box-shadow: 0 25px 65px rgba(11, 58, 98, 0.18), 0 10px 25px rgba(0, 0, 0, 0.08); border: 1px solid #e2e8f0; color: #0f172a !important; position: relative; max-height: 92vh; overflow-y: auto; overflow-x: hidden;">
            
            <!-- Brand Top Accent Line -->
            <div style="position: absolute; top: 0; left: 0; width: 100%; height: 5px; background: linear-gradient(90deg, #ea3636, #fca311, #0b3a62);"></div>

            <button class="enquiry-close-btn" id="enquiryCloseBtn" aria-label="Close modal" style="position: absolute; top: 22px; right: 22px; width: 34px; height: 34px; border-radius: 50%; background: #f1f5f9; border: 1px solid #e2e8f0; color: #475569; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s ease;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
            
            <div id="enquiryFormContainer">
                <div class="enquiry-status" style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
                    <span class="enquiry-status-dot" style="width: 8px; height: 8px; background: #d97706; border-radius: 50%; box-shadow: 0 0 6px rgba(217, 119, 6, 0.5);"></span>
                    <span class="enquiry-status-text" style="font-size: 11px; font-weight: 700; color: #b45309; letter-spacing: 1.2px; text-transform: uppercase;">ONLINE ADMISSIONS DESK</span>
                </div>
                
                <h2 class="enquiry-title" style="font-size: 28px; font-weight: 700; margin-bottom: 4px; color: #0b3a62 !important; font-family: 'Gupter', serif;">Make an Enquiry</h2>
                <p class="enquiry-desc" style="font-size: 13.5px; color: #475569; line-height: 1.5; margin-bottom: 16px;">
                    Submit your details below. Our admissions concierge will reach out to guide your family.
                </p>
                
                <form class="enquiry-form" id="enquiryModalForm" style="display: flex; flex-direction: column; gap: 12px;">
                    <div style="display:none !important; opacity:0; position:absolute; left:-9999px;"><input type="text" name="website_url" tabindex="-1" autocomplete="off"></div>
                    <div class="enquiry-form-group">
                        <label class="enquiry-label" style="font-size: 11px; font-weight: 700; color: #1e293b; letter-spacing: 0.5px;">FULL NAME <span style="color:#ea3636;">*</span></label>
                        <input type="text" name="FullName" class="enquiry-input" placeholder="e.g. Dr. Rajesh Kumar" required style="padding: 10px 14px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; color: #0f172a; font-size: 14px;">
                    </div>
                    
                    <div class="enquiry-form-row" style="display: flex; gap: 12px;">
                        <div class="enquiry-form-group" style="flex: 1;">
                            <label class="enquiry-label" style="font-size: 11px; font-weight: 700; color: #1e293b; letter-spacing: 0.5px;">EMAIL ADDRESS <span style="color:#ea3636;">*</span></label>
                            <input type="email" name="EmailAddress" class="enquiry-input" placeholder="parent@example.com" required style="padding: 10px 14px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; color: #0f172a; font-size: 14px;">
                        </div>
                        <div class="enquiry-form-group" style="flex: 1;">
                            <label class="enquiry-label" style="font-size: 11px; font-weight: 700; color: #1e293b; letter-spacing: 0.5px;">PHONE NUMBER <span style="color:#ea3636;">*</span></label>
                            <input type="tel" name="PhoneNumber" class="enquiry-input" placeholder="+91 98765 43210" required style="padding: 10px 14px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; color: #0f172a; font-size: 14px;">
                        </div>
                    </div>
                    
                    <!-- Subject Selection with Interactive Chips -->
                    <div class="enquiry-form-group">
                        <label class="enquiry-label" style="font-size: 11px; font-weight: 700; color: #1e293b; letter-spacing: 0.5px; margin-bottom: 4px;">SUBJECT OF ENQUIRY <span style="color:#ea3636;">*</span></label>
                        
                        <!-- Quick Subject Chips -->
                        <div class="enquiry-subject-chips" id="enquirySubjectChips" style="display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 8px;">
                            <button type="button" class="enquiry-chip active" data-val="Admissions (Academic Year 2026-27)">Admissions 2026-27</button>
                            <button type="button" class="enquiry-chip" data-val="Campus Tour & Facilities">Campus Tour</button>
                            <button type="button" class="enquiry-chip" data-val="Curriculum & Pedagogy">Curriculum</button>
                            <button type="button" class="enquiry-chip" data-val="Fee Structure & Transport">Fees & Transport</button>
                            <button type="button" class="enquiry-chip" data-val="General Enquiry">General</button>
                        </div>

                        <select name="Subject" id="enquirySubjectSelect" class="enquiry-select" required style="padding: 10px 14px; background-color: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; color: #0f172a; font-size: 13.5px;">
                            <option value="Admissions (Academic Year 2026-27)">Admissions (Academic Year 2026-27)</option>
                            <option value="Campus Tour & Facilities">Campus Tour & Facilities</option>
                            <option value="Curriculum & Pedagogy">Curriculum & Pedagogy</option>
                            <option value="Fee Structure & Transport">Fee Structure & Transport</option>
                            <option value="General Enquiry">General Enquiry</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    
                    <div class="enquiry-form-group">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                            <label class="enquiry-label" style="font-size: 11px; font-weight: 700; color: #1e293b; letter-spacing: 0.5px;">YOUR MESSAGE <span style="color:#ea3636;">*</span></label>
                            <span id="enquiryCharCount" style="font-size: 11px; color: #64748b; font-weight: 500;">0 / 500 chars</span>
                        </div>
                        <textarea name="Message" id="enquiryMessageInput" class="enquiry-textarea" placeholder="Tell us about your child's current grade, academic goals, or any specific queries..." required maxlength="500" style="padding: 10px 14px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; color: #0f172a; font-size: 13.5px; min-height: 80px; resize: vertical; line-height: 1.5;"></textarea>
                    </div>
                    
                    <button type="submit" id="enquirySubmitBtn" class="enquiry-submit-btn" style="background: linear-gradient(135deg, #ea3636, #d12f2f); color: #ffffff; border: none; padding: 13px 24px; border-radius: 10px; font-size: 14.5px; font-weight: 600; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 4px 14px rgba(234, 54, 54, 0.3); transition: all 0.25s ease;">
                        <span>Submit Enquiry</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </button>
                </form>
                
                <p class="enquiry-legal" style="font-size: 11px; color: #94a3b8; margin-top: 10px; text-align: center; line-height: 1.4;">
                    By submitting, you agree to receive official correspondence regarding the admissions timeline.
                </p>
            </div>
            
            <!-- Success Container -->
            <div id="enquirySuccessContainer" style="display: none; text-align: center; padding: 36px 16px;">
                <div style="width: 64px; height: 64px; border-radius: 50%; background: #ecfdf5; border: 2px solid #bbf7d0; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; color: #16a34a;">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                </div>
                <h2 style="font-size: 26px; font-weight: 700; color: #0b3a62; margin-bottom: 8px; font-family: 'Gupter', serif;">Thank You for Your Enquiry!</h2>
                <p style="font-size: 14px; color: #475569; line-height: 1.6; max-width: 440px; margin: 0 auto 24px;">Our admissions concierge team has received your information and will contact you within 24 hours.</p>
                <button type="button" class="close-enquiry-success-btn" style="padding: 11px 32px; border-radius: 10px; background: #0b3a62; color: #ffffff; font-weight: 600; border: none; cursor: pointer; font-size: 14px; box-shadow: 0 4px 12px rgba(11, 58, 98, 0.25); transition: all 0.2s ease;">Done</button>
            </div>
        </div>
    </div>
    
    <style>
    /* Scoped Option 1: Vyasa Heritage Light for Enquiry Modal */
    .enquiry-interactive-modal {
        background-color: #ffffff !important;
        color: #0f172a !important;
        scrollbar-width: thin !important;
        scrollbar-color: #cbd5e1 transparent !important;
    }
    .enquiry-interactive-modal::-webkit-scrollbar {
        display: block !important;
        width: 6px;
    }
    .enquiry-interactive-modal::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 999px;
    }
    .enquiry-interactive-modal .enquiry-title {
        color: #0b3a62 !important;
    }
    .enquiry-interactive-modal .enquiry-desc {
        color: #475569 !important;
    }
    .enquiry-interactive-modal .enquiry-label {
        color: #1e293b !important;
        font-weight: 700 !important;
    }
    .enquiry-interactive-modal .enquiry-input,
    .enquiry-interactive-modal .enquiry-select,
    .enquiry-interactive-modal .enquiry-textarea {
        background-color: #f8fafc !important;
        border: 1px solid #cbd5e1 !important;
        color: #0f172a !important;
    }
    .enquiry-interactive-modal .enquiry-select {
        background-image: url('data:image/svg+xml;utf8,<svg fill="%230b3a62" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><path d="M7 10l5 5 5-5z"/><path d="M0 0h24v24H0z" fill="none"/></svg>') !important;
    }
    .enquiry-interactive-modal .enquiry-close-btn:hover {
        background-color: #e2e8f0 !important;
        color: #0f172a !important;
    }
    .enquiry-interactive-modal .enquiry-chip {
        padding: 5px 12px;
        font-size: 11px;
        font-weight: 500;
        border-radius: 14px;
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        color: #475569;
        cursor: pointer;
        transition: all 0.2s ease;
        font-family: 'Poppins', sans-serif;
    }
    .enquiry-interactive-modal .enquiry-chip:hover {
        background: #e2e8f0;
        color: #0f172a;
        border-color: #94a3b8;
    }
    .enquiry-interactive-modal .enquiry-chip.active {
        background: #0b3a62 !important;
        border-color: #0b3a62 !important;
        color: #ffffff !important;
        font-weight: 600;
        box-shadow: 0 3px 10px rgba(11, 58, 98, 0.25);
    }
    .enquiry-interactive-modal .enquiry-input:focus,
    .enquiry-interactive-modal .enquiry-select:focus,
    .enquiry-interactive-modal .enquiry-textarea:focus {
        border-color: #0b3a62 !important;
        box-shadow: 0 0 0 3px rgba(11, 58, 98, 0.12) !important;
        background-color: #ffffff !important;
    }
    .enquiry-interactive-modal #enquirySubmitBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 28px rgba(234, 54, 54, 0.45) !important;
    }
    </style>
    `;

    document.body.insertAdjacentHTML('beforeend', popupHTML);

    const modal = document.getElementById('enquiryModal');
    const closeBtn = document.getElementById('enquiryCloseBtn');
    const formContainer = document.getElementById('enquiryFormContainer');
    const successContainer = document.getElementById('enquirySuccessContainer');
    const form = document.getElementById('enquiryModalForm');
    const closeSuccessBtn = modal.querySelector('.close-enquiry-success-btn');
    const subjectSelect = document.getElementById('enquirySubjectSelect');
    const subjectChipsContainer = document.getElementById('enquirySubjectChips');
    const messageInput = document.getElementById('enquiryMessageInput');
    const charCount = document.getElementById('enquiryCharCount');
    
    // Attach click listener with global event delegation for all Apply & Enquiry triggers
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('a, button');
        if (!btn) return;
        if (btn.closest('#enquiryModal') || btn.closest('#visitModal') || btn.closest('#resumeModal') || btn.classList.contains('job-apply-btn') || btn.closest('.job-card') || btn.type === 'submit') return;

        const txt = btn.textContent.trim().toLowerCase().replace(/[→➔➜\s]+/g, ' ').trim();
        const hasEnquiryClass = btn.classList.contains('open-enquiry-modal') || 
                               btn.classList.contains('btn-apply-online') || 
                               btn.classList.contains('pu-apply-btn');
        const href = btn.getAttribute('href') || '';
        const isEnquiryHash = href === '#enquiry' || href === '#apply';

        const isApply = hasEnquiryClass || isEnquiryHash ||
                        txt === 'apply online' ||
                        txt === 'apply online now' ||
                        txt === 'apply now' ||
                        txt === 'make an enquiry' ||
                        txt === 'enquire now' ||
                        txt === 'apply for admission';

        if (isApply) {
            e.preventDefault();
            formContainer.style.display = 'block';
            successContainer.style.display = 'none';
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
    });

    // Close logic
    const closeModal = () => {
        modal.classList.remove('active');
        document.body.style.overflow = '';
    };

    closeBtn.addEventListener('click', closeModal);
    if (closeSuccessBtn) {
        closeSuccessBtn.addEventListener('click', () => {
            closeModal();
            form.reset();
        });
    }
    
    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            closeModal();
        }
    });

    // Interactive Chips Sync with Select
    if (subjectChipsContainer && subjectSelect) {
        subjectChipsContainer.addEventListener('click', (e) => {
            const chip = e.target.closest('.enquiry-chip');
            if (!chip) return;
            e.preventDefault();

            subjectChipsContainer.querySelectorAll('.enquiry-chip').forEach(c => c.classList.remove('active'));
            chip.classList.add('active');

            const val = chip.getAttribute('data-val');
            subjectSelect.value = val;
        });

        subjectSelect.addEventListener('change', () => {
            const currentVal = subjectSelect.value;
            let matched = false;
            subjectChipsContainer.querySelectorAll('.enquiry-chip').forEach(chip => {
                if (chip.getAttribute('data-val') === currentVal) {
                    chip.classList.add('active');
                    matched = true;
                } else {
                    chip.classList.remove('active');
                }
            });
            if (!matched) {
                subjectChipsContainer.querySelectorAll('.enquiry-chip').forEach(c => c.classList.remove('active'));
            }
        });
    }

    // Message Character Counter
    if (messageInput && charCount) {
        messageInput.addEventListener('input', () => {
            const count = messageInput.value.length;
            charCount.textContent = count + ' / 500 chars';
            if (count >= 480) {
                charCount.style.color = '#ea3636';
            } else if (count >= 350) {
                charCount.style.color = '#d97706';
            } else {
                charCount.style.color = '#64748b';
            }
        });
    }

    // Form submission
    if (form) {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            
            const submitBtn = document.getElementById('enquirySubmitBtn');
            const originalContent = submitBtn.innerHTML;
            submitBtn.innerHTML = `<span>Submitting...</span>`;
            submitBtn.disabled = true;

            if (typeof emailjs !== 'undefined') {
                emailjs.sendForm('service_8abb7g4', 'template_cwyd22j', form)
                    .then(() => {
                        submitBtn.innerHTML = originalContent;
                        submitBtn.disabled = false;
                        formContainer.style.display = 'none';
                        successContainer.style.display = 'block';
                    }, (error) => {
                        submitBtn.innerHTML = originalContent;
                        submitBtn.disabled = false;
                        alert('FAILED... ' + JSON.stringify(error));
                    });
            } else {
                setTimeout(() => {
                    submitBtn.innerHTML = originalContent;
                    submitBtn.disabled = false;
                    formContainer.style.display = 'none';
                    successContainer.style.display = 'block';
                }, 400);
            }
        });
    }
}

function initCampusVisitPopup() {
    // 1. Create popup HTML dynamically with Option 1: Vyasa Heritage Light Theme
    const popupHTML = `
    <div class="enquiry-modal-overlay" id="visitModal">
        <div class="enquiry-modal visit-interactive-modal" id="visitModalContent" style="max-width: 600px; padding: 24px 30px 26px; border-radius: 20px; background: #ffffff !important; box-shadow: 0 25px 65px rgba(11, 58, 98, 0.18), 0 10px 25px rgba(0, 0, 0, 0.08); border: 1px solid #e2e8f0; color: #0f172a !important; position: relative; max-height: 92vh; overflow-y: auto; overflow-x: hidden;">
            
            <!-- Brand Top Accent Line -->
            <div style="position: absolute; top: 0; left: 0; width: 100%; height: 5px; background: linear-gradient(90deg, #ea3636, #fca311, #0b3a62);"></div>

            <button class="enquiry-close-btn" id="visitCloseBtn" aria-label="Close modal" style="position: absolute; top: 22px; right: 22px; width: 34px; height: 34px; border-radius: 50%; background: #f1f5f9; border: 1px solid #e2e8f0; color: #475569; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s ease;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
            
            <div id="visitFormContainer">
                <div class="enquiry-status" style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
                    <span class="enquiry-status-dot" style="width: 8px; height: 8px; background: #d97706; border-radius: 50%; box-shadow: 0 0 6px rgba(217, 119, 6, 0.5);"></span>
                    <span class="enquiry-status-text" style="font-size: 11px; font-weight: 700; color: #b45309; letter-spacing: 1.2px; text-transform: uppercase;">ADMISSIONS &middot; CAMPUS TOURS</span>
                </div>
                
                <h2 class="enquiry-title" style="font-size: 28px; font-weight: 700; margin-bottom: 4px; color: #0b3a62 !important; font-family: 'Gupter', serif;">Book a Campus Visit</h2>
                <p class="enquiry-desc" style="font-size: 13.5px; color: #475569; line-height: 1.5; margin-bottom: 16px;">
                    Experience our campus firsthand. Fill out the details below to schedule your personalized guided tour.
                </p>
                
                <form class="enquiry-form" id="visitForm" style="display: flex; flex-direction: column; gap: 12px;">
                    <div class="enquiry-form-row" style="display: flex; gap: 12px;">
                        <div class="enquiry-form-group" style="flex: 1;">
                            <label class="enquiry-label" style="font-size: 11px; font-weight: 700; color: #1e293b; letter-spacing: 0.5px;">FIRST NAME <span style="color:#ea3636;">*</span></label>
                            <input type="text" name="FirstName" class="enquiry-input" placeholder="e.g. Ramesh" required style="padding: 10px 14px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; color: #0f172a; font-size: 14px;">
                        </div>
                        <div class="enquiry-form-group" style="flex: 1;">
                            <label class="enquiry-label" style="font-size: 11px; font-weight: 700; color: #1e293b; letter-spacing: 0.5px;">LAST NAME <span style="color:#ea3636;">*</span></label>
                            <input type="text" name="LastName" class="enquiry-input" placeholder="e.g. Sharma" required style="padding: 10px 14px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; color: #0f172a; font-size: 14px;">
                        </div>
                    </div>
                    
                    <div class="enquiry-form-row" style="display: flex; gap: 12px;">
                        <div class="enquiry-form-group" style="flex: 1;">
                            <label class="enquiry-label" style="font-size: 11px; font-weight: 700; color: #1e293b; letter-spacing: 0.5px;">EMAIL ADDRESS <span style="color:#ea3636;">*</span></label>
                            <input type="email" name="EmailAddress" class="enquiry-input" placeholder="parent@example.com" required style="padding: 10px 14px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; color: #0f172a; font-size: 14px;">
                        </div>
                        <div class="enquiry-form-group" style="flex: 1;">
                            <label class="enquiry-label" style="font-size: 11px; font-weight: 700; color: #1e293b; letter-spacing: 0.5px;">PHONE NUMBER <span style="color:#ea3636;">*</span></label>
                            <input type="tel" name="PhoneNumber" class="enquiry-input" placeholder="+91 98765 43210" required style="padding: 10px 14px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; color: #0f172a; font-size: 14px;">
                        </div>
                    </div>

                    <div class="enquiry-form-group">
                        <label class="enquiry-label" style="font-size: 11px; font-weight: 700; color: #1e293b; letter-spacing: 0.5px;">STUDENT FULL NAME <span style="color:#ea3636;">*</span></label>
                        <input type="text" name="StudentName" class="enquiry-input" placeholder="Student's Full Name" required style="padding: 10px 14px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; color: #0f172a; font-size: 14px;">
                    </div>

                    <!-- Target Grade Selection with Quick Chips -->
                    <div class="enquiry-form-group">
                        <label class="enquiry-label" style="font-size: 11px; font-weight: 700; color: #1e293b; letter-spacing: 0.5px; margin-bottom: 4px;">TARGET GRADE / CLASS <span style="color:#ea3636;">*</span></label>
                        <div class="visit-grade-chips" id="visitGradeChips" style="display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 8px;">
                            <button type="button" class="grade-chip active" data-val="Primary (Grade 1-5)">Primary (1-5)</button>
                            <button type="button" class="grade-chip" data-val="Middle (Grade 6-8)">Middle (6-8)</button>
                            <button type="button" class="grade-chip" data-val="High (Grade 9-12)">High (9-12)</button>
                            <button type="button" class="grade-chip" data-val="Kindergarten">Kindergarten</button>
                        </div>
                        <select name="Grade" id="visitGradeSelect" class="enquiry-select" required style="padding: 10px 14px; background-color: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; color: #0f172a; font-size: 13.5px;">
                            <option value="Primary (Grade 1-5)">Primary (Grade 1-5)</option>
                            <option value="Middle (Grade 6-8)">Middle (Grade 6-8)</option>
                            <option value="High (Grade 9-12)">High (Grade 9-12)</option>
                            <option value="Kindergarten">Kindergarten</option>
                        </select>
                    </div>
                    
                    <div class="enquiry-form-row" style="display: flex; gap: 12px;">
                        <div class="enquiry-form-group" style="flex: 1;">
                            <label class="enquiry-label" style="font-size: 11px; font-weight: 700; color: #1e293b; letter-spacing: 0.5px;">PREFERRED VISIT DATE <span style="color:#ea3636;">*</span></label>
                            <input type="date" name="VisitDate" id="visitDateInput" class="enquiry-input" required style="padding: 10px 14px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; color: #0f172a; font-size: 14px;">
                        </div>
                        <div class="enquiry-form-group" style="flex: 1;">
                            <label class="enquiry-label" style="font-size: 11px; font-weight: 700; color: #1e293b; letter-spacing: 0.5px;">PREFERRED SLOT <span style="color:#ea3636;">*</span></label>
                            <select name="VisitTime" class="enquiry-select" required style="padding: 10px 14px; background-color: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; color: #0f172a; font-size: 13.5px;">
                                <option value="Morning (9:30 AM - 11:30 AM)">Morning (9:30 AM - 11:30 AM)</option>
                                <option value="Afternoon (1:30 PM - 3:30 PM)">Afternoon (1:30 PM - 3:30 PM)</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="enquiry-form-group">
                        <label class="enquiry-label" style="font-size: 11px; font-weight: 700; color: #1e293b; letter-spacing: 0.5px;">NUMBER OF VISITORS</label>
                        <input type="number" name="VisitorCount" class="enquiry-input" value="2" min="1" max="10" required style="padding: 10px 14px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; color: #0f172a; font-size: 14px;">
                    </div>

                    <div class="enquiry-form-group">
                        <label class="enquiry-label" style="font-size: 11px; font-weight: 700; color: #1e293b; letter-spacing: 0.5px;">SPECIAL NOTES / REQUIREMENTS (OPTIONAL)</label>
                        <textarea name="SpecialRequirements" class="enquiry-textarea" placeholder="Any specific labs, sports facilities, or teachers you would like to meet..." style="padding: 10px 14px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; color: #0f172a; font-size: 13.5px; min-height: 70px; resize: vertical; line-height: 1.5;"></textarea>
                    </div>
                    
                    <button type="submit" id="visitSubmitBtn" class="enquiry-submit-btn" style="background: linear-gradient(135deg, #ea3636, #d12f2f); color: #ffffff; border: none; padding: 13px 24px; border-radius: 10px; font-size: 14.5px; font-weight: 600; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 4px 14px rgba(234, 54, 54, 0.3); transition: all 0.25s ease;">
                        <span>Book Campus Visit</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </button>
                </form>
            </div>
            
            <!-- Success Container -->
            <div id="visitSuccessContainer" style="display: none; text-align: center; padding: 36px 16px;">
                <div style="width: 64px; height: 64px; border-radius: 50%; background: #ecfdf5; border: 2px solid #bbf7d0; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; color: #16a34a;">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                </div>
                <h2 style="font-size: 26px; font-weight: 700; color: #0b3a62; margin-bottom: 8px; font-family: 'Gupter', serif;">Thank You for Your Visit Request!</h2>
                <p style="font-size: 14px; color: #475569; line-height: 1.6; max-width: 440px; margin: 0 auto 24px;">Your campus visit request has been submitted successfully. Our admissions team will contact you shortly to confirm your scheduled slot.</p>
                <button type="button" class="close-success-btn" style="padding: 11px 32px; border-radius: 10px; background: #0b3a62; color: #ffffff; font-weight: 600; border: none; cursor: pointer; font-size: 14px; box-shadow: 0 4px 12px rgba(11, 58, 98, 0.25); transition: all 0.2s ease;">Done</button>
            </div>
        </div>
    </div>
    
    <style>
    /* Scoped Option 1: Vyasa Heritage Light for Campus Visit Modal */
    .visit-interactive-modal {
        background-color: #ffffff !important;
        color: #0f172a !important;
        scrollbar-width: thin !important;
        scrollbar-color: #cbd5e1 transparent !important;
    }
    .visit-interactive-modal::-webkit-scrollbar {
        display: block !important;
        width: 6px;
    }
    .visit-interactive-modal::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 999px;
    }
    .visit-interactive-modal .enquiry-title {
        color: #0b3a62 !important;
    }
    .visit-interactive-modal .enquiry-desc {
        color: #475569 !important;
    }
    .visit-interactive-modal .enquiry-label {
        color: #1e293b !important;
        font-weight: 700 !important;
    }
    .visit-interactive-modal .enquiry-input,
    .visit-interactive-modal .enquiry-select,
    .visit-interactive-modal .enquiry-textarea {
        background-color: #f8fafc !important;
        border: 1px solid #cbd5e1 !important;
        color: #0f172a !important;
    }
    .visit-interactive-modal .enquiry-select {
        background-image: url('data:image/svg+xml;utf8,<svg fill="%230b3a62" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><path d="M7 10l5 5 5-5z"/><path d="M0 0h24v24H0z" fill="none"/></svg>') !important;
    }
    .visit-interactive-modal input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(0.2);
        cursor: pointer;
    }
    .visit-interactive-modal .enquiry-close-btn:hover {
        background-color: #e2e8f0 !important;
        color: #0f172a !important;
    }
    .visit-interactive-modal .grade-chip {
        padding: 5px 12px;
        font-size: 11px;
        font-weight: 500;
        border-radius: 14px;
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        color: #475569;
        cursor: pointer;
        transition: all 0.2s ease;
        font-family: 'Poppins', sans-serif;
    }
    .visit-interactive-modal .grade-chip:hover {
        background: #e2e8f0;
        color: #0f172a;
        border-color: #94a3b8;
    }
    .visit-interactive-modal .grade-chip.active {
        background: #0b3a62 !important;
        border-color: #0b3a62 !important;
        color: #ffffff !important;
        font-weight: 600;
        box-shadow: 0 3px 10px rgba(11, 58, 98, 0.25);
    }
    .visit-interactive-modal .enquiry-input:focus,
    .visit-interactive-modal .enquiry-select:focus,
    .visit-interactive-modal .enquiry-textarea:focus {
        border-color: #0b3a62 !important;
        box-shadow: 0 0 0 3px rgba(11, 58, 98, 0.12) !important;
        background-color: #ffffff !important;
    }
    .visit-interactive-modal #visitSubmitBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 28px rgba(234, 54, 54, 0.45) !important;
    }
    </style>
    `;

    document.body.insertAdjacentHTML('beforeend', popupHTML);

    const modal = document.getElementById('visitModal');
    const closeBtn = document.getElementById('visitCloseBtn');
    const formContainer = document.getElementById('visitFormContainer');
    const successContainer = document.getElementById('visitSuccessContainer');
    const form = document.getElementById('visitForm');
    const closeSuccessBtn = modal.querySelector('.close-success-btn');
    const gradeSelect = document.getElementById('visitGradeSelect');
    const gradeChipsContainer = document.getElementById('visitGradeChips');
    const visitDateInput = document.getElementById('visitDateInput');

    // Prevent selecting past dates for visits
    if (visitDateInput) {
        const today = new Date().toISOString().split('T')[0];
        visitDateInput.setAttribute('min', today);
    }

    // Interactive Grade Chips Sync with Select
    if (gradeChipsContainer && gradeSelect) {
        gradeChipsContainer.addEventListener('click', (e) => {
            const chip = e.target.closest('.grade-chip');
            if (!chip) return;
            e.preventDefault();

            gradeChipsContainer.querySelectorAll('.grade-chip').forEach(c => c.classList.remove('active'));
            chip.classList.add('active');

            const val = chip.getAttribute('data-val');
            gradeSelect.value = val;
        });

        gradeSelect.addEventListener('change', () => {
            const currentVal = gradeSelect.value;
            let matched = false;
            gradeChipsContainer.querySelectorAll('.grade-chip').forEach(chip => {
                if (chip.getAttribute('data-val') === currentVal) {
                    chip.classList.add('active');
                    matched = true;
                } else {
                    chip.classList.remove('active');
                }
            });
            if (!matched) {
                gradeChipsContainer.querySelectorAll('.grade-chip').forEach(c => c.classList.remove('active'));
            }
        });
    }
    
    // Attach click listener with global event delegation for all Visit & Tour triggers
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('a, button');
        if (!btn) return;
        if (btn.closest('#enquiryModal') || btn.closest('#visitModal') || btn.closest('#resumeModal') || btn.classList.contains('job-apply-btn') || btn.closest('.job-card') || btn.type === 'submit') return;

        const txt = btn.textContent.trim().toLowerCase().replace(/[→➔➜\s]+/g, ' ').trim();
        const hasVisitClass = btn.classList.contains('open-visit-modal') || 
                             btn.classList.contains('visit-btn');
        const href = btn.getAttribute('href') || '';
        const isVisitHash = href === '#visit' || href === '#tour';

        const isVisit = hasVisitClass || isVisitHash ||
                        txt === 'schedule a visit' || 
                        txt === 'book a visit' || 
                        txt === 'book a campus visit' || 
                        txt === 'schedule a campus visit' || 
                        txt === 'book a slot' || 
                        txt === 'book a slot / campus visit' ||
                        txt === 'book campus visit';

        if (isVisit) {
            e.preventDefault();
            formContainer.style.display = 'block';
            successContainer.style.display = 'none';
            form.reset();
            // Re-apply active class to first grade chip
            if (gradeChipsContainer) {
                gradeChipsContainer.querySelectorAll('.grade-chip').forEach((c, idx) => {
                    if (idx === 0) c.classList.add('active');
                    else c.classList.remove('active');
                });
            }
            modal.classList.add('active');
            document.body.style.overflow = 'hidden'; 
        }
    });

    // Close logic
    const closeModal = () => {
        modal.classList.remove('active');
        document.body.style.overflow = '';
    };

    closeBtn.addEventListener('click', closeModal);
    if (closeSuccessBtn) {
        closeSuccessBtn.addEventListener('click', () => {
            closeModal();
            form.reset();
        });
    }
    
    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            closeModal();
        }
    });

    // Form submission
    form.addEventListener('submit', (e) => {
        e.preventDefault();
        
        const submitBtn = document.getElementById('visitSubmitBtn');
        const originalContent = submitBtn.innerHTML;
        submitBtn.innerHTML = `<span>Booking...</span>`;
        submitBtn.disabled = true;

        if (typeof emailjs !== 'undefined') {
            emailjs.sendForm('service_8abb7g4', 'template_cwyd22j', form)
                .then(() => {
                    submitBtn.innerHTML = originalContent;
                    submitBtn.disabled = false;
                    formContainer.style.display = 'none';
                    successContainer.style.display = 'block';
                }, (error) => {
                    submitBtn.innerHTML = originalContent;
                    submitBtn.disabled = false;
                    alert('FAILED... ' + JSON.stringify(error));
                });
        } else {
            setTimeout(() => {
                submitBtn.innerHTML = originalContent;
                submitBtn.disabled = false;
                formContainer.style.display = 'none';
                successContainer.style.display = 'block';
            }, 400);
        }
    });
}

function initResumePopup() {
    // 1. Create popup HTML dynamically with Option 1: Vyasa Heritage Light Theme
    const popupHTML = `
    <div class="enquiry-modal-overlay" id="resumeModal">
        <div class="enquiry-modal resume-interactive-modal" style="max-width: 580px; padding: 24px 30px 26px; border-radius: 20px; background: #ffffff !important; box-shadow: 0 25px 65px rgba(11, 58, 98, 0.18), 0 10px 25px rgba(0, 0, 0, 0.08); border: 1px solid #e2e8f0; color: #0f172a !important; position: relative; max-height: 92vh; overflow-y: auto; overflow-x: hidden;">
            
            <!-- Brand Top Accent Line -->
            <div style="position: absolute; top: 0; left: 0; width: 100%; height: 5px; background: linear-gradient(90deg, #ea3636, #fca311, #0b3a62);"></div>

            <button class="enquiry-close-btn" id="resumeCloseBtn" aria-label="Close modal" style="position: absolute; top: 22px; right: 22px; width: 34px; height: 34px; border-radius: 50%; background: #f1f5f9; border: 1px solid #e2e8f0; color: #475569; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s ease;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
            
            <div id="resumeFormContainer">
                <div class="enquiry-status" style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
                    <span class="enquiry-status-dot" style="width: 8px; height: 8px; background: #d97706; border-radius: 50%; box-shadow: 0 0 6px rgba(217, 119, 6, 0.5);"></span>
                    <span class="enquiry-status-text" style="font-size: 11px; font-weight: 700; color: #b45309; letter-spacing: 1.2px; text-transform: uppercase;">HR &middot; TALENT RECRUITMENT</span>
                </div>
                
                <h2 class="enquiry-title" style="font-size: 28px; font-weight: 700; margin-bottom: 4px; color: #0b3a62 !important; font-family: 'Gupter', serif;">Upload Resume / CV</h2>
                <p class="enquiry-desc" style="font-size: 13.5px; color: #475569; line-height: 1.5; margin-bottom: 16px;">
                    Join our distinguished faculty and staff. Submit your details directly to our HR team for current and future academic vacancies.
                </p>
                
                <form class="enquiry-form" id="resumeModalForm" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 12px;">
                    <div class="enquiry-form-group">
                        <label class="enquiry-label" style="font-size: 11px; font-weight: 700; color: #1e293b; letter-spacing: 0.5px;">FULL NAME <span style="color:#ea3636;">*</span></label>
                        <input type="text" name="full_name" class="enquiry-input" placeholder="e.g. Dr. Priya Sharma" required style="padding: 10px 14px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; color: #0f172a; font-size: 14px;">
                    </div>
                    
                    <div class="enquiry-form-row" style="display: flex; gap: 12px;">
                        <div class="enquiry-form-group" style="flex: 1;">
                            <label class="enquiry-label" style="font-size: 11px; font-weight: 700; color: #1e293b; letter-spacing: 0.5px;">EMAIL ADDRESS <span style="color:#ea3636;">*</span></label>
                            <input type="email" name="email" class="enquiry-input" placeholder="priya@example.com" required style="padding: 10px 14px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; color: #0f172a; font-size: 14px;">
                        </div>
                        <div class="enquiry-form-group" style="flex: 1;">
                            <label class="enquiry-label" style="font-size: 11px; font-weight: 700; color: #1e293b; letter-spacing: 0.5px;">PHONE NUMBER <span style="color:#ea3636;">*</span></label>
                            <input type="tel" name="phone" class="enquiry-input" placeholder="+91 98765 43210" required style="padding: 10px 14px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; color: #0f172a; font-size: 14px;">
                        </div>
                    </div>
                    
                    <!-- Interactive Department Selection with Quick Chips -->
                    <div class="enquiry-form-group">
                        <label class="enquiry-label" style="font-size: 11px; font-weight: 700; color: #1e293b; letter-spacing: 0.5px; margin-bottom: 4px;">DESIRED ROLE / DEPARTMENT <span style="color:#ea3636;">*</span></label>
                        
                        <!-- Quick Role Chips (Light Heritage Theme) -->
                        <div class="resume-role-chips" id="resumeRoleChips" style="display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 8px;">
                            <button type="button" class="role-chip active" data-val="Senior Secondary Faculty (Grades 11-12)">Senior School (11-12)</button>
                            <button type="button" class="role-chip" data-val="Secondary School Faculty (Grades 9-10)">High School (9-10)</button>
                            <button type="button" class="role-chip" data-val="Middle School Faculty (Grades 6-8)">Middle School (6-8)</button>
                            <button type="button" class="role-chip" data-val="Primary & Early Years Faculty">Primary & KG</button>
                            <button type="button" class="role-chip" data-val="Sports & Physical Education">Sports / PE</button>
                            <button type="button" class="role-chip" data-val="School Administration & Operations">Admin / Ops</button>
                        </div>

                        <select name="department" id="resumeDepartmentSelect" class="enquiry-select" required style="padding: 10px 14px; background-color: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; color: #0f172a; font-size: 13.5px;">
                            <option value="Senior Secondary Faculty (Grades 11-12)">Senior Secondary Faculty (Grades 11-12)</option>
                            <option value="Secondary School Faculty (Grades 9-10)">Secondary School Faculty (Grades 9-10)</option>
                            <option value="Middle School Faculty (Grades 6-8)">Middle School Faculty (Grades 6-8)</option>
                            <option value="Primary & Early Years Faculty">Primary & Early Years Faculty</option>
                            <option value="Sports & Physical Education">Sports & Physical Education</option>
                            <option value="Arts, Music & Drama">Arts, Music & Drama</option>
                            <option value="School Administration & Operations">School Administration & Operations</option>
                            <option value="Other Specialist Role">Other Specialist Role</option>
                        </select>
                    </div>
                    
                    <!-- Interactive Drag-and-Drop Zone (Option 1: Clean Light Surface) -->
                    <div class="enquiry-form-group">
                        <label class="enquiry-label" style="font-size: 11px; font-weight: 700; color: #1e293b; letter-spacing: 0.5px;">ATTACH RESUME / CV <span style="color:#ea3636;">*</span></label>
                        
                        <input type="file" id="resumeFileInput" name="resume" accept=".pdf,.doc,.docx" style="display: none;" required>
                        
                        <div class="resume-dropzone" id="resumeDropzone" style="border: 2px dashed rgba(11, 58, 98, 0.35); background: #f8fafc; border-radius: 12px; padding: 18px 16px; text-align: center; cursor: pointer; transition: all 0.25s ease; position: relative;">
                            <!-- Dropzone Prompt State -->
                            <div id="dropzonePrompt" style="display: flex; flex-direction: column; align-items: center; gap: 8px;">
                                <div class="dropzone-icon-circle" style="width: 44px; height: 44px; border-radius: 50%; background: rgba(11, 58, 98, 0.08); display: flex; align-items: center; justify-content: center; color: #0b3a62;">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                        <polyline points="17 8 12 3 7 8"></polyline>
                                        <line x1="12" y1="3" x2="12" y2="15"></line>
                                    </svg>
                                </div>
                                <div style="font-size: 13.5px; color: #1e293b; font-weight: 500;">
                                    Drag & drop your Resume / CV here, or <span style="color: #ea3636; text-decoration: underline; font-weight: 600;">Browse</span>
                                </div>
                                <div style="display: flex; gap: 6px; align-items: center; justify-content: center; flex-wrap: wrap;">
                                    <span style="font-size: 10px; background: #e2e8f0; padding: 2px 7px; border-radius: 4px; color: #475569; font-weight: 600;">PDF</span>
                                    <span style="font-size: 10px; background: #e2e8f0; padding: 2px 7px; border-radius: 4px; color: #475569; font-weight: 600;">DOC</span>
                                    <span style="font-size: 10px; background: #e2e8f0; padding: 2px 7px; border-radius: 4px; color: #475569; font-weight: 600;">DOCX</span>
                                    <span style="font-size: 11px; color: #64748b; margin-left: 4px;">(Max 10 MB)</span>
                                </div>
                            </div>

                            <!-- Attached File Card State (Light Card) -->
                            <div id="dropzoneFileCard" style="display: none; align-items: center; justify-content: space-between; gap: 12px; background: #f0fdf4; padding: 12px 14px; border-radius: 8px; border: 1px solid #86efac;">
                                <div style="display: flex; align-items: center; gap: 12px; text-align: left; overflow: hidden;">
                                    <div id="fileTypeIconBadge" style="width: 36px; height: 36px; border-radius: 6px; background: #ea3636; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700; flex-shrink: 0;">
                                        PDF
                                    </div>
                                    <div style="overflow: hidden;">
                                        <div id="fileNameDisplay" style="font-size: 13.5px; font-weight: 600; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 300px;">resume.pdf</div>
                                        <div style="display: flex; gap: 8px; align-items: center; font-size: 11px; color: #475569; margin-top: 2px;">
                                            <span id="fileSizeDisplay">0 KB</span>
                                            <span style="display: inline-flex; align-items: center; gap: 4px; color: #16a34a; font-weight: 600;">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                                Ready for upload
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                
                                <button type="button" id="removeFileBtn" title="Remove file" style="background: #fee2e2; border: 1px solid #fca5a5; color: #dc2626; width: 30px; height: 30px; border-radius: 6px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                </button>
                            </div>
                        </div>
                        <div id="dropzoneErrorMsg" style="display: none; color: #ea3636; font-size: 11.5px; margin-top: 4px; font-weight: 600;"></div>
                    </div>

                    <!-- Interactive Cover Note with Real-time Character Counter -->
                    <div class="enquiry-form-group">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <label class="enquiry-label" style="font-size: 11px; font-weight: 700; color: #1e293b; letter-spacing: 0.5px;">COVER NOTE / STATEMENT (OPTIONAL)</label>
                            <span id="coverCharCount" style="font-size: 11px; color: #64748b; font-weight: 600;">0 / 500 chars</span>
                        </div>
                        <textarea name="cover_letter" id="resumeCoverLetter" class="enquiry-textarea" rows="2" maxlength="500" placeholder="Briefly share your subjects taught, core pedagogical approach, or key accolades..." style="padding: 10px 14px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; color: #0f172a; font-size: 13px;"></textarea>
                    </div>
                    
                    <button type="submit" id="resumeSubmitBtn" class="enquiry-submit-btn" style="background: linear-gradient(135deg, #ea3636, #d12f2f); color: #ffffff; border: none; border-radius: 25px; padding: 13px 0; font-family: 'Poppins', sans-serif; font-size: 15px; font-weight: 600; cursor: pointer; display: flex; justify-content: center; align-items: center; gap: 8px; margin-top: 6px; box-shadow: 0 8px 22px rgba(234, 54, 54, 0.32); transition: all 0.3s ease;">
                        <span id="submitBtnText">Submit Resume / CV</span>
                        <svg id="submitBtnIcon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </button>
                </form>
            </div>

            <!-- Enhanced Success View (Option 1: Clean Light Surface) -->
            <div id="resumeSuccessContainer" style="display: none; text-align: center; padding: 35px 15px;">
                <div style="width: 64px; height: 64px; background: #ecfdf5; border: 2px solid #a7f3d0; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; color: #16a34a;">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                </div>
                <h3 style="font-size: 1.4rem; font-weight: 700; color: #0b3a62; margin-bottom: 8px; font-family: 'Gupter', serif;">Resume Received!</h3>
                <p style="font-size: 0.94rem; color: #475569; line-height: 1.6; margin-bottom: 24px; max-width: 440px; margin-left: auto; margin-right: auto;">
                    Thank you for your interest in joining the VYASA International School academic community. Our Talent Acquisition team will review your qualifications and reach out for relevant vacancies.
                </p>
                <button type="button" class="close-resume-success-btn" style="background: #0b3a62; color: #ffffff; border: none; padding: 12px 32px; border-radius: 8px; font-weight: 600; cursor: pointer; box-shadow: 0 4px 14px rgba(11, 58, 98, 0.3); font-size: 14px; transition: background 0.2s;">Done</button>
            </div>
        </div>
    </div>
    
    <style>
    /* Scoped Option 1: Vyasa Heritage Light Enhancements */
    .resume-interactive-modal {
        background-color: #ffffff !important;
        color: #0f172a !important;
        scrollbar-width: thin !important;
        scrollbar-color: #cbd5e1 transparent !important;
    }
    .resume-interactive-modal::-webkit-scrollbar {
        display: block !important;
        width: 6px;
    }
    .resume-interactive-modal::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 999px;
    }
    .resume-interactive-modal .enquiry-close-btn:hover {
        background-color: #e2e8f0 !important;
        color: #0f172a !important;
    }
    .resume-interactive-modal .role-chip {
        padding: 5px 12px;
        font-size: 11px;
        font-weight: 500;
        border-radius: 14px;
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        color: #475569;
        cursor: pointer;
        transition: all 0.2s ease;
        font-family: 'Poppins', sans-serif;
    }
    .resume-interactive-modal .role-chip:hover {
        background: #e2e8f0;
        color: #0f172a;
        border-color: #94a3b8;
    }
    .resume-interactive-modal .role-chip.active {
        background: #0b3a62 !important;
        border-color: #0b3a62 !important;
        color: #ffffff !important;
        font-weight: 600;
        box-shadow: 0 3px 10px rgba(11, 58, 98, 0.25);
    }
    .resume-dropzone.drag-active {
        border-color: #ea3636 !important;
        background: rgba(234, 54, 54, 0.04) !important;
        transform: scale(1.01);
        box-shadow: 0 0 16px rgba(234, 54, 54, 0.12);
    }
    .resume-interactive-modal .enquiry-input:focus,
    .resume-interactive-modal .enquiry-select:focus,
    .resume-interactive-modal .enquiry-textarea:focus {
        border-color: #0b3a62 !important;
        box-shadow: 0 0 0 3px rgba(11, 58, 98, 0.12) !important;
        background-color: #ffffff !important;
    }
    .resume-interactive-modal #resumeSubmitBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 28px rgba(234, 54, 54, 0.45) !important;
    }
    @keyframes spinResumeIcon {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    .resume-spin {
        animation: spinResumeIcon 1s linear infinite;
    }
    </style>
    `;

    document.body.insertAdjacentHTML('beforeend', popupHTML);
    const modal = document.getElementById('resumeModal');
    const closeBtn = document.getElementById('resumeCloseBtn');
    const formContainer = document.getElementById('resumeFormContainer');
    const successContainer = document.getElementById('resumeSuccessContainer');
    const form = document.getElementById('resumeModalForm');
    const fileInput = document.getElementById('resumeFileInput');
    const dropzone = document.getElementById('resumeDropzone');
    const dropzonePrompt = document.getElementById('dropzonePrompt');
    const dropzoneFileCard = document.getElementById('dropzoneFileCard');
    const fileNameDisplay = document.getElementById('fileNameDisplay');
    const fileSizeDisplay = document.getElementById('fileSizeDisplay');
    const fileTypeBadge = document.getElementById('fileTypeIconBadge');
    const removeFileBtn = document.getElementById('removeFileBtn');
    const errorMsg = document.getElementById('dropzoneErrorMsg');
    const coverTextarea = document.getElementById('resumeCoverLetter');
    const coverCharCount = document.getElementById('coverCharCount');
    const roleChipsContainer = document.getElementById('resumeRoleChips');
    const departmentSelect = document.getElementById('resumeDepartmentSelect');
    const submitBtn = document.getElementById('resumeSubmitBtn');
    const submitBtnText = document.getElementById('submitBtnText');
    const submitBtnIcon = document.getElementById('submitBtnIcon');

    // Helper: format bytes to clean string
    function formatBytes(bytes) {
        if (!bytes || bytes === 0) return '0 KB';
        const k = 1024;
        const dm = 1;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
    }

    // Helper: show attached file UI
    function handleFileSelection(file) {
        if (!file) return;

        const validExtensions = ['pdf', 'doc', 'docx'];
        const ext = file.name.split('.').pop().toLowerCase();

        if (!validExtensions.includes(ext)) {
            errorMsg.textContent = 'Please attach a valid document (.pdf, .doc, .docx).';
            errorMsg.style.display = 'block';
            resetFile();
            return;
        }

        if (file.size > 10 * 1024 * 1024) {
            errorMsg.textContent = 'File exceeds maximum size limit of 10 MB.';
            errorMsg.style.display = 'block';
            resetFile();
            return;
        }

        errorMsg.style.display = 'none';
        fileNameDisplay.textContent = file.name;
        fileSizeDisplay.textContent = formatBytes(file.size);

        if (ext === 'pdf') {
            fileTypeBadge.textContent = 'PDF';
            fileTypeBadge.style.background = '#ef4444';
        } else {
            fileTypeBadge.textContent = 'DOC';
            fileTypeBadge.style.background = '#2563eb';
        }

        dropzonePrompt.style.display = 'none';
        dropzoneFileCard.style.display = 'flex';
    }

    // Helper: reset attached file
    function resetFile() {
        if (fileInput) fileInput.value = '';
        dropzonePrompt.style.display = 'flex';
        dropzoneFileCard.style.display = 'none';
    }

    // Dropzone Click -> triggers file input
    if (dropzone) {
        dropzone.addEventListener('click', (e) => {
            if (e.target.closest('#removeFileBtn')) return;
            if (fileInput) fileInput.click();
        });

        // Drag & Drop event handling
        ['dragenter', 'dragover'].forEach(eventName => {
            dropzone.addEventListener(eventName, (e) => {
                e.preventDefault();
                e.stopPropagation();
                dropzone.classList.add('drag-active');
            });
        });

        ['dragleave', 'dragend'].forEach(eventName => {
            dropzone.addEventListener(eventName, (e) => {
                e.preventDefault();
                e.stopPropagation();
                dropzone.classList.remove('drag-active');
            });
        });

        dropzone.addEventListener('drop', (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.remove('drag-active');

            if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                const droppedFile = e.dataTransfer.files[0];
                fileInput.files = e.dataTransfer.files;
                handleFileSelection(droppedFile);
            }
        });
    }

    if (fileInput) {
        fileInput.addEventListener('change', () => {
            if (fileInput.files && fileInput.files.length > 0) {
                handleFileSelection(fileInput.files[0]);
            }
        });
    }

    if (removeFileBtn) {
        removeFileBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            resetFile();
        });
    }

    // Interactive Role Chips sync with Select
    if (roleChipsContainer && departmentSelect) {
        roleChipsContainer.addEventListener('click', (e) => {
            const chip = e.target.closest('.role-chip');
            if (!chip) return;
            e.preventDefault();

            roleChipsContainer.querySelectorAll('.role-chip').forEach(c => c.classList.remove('active'));
            chip.classList.add('active');

            const val = chip.getAttribute('data-val');
            departmentSelect.value = val;
        });

        departmentSelect.addEventListener('change', () => {
            const currentVal = departmentSelect.value;
            let matched = false;
            roleChipsContainer.querySelectorAll('.role-chip').forEach(chip => {
                if (chip.getAttribute('data-val') === currentVal) {
                    chip.classList.add('active');
                    matched = true;
                } else {
                    chip.classList.remove('active');
                }
            });
            if (!matched) {
                roleChipsContainer.querySelectorAll('.role-chip').forEach(c => c.classList.remove('active'));
            }
        });
    }

    // Live Character Counter on Cover Note
    if (coverTextarea && coverCharCount) {
        coverTextarea.addEventListener('input', () => {
            const count = coverTextarea.value.length;
            coverCharCount.textContent = count + ' / 500 chars';
            if (count >= 480) {
                coverCharCount.style.color = '#ef4444';
            } else if (count >= 350) {
                coverCharCount.style.color = '#fca311';
            } else {
                coverCharCount.style.color = '#64748b';
            }
        });
    }

    // Global event delegation for all Resume / CV triggers
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('a, button');
        if (!btn) return;
        if (btn.closest('#enquiryModal') || btn.closest('#visitModal') || btn.closest('#resumeModal') || btn.classList.contains('job-apply-btn') || btn.closest('.job-card') || btn.type === 'submit') return;

        const txt = btn.textContent.trim().toLowerCase().replace(/[→➔➜\s]+/g, ' ').trim();
        const hasResumeClass = btn.classList.contains('open-resume-modal') || btn.classList.contains('upload-resume-btn');
        const href = btn.getAttribute('href') || '';
        const isResumeHash = href === '#resume' || href === '#cv';

        const isResume = hasResumeClass || isResumeHash ||
                        txt === 'upload resume / cv' ||
                        txt === 'upload resume' ||
                        txt === 'upload cv' ||
                        txt === 'send cv' ||
                        txt === 'send your cv';

        if (isResume) {
            e.preventDefault();
            formContainer.style.display = 'block';
            successContainer.style.display = 'none';
            form.reset();
            resetFile();
            if (coverCharCount) coverCharCount.textContent = '0 / 500 chars';
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
    });

    const closeModal = () => {
        modal.classList.remove('active');
        document.body.style.overflow = '';
    };

    closeBtn.addEventListener('click', closeModal);
    
    document.addEventListener('click', (e) => {
        if (e.target && e.target.classList.contains('close-resume-success-btn')) {
            closeModal();
        }
    });

    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });

    // Form submission with live feedback spinner
    if (form) {
        form.addEventListener('submit', (e) => {
            e.preventDefault();

            // Validate file presence
            if (!fileInput.files || fileInput.files.length === 0) {
                errorMsg.textContent = 'Please attach your Resume / CV before submitting.';
                errorMsg.style.display = 'block';
                dropzone.style.borderColor = '#ef4444';
                return;
            }

            const originalText = submitBtnText.textContent;
            submitBtn.disabled = true;
            submitBtn.style.opacity = '0.85';
            submitBtnText.textContent = 'Uploading Resume...';
            submitBtnIcon.innerHTML = '<circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" stroke-dasharray="32" stroke-linecap="round" fill="none"></circle>';
            submitBtnIcon.classList.add('resume-spin');

            const formData = new FormData(form);
            if (!formData.has('csrf_token') && window.VYASA_CONFIG && window.VYASA_CONFIG.csrfToken) {
                formData.append('csrf_token', window.VYASA_CONFIG.csrfToken);
            }
            const apiUrl = (window.VYASA_CONFIG && window.VYASA_CONFIG.baseUrl ? window.VYASA_CONFIG.baseUrl + '/' : '') + 'api/career-apply.php';

            fetch(apiUrl, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.json())
            .then((data) => {
                submitBtn.disabled = false;
                submitBtn.style.opacity = '1';
                submitBtnText.textContent = originalText;
                submitBtnIcon.classList.remove('resume-spin');
                submitBtnIcon.innerHTML = '<line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline>';

                if (data && data.success) {
                    formContainer.style.display = 'none';
                    successContainer.style.display = 'block';
                    form.reset();
                } else {
                    const msg = (data && data.message) ? data.message : 'Submission failed. Please check your details and try again.';
                    errorMsg.textContent = msg;
                    errorMsg.style.display = 'block';
                }
            })
            .catch(() => {
                submitBtn.disabled = false;
                submitBtn.style.opacity = '1';
                submitBtnText.textContent = originalText;
                submitBtnIcon.classList.remove('resume-spin');
                submitBtnIcon.innerHTML = '<line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline>';

                errorMsg.textContent = 'Network error while uploading resume. Please try again.';
                errorMsg.style.display = 'block';
            });
        });
    }
}

function initDownloadToast() {
    // 1. Create toast HTML
    const toastHTML = `
    <div class="download-toast" id="downloadToast">
        <div class="download-toast-title">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            Download started
        </div>
        <div class="download-toast-desc">
            Thank you for your interest in VYASA International School.
        </div>
    </div>
    `;

    document.body.insertAdjacentHTML('beforeend', toastHTML);
    const toast = document.getElementById('downloadToast');
    
    // 2. Find all download links (text contains "download" or has specific classes)
    const downloadElements = Array.from(document.querySelectorAll('a, button')).filter(el => {
        const text = el.textContent.trim().toLowerCase();
        const hasDownloadClass = el.classList.contains('download-icon') || 
                                 el.classList.contains('btn-download') ||
                                 el.querySelector('.fa-download');
        return text.includes('download') || hasDownloadClass;
    });

    // 3. Attach click listener
    let toastTimeout;
    downloadElements.forEach(el => {
        el.addEventListener('click', (e) => {
            const href = el.getAttribute('href');
            const fallback = el.getAttribute('data-fallback');
            
            // If dummy # link, trigger real download using data-fallback or card file
            if (!href || href === '#' || href === 'javascript:void(0);') {
                e.preventDefault();
                let fileToDownload = fallback;
                if (!fileToDownload) {
                    const parentCard = el.closest('.resource-card, .announcement-item');
                    if (parentCard) {
                        const fallbackElem = parentCard.querySelector('[data-fallback]');
                        if (fallbackElem) fileToDownload = fallbackElem.getAttribute('data-fallback');
                    }
                }
                
                if (fileToDownload) {
                    const tempA = document.createElement('a');
                    tempA.href = fileToDownload;
                    tempA.setAttribute('download', fileToDownload.split('/').pop() || 'download.pdf');
                    document.body.appendChild(tempA);
                    tempA.click();
                    document.body.removeChild(tempA);
                }
            }
            
            // Show toast
            if (toast) {
                toast.classList.add('show');
                clearTimeout(toastTimeout);
                toastTimeout = setTimeout(() => {
                    toast.classList.remove('show');
                }, 4000);
            }
        });
    });
}

function initGlobalFormSuccess() {
    // 1. Create global success modal HTML dynamically
    const modalHTML = `
    <div class="enquiry-modal-overlay" id="globalFormSuccessModal">
        <div class="enquiry-modal" style="text-align: center; background-color: #f4f5fb; color: #1a2b4c; padding: 50px 30px;">
            <div style="width: 60px; height: 60px; background: rgba(34, 197, 94, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            </div>
            <h3 class="form-title" style="margin-bottom: 15px; color: #1a2b4c !important;">Submission Successful!</h3>
            <p style="color: #555; font-size: 14px; line-height: 1.6; font-family: 'Geist', sans-serif;">Thank you for contacting VYASA International School. Our team will contact you shortly. A confirmation email has also been sent to your email address.</p>
        </div>
    </div>
    `;

    document.body.insertAdjacentHTML('beforeend', modalHTML);
    const successModal = document.getElementById('globalFormSuccessModal');

    // 2. Find all forms on the page EXCEPT those that have their own custom inline success handlers
    // (like forms inside .enquiry-modal, or .footer-subscribe-form if we don't want it to cover the screen)
    const forms = document.querySelectorAll('form:not(.footer-subscribe-form)');

    // 3. Attach submit listener
    forms.forEach(form => {
        // Skip forms that are inside a modal (they have their own logic)
        if (form.closest('.enquiry-modal')) return;
        
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            
            if (typeof emailjs !== 'undefined') {
                const btn = form.querySelector('button[type="submit"]');
                const originalText = btn ? btn.innerHTML : 'Submit';
                if (btn) btn.innerHTML = 'Sending...';
                
                emailjs.sendForm('service_8abb7g4', 'template_cwyd22j', form)
                    .then(() => {
                        if (btn) btn.innerHTML = originalText;
                        
                        // Show modal
                        successModal.classList.add('active');
                        document.body.style.overflow = 'hidden';
                        form.reset();
                        
                        // Auto hide after 5 seconds
                        setTimeout(() => {
                            successModal.classList.remove('active');
                            document.body.style.overflow = '';
                        }, 5000);
                    }, (error) => {
                        if (btn) btn.innerHTML = originalText;
                        alert('FAILED... ' + JSON.stringify(error));
                    });
            } else {
                // Show modal
                successModal.classList.add('active');
                document.body.style.overflow = 'hidden';
                form.reset();
                
                // Auto hide after 5 seconds
                setTimeout(() => {
                    successModal.classList.remove('active');
                    document.body.style.overflow = '';
                }, 5000);
            }
        });
    });
}

/**
 * Monthly Newsletters Filter & Search
 * Supports grade tab filtering and instant keyword search
 */
function initNewsletterFilterAndSearch() {
    const filterContainer = document.getElementById('newsletterFilters');
    const searchInput = document.getElementById('newsletterSearchInput');
    const cards = document.querySelectorAll('.resources-grid .resource-card');
    const noResultsMsg = document.getElementById('noNewslettersMsg');

    if (!cards.length) return;

    let activeGrade = 'all';
    let searchQuery = '';

    function filterCards() {
        let visibleCount = 0;
        const query = searchQuery.trim().toLowerCase();

        cards.forEach(card => {
            const cardGrade = (card.getAttribute('data-grade') || '').trim().toLowerCase();
            const cardTitle = (card.getAttribute('data-title') || card.querySelector('.resource-title')?.textContent || '').toLowerCase();
            const cardDesc = (card.getAttribute('data-desc') || card.querySelector('.resource-desc')?.textContent || '').toLowerCase();

            // Check grade match (normalize hyphens / spaces)
            const normCardGrade = cardGrade.replace(/[^a-z0-9]/g, '');
            const normActiveGrade = activeGrade.toLowerCase().replace(/[^a-z0-9]/g, '');
            const matchesGrade = (activeGrade === 'all') || (normCardGrade === normActiveGrade);

            // Check search match
            const matchesSearch = !query || 
                                  cardTitle.includes(query) || 
                                  cardDesc.includes(query) || 
                                  cardGrade.includes(query);

            if (matchesGrade && matchesSearch) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (noResultsMsg) {
            noResultsMsg.style.display = visibleCount === 0 ? 'block' : 'none';
        }
    }

    if (filterContainer) {
        filterContainer.addEventListener('click', (e) => {
            const btn = e.target.closest('.filter-btn');
            if (!btn) return;
            e.preventDefault();

            filterContainer.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            activeGrade = btn.getAttribute('data-grade') || btn.textContent.trim();
            filterCards();
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            searchQuery = e.target.value;
            filterCards();
        });
    }
}

/**
 * Notice Board / Circulars Category Filters
 */
function initNoticeBoardFilter() {
    const filterContainer = document.getElementById('circularFilters');
    const items = document.querySelectorAll('#circularsList .announcement-item');
    const noResultsMsg = document.getElementById('noCircularsMsg');

    if (!filterContainer || !items.length) return;

    filterContainer.addEventListener('click', (e) => {
        const btn = e.target.closest('.filter-btn');
        if (!btn) return;
        e.preventDefault();

        filterContainer.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const selectedCat = (btn.getAttribute('data-cat') || btn.textContent.trim()).toLowerCase();
        let visibleCount = 0;

        items.forEach(item => {
            const itemCat = (item.getAttribute('data-cat') || '').toLowerCase();
            const isMatch = (selectedCat === 'all') || 
                            (itemCat === selectedCat) || 
                            (itemCat === 'all');

            if (isMatch) {
                item.style.display = '';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });

        if (noResultsMsg) {
            noResultsMsg.style.display = visibleCount === 0 ? 'block' : 'none';
        }
    });
}

