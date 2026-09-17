document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('circular-search-input');
    const categorySelect = document.getElementById('circular-category-select');
    const sortSelect = document.getElementById('circular-sort-select');
    const filterBtn = document.getElementById('circular-filter-btn');
    const container = document.getElementById('circular-cards-container');
    
    // Store original cards as an array to sort and filter easily
    const cards = Array.from(container.querySelectorAll('.circular-card'));

    function applyFilters() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        const selectedCategory = categorySelect.value.toLowerCase();
        const sortOrder = sortSelect.value;

        // Filter
        let visibleCards = cards.filter(card => {
            const title = card.querySelector('h3').textContent.toLowerCase();
            const desc = card.querySelector('.circular-desc').textContent.toLowerCase();
            const badge = card.querySelector('.circular-badge').textContent.toLowerCase();
            
            // Check category
            if (selectedCategory && !badge.includes(selectedCategory)) {
                if (selectedCategory === 'administrative' && badge.includes('admin')) {
                    // special case since the badge might just say 'ADMIN' or 'ADMINISTRATIVE'
                } else if (selectedCategory === 'administrative' && !badge.includes('admin')) {
                    return false;
                } else if (selectedCategory !== 'administrative') {
                    return false;
                }
            }

            // Check search term
            if (searchTerm) {
                if (!title.includes(searchTerm) && !desc.includes(searchTerm) && !badge.includes(searchTerm)) {
                    return false;
                }
            }

            return true;
        });

        // Sort
        visibleCards.sort((a, b) => {
            const dateStrA = a.querySelector('.circular-date').textContent.replace('Published on ', '').trim();
            const dateStrB = b.querySelector('.circular-date').textContent.replace('Published on ', '').trim();
            
            const dateA = new Date(dateStrA).getTime();
            const dateB = new Date(dateStrB).getTime();

            if (sortOrder === 'latest') {
                return dateB - dateA;
            } else {
                return dateA - dateB;
            }
        });

        // Re-render
        container.innerHTML = '';
        if (visibleCards.length > 0) {
            visibleCards.forEach(card => {
                card.style.display = 'block';
                container.appendChild(card);
            });
        } else {
            container.innerHTML = '<p style="text-align: center; color: #6b7280; padding: 40px 0;">No circulars found matching your criteria.</p>';
        }
    }

    // Attach event listeners
    filterBtn.addEventListener('click', applyFilters);
    
    // Optional: Real-time filtering as you type or change selects
    searchInput.addEventListener('input', applyFilters);
    categorySelect.addEventListener('change', applyFilters);
    sortSelect.addEventListener('change', applyFilters);
});
