document.addEventListener('DOMContentLoaded', () => {
    const fetchAnnouncements = async () => {
        try {
            let apiUrl = '';
            if (typeof window.VYASA_CONFIG !== 'undefined' && window.VYASA_CONFIG.baseUrl) {
                apiUrl = `${window.VYASA_CONFIG.baseUrl.replace(/\/+$/, '')}/api/get-announcements.php?type=floating`;
            } else if (window.location.pathname.indexOf('/frontend/') !== -1) {
                apiUrl = 'api/get-announcements.php?type=floating';
            } else {
                apiUrl = 'api/get-announcements.php?type=floating';
            }

            let response = null;
            try {
                const res = await fetch(apiUrl);
                if (res.ok) {
                    response = res;
                }
            } catch (e) {
                // Secondary fallback attempt
                try {
                    const fallbackUrl = (window.location.pathname.indexOf('/frontend/') !== -1)
                        ? '../api/get-announcements.php?type=floating'
                        : 'api/get-announcements.php?type=floating';
                    const res2 = await fetch(fallbackUrl);
                    if (res2.ok) response = res2;
                } catch (err) {}
            }

            if (!response) return;
            const announcements = await response.json();
            
            // Filter active announcements
            const today = new Date().toISOString().split('T')[0];
            const activeAnnouncements = announcements.filter(a => {
                if (a.status !== 'published') return false;
                
                // Only floating or popup cards are rendered by this floating widget
                const dType = a.displayType || a.display_type;
                if (dType && dType !== 'floating' && dType !== 'popup') return false;
                
                const sDate = a.startDate || a.start_date;
                const eDate = a.endDate || a.end_date;
                if (sDate && sDate > today) return false;
                if (eDate && eDate < today) return false;
                return true;
            });
            
            // Sort by priority (lower number = higher priority)
            activeAnnouncements.sort((a, b) => (a.priority || 1) - (b.priority || 1));
            
            // Show the highest priority announcement
            if (activeAnnouncements.length > 0) {
                renderAnnouncement(activeAnnouncements[0]);
            }
            
        } catch (error) {
            console.error("Error loading announcements:", error);
        }
    };
    
    const renderAnnouncement = (announcement) => {
        // Create container
        const card = document.createElement('div');
        card.className = `floating-announcement-card pos-${announcement.position || 'bottom-right'}`;
        card.id = `announcement-${announcement.id}`;
        
        // Check if dismissed within the last 5 minutes
        const lastDismissedStr = localStorage.getItem(`dismissed_announcement_${announcement.id}`);
        if (lastDismissedStr) {
            const lastDismissedTime = parseInt(lastDismissedStr, 10);
            const now = new Date().getTime();
            const fiveMinutes = 5 * 60 * 1000;
            
            // If it hasn't been 5 minutes yet, don't show it
            if (now - lastDismissedTime < fiveMinutes) {
                return;
            }
        }
        
        let html = `
            <button class="announcement-close" aria-label="Close Announcement">&times;</button>
        `;
        
        if (announcement.banner) {
            html += `<img src="${announcement.banner}" alt="${announcement.title}" class="announcement-banner">`;
        }
        
        html += `
            <div class="announcement-content">
                <h4 class="announcement-title">${announcement.title}</h4>
                <p class="announcement-desc">${announcement.description}</p>
        `;
        
        const btnText = announcement.buttonText || announcement.button_text;
        const btnUrl = announcement.buttonUrl || announcement.button_url;
        if (btnText && btnUrl) {
            html += `<a href="${btnUrl}" class="announcement-btn">${btnText}</a>`;
        }
        
        html += `</div>`;
        card.innerHTML = html;
        
        document.body.appendChild(card);
        
        // Add close event
        const closeBtn = card.querySelector('.announcement-close');
        closeBtn.addEventListener('click', () => {
            card.classList.remove('show');
            setTimeout(() => {
                card.style.display = 'none';
            }, 500); // wait for slide-out transition
            // Save the exact time they dismissed it
            localStorage.setItem(`dismissed_announcement_${announcement.id}`, new Date().getTime().toString());
        });
        
        // 6-second initial delay before showing
        setTimeout(() => {
            card.classList.add('show');
        }, 6000);
    };

    fetchAnnouncements();
});
