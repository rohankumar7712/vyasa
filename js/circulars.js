/**
 * Circulars & Announcements Management
 * Features:
 *  - Dynamic Client-Side Filtering (Search keyword, Category, Sort by Date)
 *  - Dynamic Pagination (No hardcoded pages, auto-computes pages, hides when <= per-page)
 *  - Interactive "Read Full Announcement" Modal Reader with full admin body text,
 *    metadata, attachment download, and external links
 */

document.addEventListener('DOMContentLoaded', () => {
    // DOM Elements - Filters & Container
    const searchInput = document.getElementById('circular-search-input');
    const categorySelect = document.getElementById('circular-category-select');
    const sortSelect = document.getElementById('circular-sort-select');
    const filterBtn = document.getElementById('circular-filter-btn');
    const container = document.getElementById('circular-cards-container');
    const paginationContainer = document.getElementById('circularsPagination');

    // DOM Elements - Announcement Reader Modal
    const modal = document.getElementById('announcementReaderModal');
    const modalCloseBtn = document.getElementById('closeAnnouncementModalBtn');
    const modalDismissBtn = document.getElementById('modalDismissBtn');
    const modalBadge = document.getElementById('modalAnnBadge');
    const modalDate = document.getElementById('modalAnnDate');
    const modalTitle = document.getElementById('modalAnnTitle');
    const modalSummary = document.getElementById('modalAnnSummary');
    const modalDesc = document.getElementById('modalAnnDesc');
    const modalAttachment = document.getElementById('modalAnnAttachment');
    const modalAttachName = document.getElementById('modalAnnAttachName');
    const modalAttachBtn = document.getElementById('modalAnnAttachBtn');
    const modalExtBox = document.getElementById('modalAnnExtBox');
    const modalExtBtn = document.getElementById('modalAnnExtBtn');

    // Cache original cards
    const allCards = container ? Array.from(container.querySelectorAll('.circular-card')) : [];
    
    // Pagination Configuration
    const itemsPerPage = paginationContainer ? (parseInt(paginationContainer.dataset.perPage, 10) || 6) : 6;
    let currentPage = 1;
    let currentFilteredCards = [...allCards];

    // =========================================================
    // Filter & Sort Logic
    // =========================================================
    function applyFilters(resetPage = true) {
        if (!container) return;
        if (resetPage) {
            currentPage = 1;
        }

        const searchTerm = searchInput ? searchInput.value.toLowerCase().trim() : '';
        const selectedCategory = categorySelect ? categorySelect.value.toLowerCase().trim() : '';
        const sortOrder = sortSelect ? sortSelect.value : 'latest';

        // Filter cards
        currentFilteredCards = allCards.filter(card => {
            const title = (card.dataset.title || card.querySelector('h3')?.textContent || '').toLowerCase();
            const desc = (card.dataset.desc || card.querySelector('.circular-desc')?.textContent || '').toLowerCase();
            const fullDetails = (card.dataset.fullDetails || '').toLowerCase();
            const catAttr = (card.dataset.category || '').toLowerCase();
            const badge = (card.dataset.badge || card.querySelector('.circular-badge')?.textContent || '').toLowerCase();

            // Match Category
            if (selectedCategory) {
                if (selectedCategory === 'academic') {
                    const isAcademic = catAttr === 'academic' || badge.includes('academic') || badge.includes('cbse') || badge.includes('cambridge') || badge.includes('high') || badge.includes('middle') || badge.includes('primary');
                    if (!isAcademic) return false;
                } else if (selectedCategory === 'events') {
                    const isEvents = catAttr === 'events' || badge.includes('event') || badge.includes('sports');
                    if (!isEvents) return false;
                } else if (selectedCategory === 'administrative') {
                    const isAdmin = catAttr === 'admin' || catAttr === 'administrative' || badge.includes('admin');
                    if (!isAdmin) return false;
                } else if (selectedCategory === 'holidays') {
                    const isHolidays = catAttr === 'holidays' || badge.includes('holiday');
                    if (!isHolidays) return false;
                } else if (!catAttr.includes(selectedCategory) && !badge.includes(selectedCategory)) {
                    return false;
                }
            }

            // Match Search Term
            if (searchTerm) {
                if (!title.includes(searchTerm) && !desc.includes(searchTerm) && !fullDetails.includes(searchTerm) && !badge.includes(searchTerm)) {
                    return false;
                }
            }

            return true;
        });

        // Sort cards by date
        currentFilteredCards.sort((a, b) => {
            const cleanA = (a.dataset.date || a.querySelector('.circular-date')?.textContent || '').replace(/published on/i, '').trim();
            const cleanB = (b.dataset.date || b.querySelector('.circular-date')?.textContent || '').replace(/published on/i, '').trim();
            
            const timeA = new Date(cleanA).getTime() || 0;
            const timeB = new Date(cleanB).getTime() || 0;

            return sortOrder === 'latest' ? (timeB - timeA) : (timeA - timeB);
        });

        renderCurrentPage();
    }

    // =========================================================
    // Dynamic Pagination & Card Slicing
    // =========================================================
    function renderCurrentPage() {
        if (!container) return;

        const totalItems = currentFilteredCards.length;
        const totalPages = Math.ceil(totalItems / itemsPerPage);

        // Guard current page bounds
        if (currentPage > totalPages && totalPages > 0) {
            currentPage = totalPages;
        }
        if (currentPage < 1) {
            currentPage = 1;
        }

        // Render Cards
        container.innerHTML = '';
        if (totalItems === 0) {
            container.innerHTML = `
                <div style="text-align: center; color: #64748b; padding: 60px 20px; font-size: 15px; width: 100%; grid-column: 1 / -1; background: #ffffff; border-radius: 12px; border: 1px dashed #cbd5e1;">
                    <svg width="46" height="46" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom: 12px; display: inline-block;"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    <p style="margin: 0; font-weight: 700; color: #1e293b; font-size: 17px;">No circulars found</p>
                    <p style="margin: 6px 0 0; font-size: 14px; color: #64748b;">Try adjusting your search terms or category selection.</p>
                </div>`;
            if (paginationContainer) {
                paginationContainer.style.display = 'none';
                paginationContainer.innerHTML = '';
            }
            return;
        }

        // Slice for current page
        const startIndex = (currentPage - 1) * itemsPerPage;
        const endIndex = startIndex + itemsPerPage;
        const pageCards = currentFilteredCards.slice(startIndex, endIndex);

        pageCards.forEach(card => {
            card.style.display = 'block';
            container.appendChild(card);
        });

        // Render Dynamic Pagination Controls
        renderPaginationControls(totalPages);
    }

    function renderPaginationControls(totalPages) {
        if (!paginationContainer) return;

        // Hide pagination if only 1 page or none
        if (totalPages <= 1) {
            paginationContainer.style.display = 'none';
            paginationContainer.innerHTML = '';
            return;
        }

        paginationContainer.style.display = 'flex';
        let html = '';

        // Previous Page Button (<)
        const isPrevDisabled = currentPage <= 1;
        html += `<button type="button" class="page-btn page-nav page-prev ${isPrevDisabled ? 'disabled' : ''}" 
                        ${isPrevDisabled ? 'disabled' : ''} 
                        data-page="${currentPage - 1}" 
                        aria-label="Previous Page">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                </button>`;

        // Calculate Visible Page Numbers (with ellipsis when pages > 7)
        const pages = [];
        if (totalPages <= 7) {
            for (let i = 1; i <= totalPages; i++) {
                pages.push(i);
            }
        } else {
            if (currentPage <= 4) {
                pages.push(1, 2, 3, 4, 5, '...', totalPages);
            } else if (currentPage >= totalPages - 3) {
                pages.push(1, '...', totalPages - 4, totalPages - 3, totalPages - 2, totalPages - 1, totalPages);
            } else {
                pages.push(1, '...', currentPage - 1, currentPage, currentPage + 1, '...', totalPages);
            }
        }

        // Render Page Number Buttons
        pages.forEach(p => {
            if (p === '...') {
                html += `<span class="page-dots">...</span>`;
            } else {
                const isActive = p === currentPage;
                html += `<button type="button" class="page-btn ${isActive ? 'active' : ''}" 
                                data-page="${p}" 
                                aria-label="Page ${p}" 
                                ${isActive ? 'aria-current="page"' : ''}>
                            ${p}
                        </button>`;
            }
        });

        // Next Page Button (>)
        const isNextDisabled = currentPage >= totalPages;
        html += `<button type="button" class="page-btn page-nav page-next ${isNextDisabled ? 'disabled' : ''}" 
                        ${isNextDisabled ? 'disabled' : ''} 
                        data-page="${currentPage + 1}" 
                        aria-label="Next Page">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                </button>`;

        paginationContainer.innerHTML = html;
    }

    // Pagination Click Delegator
    if (paginationContainer) {
        paginationContainer.addEventListener('click', (e) => {
            const btn = e.target.closest('.page-btn');
            if (!btn || btn.disabled || btn.classList.contains('disabled')) return;

            const targetPage = parseInt(btn.dataset.page, 10);
            if (targetPage && targetPage !== currentPage) {
                currentPage = targetPage;
                renderCurrentPage();

                // Smooth scroll to circulars container top
                if (container) {
                    const topPos = container.getBoundingClientRect().top + window.pageYOffset - 100;
                    window.scrollTo({ top: Math.max(0, topPos), behavior: 'smooth' });
                }
            }
        });
    }

    // =========================================================
    // Announcement Reader Modal Logic
    // =========================================================
    function openAnnouncementModal(sourceEl) {
        if (!modal) return;

        const d = sourceEl.dataset || {};
        const title = d.title || sourceEl.closest('.circular-card')?.querySelector('h3')?.textContent || '';
        const date = d.date || '';
        const badge = d.badge || 'ACADEMIC';
        const badgeClass = d.badgeClass || 'academic';
        const desc = d.desc || '';
        const fullDetails = d.fullDetails || desc;
        const attachName = d.attachName || '';
        const attachLink = d.attachLink || '#';
        const extLink = d.extLink || '';

        // Badge
        if (modalBadge) {
            modalBadge.textContent = badge;
            modalBadge.className = 'circular-badge ' + badgeClass;
        }

        // Published Date
        if (modalDate) {
            const formattedDate = date ? (date.toLowerCase().startsWith('published on') ? date : `Published on ${date}`) : '';
            modalDate.innerHTML = `<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="opacity: 0.75;"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg> ${formattedDate}`;
        }

        // Title
        if (modalTitle) {
            modalTitle.textContent = title;
        }

        // Short Summary / Scope (e.g. Target: Grades 10 & 12)
        if (modalSummary) {
            if (desc && desc.trim() !== fullDetails.trim()) {
                modalSummary.textContent = desc.trim();
                modalSummary.style.display = 'block';
            } else {
                modalSummary.textContent = '';
                modalSummary.style.display = 'none';
            }
        }

        // Full Body Details (preserving paragraphs & newlines)
        if (modalDesc) {
            modalDesc.textContent = fullDetails || desc;
        }

        // Official Attached Document
        if (modalAttachment) {
            if (attachName && attachName.trim() !== '') {
                if (modalAttachName) modalAttachName.textContent = attachName;
                if (modalAttachBtn) {
                    modalAttachBtn.href = attachLink || '#';
                    modalAttachBtn.setAttribute('download', attachName);
                }
                modalAttachment.style.display = 'flex';
            } else {
                modalAttachment.style.display = 'none';
            }
        }

        // External Link / Portal Box
        if (modalExtBox) {
            if (extLink && extLink.trim() !== '' && extLink !== '#') {
                if (modalExtBtn) modalExtBtn.href = extLink;
                modalExtBox.style.display = 'block';
            } else {
                modalExtBox.style.display = 'none';
            }
        }

        // Reset scroll position to top
        const scrollable = modal.querySelector('.circular-modal-scrollable');
        if (scrollable) {
            scrollable.scrollTop = 0;
        }

        // Show Modal
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeAnnouncementModal() {
        if (!modal) return;
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }

    // Delegate Read Full Announcement Clicks
    document.addEventListener('click', (e) => {
        const readBtn = e.target.closest('.circular-read-more');
        if (readBtn) {
            e.preventDefault();
            openAnnouncementModal(readBtn);
            return;
        }

        // Modal close on backdrop or close buttons
        if (modal && modal.classList.contains('active')) {
            if (e.target === modal || e.target.closest('#closeAnnouncementModalBtn') || e.target.closest('#modalDismissBtn')) {
                closeAnnouncementModal();
            }
        }
    });

    // Close on Escape Key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal && modal.classList.contains('active')) {
            closeAnnouncementModal();
        }
    });

    // =========================================================
    // Filter Event Listeners
    // =========================================================
    if (filterBtn) filterBtn.addEventListener('click', () => applyFilters(true));
    if (searchInput) searchInput.addEventListener('input', () => applyFilters(true));
    if (categorySelect) categorySelect.addEventListener('change', () => applyFilters(true));
    if (sortSelect) sortSelect.addEventListener('change', () => applyFilters(true));

    // Initial Filter & Pagination Render
    applyFilters(false);
});
