document.addEventListener('DOMContentLoaded', () => {
    const tabs = document.querySelectorAll('.results-tab');
    const pills = document.querySelectorAll('.results-pill');
    const highlightsTitle = document.querySelector('.results-highlights-section .section-title');
    const honourRollTitle = document.querySelector('.honour-roll-section .section-title');

    // Handle Tab (Curriculum) Clicks
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            // Remove active class from all tabs
            tabs.forEach(t => t.classList.remove('active'));
            // Add active class to clicked tab
            tab.classList.add('active');
            
            // Optional: Simulate loading data
            simulateDataLoad();
        });
    });

    // Handle Pill (Academic Year) Clicks
    pills.forEach(pill => {
        pill.addEventListener('click', () => {
            // Remove active class from all pills
            pills.forEach(p => p.classList.remove('active'));
            // Add active class to clicked pill
            pill.classList.add('active');

            // Extract the year (e.g., "2024 - 2025") from the pill text
            let yearText = pill.textContent.replace(' (Latest)', '').trim();
            
            // Update section titles with the new year
            if (highlightsTitle) {
                highlightsTitle.textContent = `Result Highlights (${yearText})`;
            }
            if (honourRollTitle) {
                // Extract just the ending year for the class of text
                const endYear = yearText.split('-')[1].trim();
                honourRollTitle.textContent = `Class of ${endYear} Toppers`;
            }

            // Optional: Simulate loading data
            simulateDataLoad();
        });
    });

    // Helper to simulate data changing with a quick fade effect
    function simulateDataLoad() {
        const sectionsToFade = [
            document.querySelector('.highlights-grid'),
            document.querySelector('.honour-roll-grid'),
            document.querySelector('.table-wrapper'),
            document.querySelector('.downloads-list')
        ];

        sectionsToFade.forEach(section => {
            if (section) {
                section.style.opacity = '0.5';
                section.style.transition = 'opacity 0.3s ease';
                setTimeout(() => {
                    section.style.opacity = '1';
                }, 300);
            }
        });
    }
});
