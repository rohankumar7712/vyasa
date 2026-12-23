// ========================================================
// DYNAMIC CAREERS & VACANCY LOADER
// Fetches published vacancies from MySQL & renders live cards
// ========================================================

document.addEventListener('DOMContentLoaded', () => {
    initCareersPage();
});

async function initCareersPage() {
    const facultyGrid = document.getElementById('facultyRolesGrid');
    const operationalGrid = document.getElementById('operationalRolesGrid');
    const athleticsGrid = document.getElementById('athleticsRolesGrid');

    const facultyCountEl = document.getElementById('facultyOpeningsCount');
    const adminCountEl = document.getElementById('adminOpeningsCount');
    const athleticsCountEl = document.getElementById('athleticsOpeningsCount');

    // Only run if career grids exist on the page
    if (!facultyGrid && !operationalGrid && !athleticsGrid) {
        return;
    }

    try {
        // Resolve API path relative to current URL
        const apiPath = window.location.pathname.includes('/frontend/') 
            ? 'api/get-jobs.php' 
            : 'api/get-jobs.php';

        const res = await fetch(apiPath);
        if (!res.ok) {
            // Try fallback path if 404
            const fallbackPath = '../api/get-jobs.php';
            const fallbackRes = await fetch(fallbackPath);
            if (!fallbackRes.ok) return;
            var data = await fallbackRes.json();
        } else {
            var data = await res.json();
        }

        if (!data || !data.success) return;

        // 1. Update Opportunities Section Counts
        if (facultyCountEl && data.counts) {
            facultyCountEl.innerHTML = `${data.counts.faculty} Openings &rarr;`;
        }
        if (adminCountEl && data.counts) {
            adminCountEl.innerHTML = `${data.counts.administrative} Openings &rarr;`;
        }
        if (athleticsCountEl && data.counts) {
            athleticsCountEl.innerHTML = `${data.counts.athletics} Openings &rarr;`;
        }

        // 2. Render Faculty Roles
        if (facultyGrid && data.categories && data.categories.faculty) {
            renderJobGrid(facultyGrid, data.categories.faculty, 'faculty');
        }

        // 3. Render Operational / Administrative Roles
        if (operationalGrid && data.categories && data.categories.administrative) {
            renderJobGrid(operationalGrid, data.categories.administrative, 'administrative');
        }

        // 4. Render Athletics Roles
        if (athleticsGrid && data.categories && data.categories.athletics) {
            renderJobGrid(athleticsGrid, data.categories.athletics, 'athletics');
        }

    } catch (err) {
        console.warn('Note: Could not refresh dynamic jobs live. Serving standard page vacancies.', err);
    }
}

// Render helper for each grid
function renderJobGrid(container, jobs, categoryType) {
    if (!jobs || jobs.length === 0) {
        container.innerHTML = `
            <div style="grid-column: 1 / -1; background: #ffffff; padding: 40px 24px; border-radius: 16px; text-align: center; border: 1px dashed #cbd5e1;">
                <p style="font-size: 15px; color: #64748b; margin-bottom: 12px; font-weight: 500;">Currently no active openings in this department.</p>
                <a href="#resumeModal" class="open-resume-btn" style="display: inline-flex; align-items: center; gap: 6px; font-size: 13.5px; font-weight: 700; color: #ea3636; text-decoration: none;">
                    Send your CV for future consideration &rarr;
                </a>
            </div>
        `;
        return;
    }

    container.innerHTML = jobs.map(job => {
        const dept = escapeHtml(job.department || 'GENERAL ACADEMIC');
        const type = escapeHtml(job.type || 'Full-Time');
        const title = escapeHtml(job.title || 'Role Opportunity');
        const location = escapeHtml(job.location || 'VIS Main Campus, Bengaluru');
        
        let rawExp = job.experience || '2+ Years';
        if (!rawExp.toLowerCase().includes('experience')) {
            rawExp = 'Experience Required: ' + rawExp;
        }
        const exp = escapeHtml(rawExp);

        // Department tag styling based on category
        let deptClass = 'job-department';
        let deptStyle = '';
        if (categoryType === 'administrative') {
            deptClass = 'job-department job-department-gold';
        } else if (categoryType === 'athletics') {
            deptStyle = 'style="color: #185a8a;"';
        }

        return `
            <div class="job-card">
                <div class="job-meta-top">
                    <span class="${deptClass}" ${deptStyle}>${dept}</span>
                    <span class="job-type-tag">${type}</span>
                </div>
                <h3 class="job-title">${title}</h3>
                <ul class="job-details-list">
                    <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                        ${location}
                    </li>
                    <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
                        ${exp}
                    </li>
                </ul>
                <a href="#resume" class="job-apply-btn" data-role="${title}" data-job-id="${job.id}">Apply for Role &rarr;</a>
            </div>
        `;
    }).join('');
}

// Global click delegation for all "Apply for Role" buttons across careers page
document.addEventListener('click', (e) => {
    const btn = e.target.closest('.job-apply-btn');
    if (!btn) return;

    e.preventDefault();
    const roleTitle = btn.getAttribute('data-role') || btn.closest('.job-card')?.querySelector('.job-title')?.textContent?.trim() || '';

    // Check if #resumeModal exists in DOM (mounted by main.js)
    const resumeModal = document.getElementById('resumeModal');
    if (resumeModal) {
        const deptSelect = document.getElementById('resumeDepartmentSelect');
        const roleChips = document.getElementById('resumeRoleChips');

        if (deptSelect && roleTitle) {
            // Check if option exists in select, else prepend it
            let optExists = Array.from(deptSelect.options).some(opt => opt.value === roleTitle);
            if (!optExists) {
                const opt = document.createElement('option');
                opt.value = roleTitle;
                opt.textContent = roleTitle;
                deptSelect.insertBefore(opt, deptSelect.firstChild);
            }
            deptSelect.value = roleTitle;

            // Highlight chip if applicable
            if (roleChips) {
                roleChips.querySelectorAll('.role-chip').forEach(chip => {
                    if (chip.getAttribute('data-val') === roleTitle) {
                        chip.classList.add('active');
                    } else {
                        chip.classList.remove('active');
                    }
                });
            }
        }

        resumeModal.classList.add('active');
        document.body.style.overflow = 'hidden';
    } else {
        // Fallback: scroll to inquiry or open enquiry modal
        const enquiryModal = document.getElementById('enquiryModal');
        if (enquiryModal) {
            enquiryModal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
    }
});

function escapeHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

