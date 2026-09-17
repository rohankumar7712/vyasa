document.addEventListener('DOMContentLoaded', () => {
    const sections = document.querySelectorAll('.policy-section');
    const navLinks = document.querySelectorAll('.toc-link');

    // Create an Intersection Observer
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            // When a section comes into view
            if (entry.isIntersecting) {
                // Get the id of the intersecting section
                const id = entry.target.getAttribute('id');

                // Remove active class from all links
                navLinks.forEach(link => {
                    link.classList.remove('active');
                });

                // Add active class to the corresponding link
                const activeLink = document.querySelector(`.toc-link[href="#${id}"]`);
                if (activeLink) {
                    activeLink.classList.add('active');
                }
            }
        });
    }, {
        // Adjust the root margin to trigger when section is near the top
        rootMargin: '-20% 0px -70% 0px',
        threshold: 0
    });

    // Observe all sections
    sections.forEach(section => {
        observer.observe(section);
    });

    // Smooth scroll for TOC links (optional, for better UX)
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetSection = document.querySelector(targetId);
            
            if (targetSection) {
                // Scroll to section with a little offset for the sticky nav
                const yOffset = -120; 
                const y = targetSection.getBoundingClientRect().top + window.scrollY + yOffset;
                
                window.scrollTo({top: y, behavior: 'smooth'});
            }
        });
    });
});
