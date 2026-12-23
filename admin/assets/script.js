// Authentication is handled securely by PHP backend (admin/includes/auth-guard.php)

document.addEventListener('DOMContentLoaded', function() {
    // Chart.js Dynamic Multi-Mode Setup (Option A Area + Option B Combo)
    const chartCanvas = document.getElementById('enrollmentChart');
    if (chartCanvas) {
        const ctx = chartCanvas.getContext('2d');
        
        let currentYearKey = 'Academic Year 2026';
        let currentMode = 'area'; // 'area' (Option A: Spline Area) | 'combo' (Option B: Intake Bars + Trendline)
        let currentSeries = 'both'; // 'both' | 'school' | 'pu'
        let enrollmentChartInstance = null;

        function getChartConfiguration() {
            const store = window.vyasaDashboardData || {};
            const yearData = store[currentYearKey] || store['Academic Year 2026'] || {};
            const labels = yearData.labels || [];
            const schoolCum = yearData.school || [];
            const puCum = yearData.pu || [];
            const combinedCum = yearData.combined || [];

            const rawInq = yearData.raw_inquiries || {};
            const schoolIntake = rawInq.school || [];
            const puIntake = rawInq.pu || [];
            const combinedIntake = rawInq.combined || [];

            // Gradients for Area Mode
            const gradNavy = ctx.createLinearGradient(0, 0, 0, 300);
            gradNavy.addColorStop(0, 'rgba(0, 43, 127, 0.26)');
            gradNavy.addColorStop(1, 'rgba(0, 43, 127, 0.01)');

            const gradEmerald = ctx.createLinearGradient(0, 0, 0, 300);
            gradEmerald.addColorStop(0, 'rgba(16, 185, 129, 0.26)');
            gradEmerald.addColorStop(1, 'rgba(16, 185, 129, 0.01)');

            let datasets = [];
            let scales = {};

            if (currentMode === 'area') {
                // OPTION A: Multi-Stream Smooth Area Chart
                if (currentSeries === 'both' || currentSeries === 'school') {
                    datasets.push({
                        type: 'line',
                        label: 'Vyasa International School',
                        data: schoolCum,
                        borderColor: '#002b7f',
                        backgroundColor: gradNavy,
                        borderWidth: 2.5,
                        pointBackgroundColor: '#002b7f',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        fill: true,
                        tension: 0.38
                    });
                }
                if (currentSeries === 'both' || currentSeries === 'pu') {
                    datasets.push({
                        type: 'line',
                        label: 'Vyasa PU College',
                        data: puCum,
                        borderColor: '#10b981',
                        backgroundColor: gradEmerald,
                        borderWidth: 2.5,
                        pointBackgroundColor: '#10b981',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        fill: true,
                        tension: 0.38
                    });
                }

                scales = {
                    y: {
                        display: true,
                        beginAtZero: false,
                        grid: {
                            color: 'rgba(0,0,0,0.04)',
                            tickLength: 0,
                            borderDash: [5, 5]
                        },
                        ticks: {
                            color: '#94a3b8',
                            font: { size: 11 },
                            callback: function(value) {
                                return value >= 1000 ? (value / 1000).toFixed(1) + 'K' : value;
                            }
                        },
                        border: { display: false }
                    },
                    x: {
                        grid: { display: false, drawBorder: false },
                        ticks: {
                            color: '#64748b',
                            font: { family: "'Inter', sans-serif", size: 11, weight: '500' },
                            maxRotation: 0,
                            minRotation: 0,
                            autoSkip: true,
                            maxTicksLimit: 7
                        }
                    }
                };
            } else {
                // OPTION B: Monthly Intake Volume Bars + Cumulative Growth Trendline
                if (currentSeries === 'both') {
                    datasets.push({
                        type: 'bar',
                        label: 'School Intake',
                        data: schoolIntake,
                        yAxisID: 'yIntake',
                        backgroundColor: '#3b82f6',
                        borderRadius: 5,
                        barPercentage: 0.65,
                        categoryPercentage: 0.55
                    });
                    datasets.push({
                        type: 'bar',
                        label: 'PU College Intake',
                        data: puIntake,
                        yAxisID: 'yIntake',
                        backgroundColor: '#10b981',
                        borderRadius: 5,
                        barPercentage: 0.65,
                        categoryPercentage: 0.55
                    });
                    datasets.push({
                        type: 'line',
                        label: 'Total Cumulative Strength',
                        data: combinedCum,
                        yAxisID: 'yTotal',
                        borderColor: '#002b7f',
                        borderWidth: 2.8,
                        pointBackgroundColor: '#002b7f',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        fill: false,
                        tension: 0.32
                    });
                } else if (currentSeries === 'school') {
                    datasets.push({
                        type: 'bar',
                        label: 'School Monthly Intake',
                        data: schoolIntake,
                        yAxisID: 'yIntake',
                        backgroundColor: '#3b82f6',
                        borderRadius: 5,
                        barPercentage: 0.45,
                        categoryPercentage: 0.45
                    });
                    datasets.push({
                        type: 'line',
                        label: 'School Cumulative Strength',
                        data: schoolCum,
                        yAxisID: 'yTotal',
                        borderColor: '#002b7f',
                        borderWidth: 2.8,
                        pointBackgroundColor: '#002b7f',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        fill: false,
                        tension: 0.32
                    });
                } else {
                    datasets.push({
                        type: 'bar',
                        label: 'PU College Monthly Intake',
                        data: puIntake,
                        yAxisID: 'yIntake',
                        backgroundColor: '#10b981',
                        borderRadius: 5,
                        barPercentage: 0.45,
                        categoryPercentage: 0.45
                    });
                    datasets.push({
                        type: 'line',
                        label: 'PU College Cumulative Strength',
                        data: puCum,
                        yAxisID: 'yTotal',
                        borderColor: '#059669',
                        borderWidth: 2.8,
                        pointBackgroundColor: '#059669',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        fill: false,
                        tension: 0.32
                    });
                }

                scales = {
                    yIntake: {
                        type: 'linear',
                        position: 'left',
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Monthly Intake',
                            color: '#94a3b8',
                            font: { size: 10, weight: '600' }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.04)',
                            tickLength: 0,
                            borderDash: [5, 5]
                        },
                        ticks: {
                            color: '#94a3b8',
                            font: { size: 10 }
                        },
                        border: { display: false }
                    },
                    yTotal: {
                        type: 'linear',
                        position: 'right',
                        beginAtZero: false,
                        title: {
                            display: true,
                            text: 'Total Enrollment',
                            color: '#94a3b8',
                            font: { size: 10, weight: '600' }
                        },
                        grid: { display: false },
                        ticks: {
                            color: '#94a3b8',
                            font: { size: 10 },
                            callback: function(value) {
                                return value >= 1000 ? (value / 1000).toFixed(1) + 'K' : value;
                            }
                        },
                        border: { display: false }
                    },
                    x: {
                        grid: { display: false, drawBorder: false },
                        ticks: {
                            color: '#64748b',
                            font: { family: "'Inter', sans-serif", size: 11, weight: '500' },
                            maxRotation: 0,
                            minRotation: 0,
                            autoSkip: true,
                            maxTicksLimit: 7
                        }
                    }
                };
            }

            return { labels, datasets, scales };
        }

        function renderDashboardChart() {
            const config = getChartConfiguration();

            if (enrollmentChartInstance) {
                enrollmentChartInstance.destroy();
            }

            enrollmentChartInstance = new Chart(ctx, {
                data: {
                    labels: config.labels,
                    datasets: config.datasets
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            align: 'end',
                            labels: {
                                usePointStyle: true,
                                boxWidth: 7,
                                boxHeight: 7,
                                padding: 14,
                                font: { size: 11, family: "'Inter', sans-serif", weight: '500' },
                                color: '#475569'
                            }
                        },
                        tooltip: {
                            backgroundColor: '#ffffff',
                            titleColor: '#0f172a',
                            bodyColor: '#334155',
                            borderColor: '#e2e8f0',
                            borderWidth: 1,
                            padding: 12,
                            boxPadding: 4,
                            usePointStyle: true,
                            callbacks: {
                                label: function(context) {
                                    const lbl = context.dataset.label || '';
                                    const val = context.parsed.y ? context.parsed.y.toLocaleString() : context.raw;
                                    return ` ${lbl}: ${val}`;
                                }
                            }
                        }
                    },
                    scales: config.scales,
                    layout: {
                        padding: { left: 4, right: 4, top: 4, bottom: 4 }
                    }
                }
            });
        }

        // Initial render
        renderDashboardChart();

        // 1. Chart Visualization Mode Switcher (Option A vs Option B)
        const modeButtons = document.querySelectorAll('#chartModeToggle .toggle-btn');
        modeButtons.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                modeButtons.forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                currentMode = this.getAttribute('data-chart-mode') || 'area';
                
                const subtitle = document.getElementById('chartSubtitle');
                if (subtitle) {
                    if (currentMode === 'area') {
                        subtitle.textContent = 'Comparative multi-series growth curves for Vyasa institutions';
                    } else {
                        subtitle.textContent = 'Monthly intake volume bars with cumulative enrollment trendline';
                    }
                }

                renderDashboardChart();
            });
        });

        // 2. Institution Series Filter Switcher
        const seriesButtons = document.querySelectorAll('#chartSeriesToggle .toggle-btn');
        seriesButtons.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                seriesButtons.forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                currentSeries = this.getAttribute('data-chart-series') || 'both';
                renderDashboardChart();
            });
        });

        // 3. Update Chart on Academic Year change
        function updateChartUI() {
            renderDashboardChart();
        }

        // Academic Year Dropdown Selection & Real-Time Filter
        const yearDropdownItems = document.querySelectorAll('#chartYearDropdown .custom-dropdown-item');
        yearDropdownItems.forEach(item => {
            item.addEventListener('click', function(e) {
                e.stopPropagation();
                const yearVal = this.getAttribute('data-value') || this.querySelector('span')?.textContent.trim() || this.textContent.trim();
                currentYearKey = yearVal;
                
                // Update dropdown active state
                yearDropdownItems.forEach(el => el.classList.remove('active'));
                this.classList.add('active');

                // Update button text
                const parentBtn = document.querySelector('.year-filter-btn .selected-text');
                if (parentBtn) parentBtn.textContent = yearVal;

                // Close dropdown
                const menu = document.getElementById('chartYearDropdown');
                const btn = document.querySelector('.year-filter-btn');
                if (menu) menu.classList.remove('active');
                if (btn) btn.classList.remove('active');

                // Update Chart
                updateChartUI();

                // Update KPI Cards dynamically
                if (store && store[yearVal] && store[yearVal].kpi) {
                    const kpi = store[yearVal].kpi;
                    const inqVal = document.getElementById('kpiInquiriesVal');
                    const inqDesc = document.getElementById('kpiInquiriesDesc');
                    const visVal = document.getElementById('kpiVisitsVal');
                    const visDesc = document.getElementById('kpiVisitsDesc');
                    const circVal = document.getElementById('kpiCircularsVal');
                    const circDesc = document.getElementById('kpiCircularsDesc');
                    const jobsVal = document.getElementById('kpiJobsVal');
                    const jobsDesc = document.getElementById('kpiJobsDesc');

                    if (inqVal && kpi.inquiries) inqVal.textContent = kpi.inquiries.val;
                    if (inqDesc && kpi.inquiries) inqDesc.innerHTML = kpi.inquiries.desc;
                    if (visVal && kpi.visits) visVal.textContent = kpi.visits.val;
                    if (visDesc && kpi.visits) visDesc.innerHTML = kpi.visits.desc;
                    if (circVal && kpi.circulars) circVal.textContent = kpi.circulars.val;
                    if (circDesc && kpi.circulars) circDesc.innerHTML = kpi.circulars.desc;
                    if (jobsVal && kpi.jobs) jobsVal.textContent = kpi.jobs.val;
                    if (jobsDesc && kpi.jobs) jobsDesc.innerHTML = kpi.jobs.desc;
                }

                // Filter Recent Activity Table rows by year if applicable
                const activityRows = document.querySelectorAll('.activity-table tbody tr');
                activityRows.forEach(row => {
                    const timeCell = row.querySelector('.timestamp');
                    if (!timeCell) return;
                    if (yearVal === 'All Time') {
                        row.style.display = '';
                    } else if (yearVal === 'Academic Year 2026') {
                        row.style.display = timeCell.textContent.includes('2026') ? '' : 'none';
                    } else if (yearVal === 'Academic Year 2025') {
                        row.style.display = timeCell.textContent.includes('2025') ? '' : 'none';
                    }
                });
            });
        });
    }

    // --- Header Global Search Filter ---
    window.filterAdminContent = function(query) {
        const q = (query || '').toLowerCase().trim();
        const rows = document.querySelectorAll('.activity-table tbody tr');
        if (!rows || rows.length === 0) return;

        let matchCount = 0;
        rows.forEach(row => {
            if (row.querySelector('td[colspan]')) return;
            const text = row.textContent.toLowerCase();
            if (!q || text.includes(q)) {
                row.style.display = '';
                matchCount++;
            } else {
                row.style.display = 'none';
            }
        });

        let noResultRow = document.getElementById('search-no-results-row');
        const tbody = document.querySelector('.activity-table tbody');
        if (matchCount === 0 && q !== '') {
            if (!noResultRow && tbody) {
                noResultRow = document.createElement('tr');
                noResultRow.id = 'search-no-results-row';
                noResultRow.innerHTML = '<td colspan="5" style="text-align: center; padding: 24px; color: #94a3b8;"><i class="fa-solid fa-magnifying-glass" style="margin-right: 6px;"></i> No inquiries match "<strong>' + q.replace(/</g, '&lt;') + '</strong>".</td>';
                tbody.appendChild(noResultRow);
            }
        } else if (noResultRow) {
            noResultRow.remove();
        }
    };

    // --- Modal Logic ---
    const addEducatorModal = document.getElementById('addEducatorModal');
    const openAddEducatorBtn = document.getElementById('openAddEducatorModal');
    const closeAddEducatorBtn = document.getElementById('closeAddEducatorModal');
    const cancelAddEducatorBtn = document.getElementById('cancelAddEducator');

    if (addEducatorModal && openAddEducatorBtn) {
        openAddEducatorBtn.addEventListener('click', () => {
            addEducatorModal.classList.add('active');
        });

        const closeModal = () => {
            addEducatorModal.classList.remove('active');
        };

        if (closeAddEducatorBtn) closeAddEducatorBtn.addEventListener('click', closeModal);
        if (cancelAddEducatorBtn) cancelAddEducatorBtn.addEventListener('click', closeModal);

        // Close on overlay click
        addEducatorModal.addEventListener('click', (e) => {
            if (e.target === addEducatorModal) {
                closeModal();
            }
        });
    }
    // Sidebar Collapse Logic
    const collapseBtns = document.querySelectorAll('.collapse-menu-btn');
    if (collapseBtns) {
        collapseBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                document.body.classList.toggle('sidebar-collapsed');
            });
        });
    }

    // --- Settings Page Tab Logic ---
    const settingsSidebarLinks = document.querySelectorAll('.settings-sidebar-nav li[data-target]');
    const settingsSections = document.querySelectorAll('.settings-section');

    if (settingsSidebarLinks.length > 0) {
        settingsSidebarLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Remove active class from all links
                settingsSidebarLinks.forEach(l => l.classList.remove('active'));
                
                // Add active class to clicked link
                this.classList.add('active');
                
                // Hide all sections
                settingsSections.forEach(section => {
                    section.style.display = 'none';
                    section.classList.remove('active');
                });
                
                // Show target section
                const targetId = this.getAttribute('data-target');
                const targetSection = document.getElementById(targetId);
                if (targetSection) {
                    targetSection.style.display = 'block';
                    // We can use a tiny timeout to allow display:block to apply before adding class for animation
                    setTimeout(() => {
                        targetSection.classList.add('active');
                    }, 10);
                }
            });
        });
    }

    // Profile Dropdown Logic
    const profileContainer = document.querySelector('.profile-dropdown-container');
    const profileDropdownMenu = document.querySelector('.profile-dropdown-menu');
    
    if (profileContainer && profileDropdownMenu) {
        profileContainer.addEventListener('click', function(e) {
            e.stopPropagation();
            profileDropdownMenu.classList.toggle('active');
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!profileContainer.contains(e.target)) {
                profileDropdownMenu.classList.remove('active');
            }
        });
    }

    // Notification Dropdown Logic
    const notificationContainer = document.querySelector('.notification-dropdown-container');
    const notificationDropdownMenu = document.querySelector('.notification-dropdown-menu');
    
    if (notificationContainer && notificationDropdownMenu) {
        const notificationBtn = notificationContainer.querySelector('.notification-btn');
        notificationBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            notificationDropdownMenu.classList.toggle('active');
            // Close profile dropdown if open
            if (profileDropdownMenu) profileDropdownMenu.classList.remove('active');
        });
        
        // Update profile container to close notification dropdown when clicked
        if (profileContainer) {
            profileContainer.addEventListener('click', function() {
                notificationDropdownMenu.classList.remove('active');
            });
        }
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!notificationContainer.contains(e.target)) {
                notificationDropdownMenu.classList.remove('active');
            }
        });
    }

    // Sidebar Submenu Logic
    const sidebarSubmenus = document.querySelectorAll('.sidebar-nav li.menu-item-has-children > a');
    
    sidebarSubmenus.forEach(menu => {
        menu.addEventListener('click', function(e) {
            e.preventDefault();
            const parentLi = this.parentElement;
            const subMenu = parentLi.querySelector('.sub-menu');
            
            // Toggle open class for chevron rotation
            parentLi.classList.toggle('open');
            
            // Toggle visibility of submenu
            if (subMenu) {
                subMenu.classList.toggle('open');
            }
        });
    });

    // Active State and Auto-Expand based on URL
    const currentPath = window.location.pathname;
    const pageName = currentPath.split('/').pop() || 'dashboard.html';

    // Active state is rendered by PHP in admin-sidebar.php
    // Preserve PHP-rendered active classes

    // --- Mobile Sidebar Toggle Logic ---
    // Inject Mobile Menu Button and Overlay dynamically to apply to all pages
    const headerLeft = document.querySelector('.header-left');
    let mobileMenuBtn = document.querySelector('.mobile-menu-btn');
    let sidebarOverlay = document.querySelector('.sidebar-overlay');

    if (headerLeft && !mobileMenuBtn) {
        mobileMenuBtn = document.createElement('button');
        mobileMenuBtn.className = 'mobile-menu-btn';
        mobileMenuBtn.innerHTML = '<i class="fa-solid fa-bars"></i>';
        
        // Insert before title
        headerLeft.insertBefore(mobileMenuBtn, headerLeft.firstChild);
        
        // Align items
        headerLeft.style.display = 'flex';
        headerLeft.style.alignItems = 'center';
        headerLeft.style.gap = '8px';
    }

    if (!sidebarOverlay) {
        sidebarOverlay = document.createElement('div');
        sidebarOverlay.className = 'sidebar-overlay';
        document.body.appendChild(sidebarOverlay);
    }

    const mainSidebar = document.querySelector('.sidebar');
    
    if (mobileMenuBtn && mainSidebar) {
        mobileMenuBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            mainSidebar.classList.add('mobile-open');
            sidebarOverlay.classList.add('active');
            document.body.style.overflow = 'hidden'; // Prevent scrolling when menu is open
        });
        
        sidebarOverlay.addEventListener('click', function() {
            mainSidebar.classList.remove('mobile-open');
            sidebarOverlay.classList.remove('active');
            document.body.style.overflow = '';
        });
    }

    // --- Logout Logic handled via PHP backend (admin/logout.php) ---

    // --- Custom Dropdown and Filters Logic ---
    const customDropdownBtns = document.querySelectorAll('.custom-dropdown-btn');
    
    if (customDropdownBtns.length > 0) {
        customDropdownBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                const dropdownId = this.getAttribute('data-dropdown');
                const menu = document.getElementById(dropdownId);
                
                // Close all other dropdowns
                document.querySelectorAll('.custom-dropdown-menu').forEach(m => {
                    if (m !== menu) m.classList.remove('active');
                });
                document.querySelectorAll('.custom-dropdown-btn').forEach(b => {
                    if (b !== this) b.classList.remove('active');
                });
                
                // Toggle current
                if (menu) {
                    menu.classList.toggle('active');
                    this.classList.toggle('active');
                }
            });
        });
        
        // Handle item selection
        const dropdownItems = document.querySelectorAll('.custom-dropdown-item');
        dropdownItems.forEach(item => {
            item.addEventListener('click', function(e) {
                e.stopPropagation();
                const menu = this.closest('.custom-dropdown-menu');
                const btn = menu.previousElementSibling;
                const textSpan = btn.querySelector('.selected-text');
                
                if (textSpan) {
                    textSpan.textContent = this.textContent;
                }
                
                menu.classList.remove('active');
                btn.classList.remove('active');

                // If inside a toolbar, trigger table filtering
                const toolbar = this.closest('.table-toolbar');
                if (toolbar) {
                    // Quick dispatch event to trigger the clearFilterBtns logic or we can just 
                    // dispatch a custom event on the toolbar. 
                    // Better yet, just call a generic function if we can.
                    const event = new Event('filterChange');
                    toolbar.dispatchEvent(event);
                }
            });
        });
        
        // Close when clicking outside
        document.addEventListener('click', function() {
            document.querySelectorAll('.custom-dropdown-menu').forEach(m => m.classList.remove('active'));
            document.querySelectorAll('.custom-dropdown-btn').forEach(b => b.classList.remove('active'));
        });
    }

    // Segment Control Logic
    const segmentBtns = document.querySelectorAll('.segment-btn');
    if (segmentBtns.length > 0) {
        segmentBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const container = this.closest('.segment-control');
                container.querySelectorAll('.segment-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
            });
        });
    }

    // --- Toggle Group Logic (e.g. School / PU College / All) ---
    const toggleBtns = document.querySelectorAll('.toggle-btn');
    if (toggleBtns.length > 0) {
        toggleBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const group = this.closest('.toggle-group');
                if (group) {
                    group.querySelectorAll('.toggle-btn').forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                }
            });
        });
    }

    // --- Generic Table Filtering Logic ---
    const searchInputs = document.querySelectorAll('.toolbar-search input');
    const selectFilters = document.querySelectorAll('.toolbar-select select');
    const clearFilterBtns = document.querySelectorAll('.btn-clear-filters');
    const toolbars = document.querySelectorAll('.table-toolbar');

    function filterTable(toolbar) {
        // Find the adjacent or closest data-table container
        let tableContainer = toolbar.nextElementSibling;
        let dataTable = null;
        
        if (tableContainer && tableContainer.querySelector('.data-table')) {
            dataTable = tableContainer.querySelector('.data-table');
        } else {
            const section = toolbar.closest('section') || toolbar.parentElement;
            if (section) dataTable = section.querySelector('.data-table');
        }

        if (!dataTable) return;

        const searchInput = toolbar.querySelector('.toolbar-search input');
        const searchText = searchInput ? searchInput.value.toLowerCase() : '';
        
        const selects = toolbar.querySelectorAll('.toolbar-select select');
        let filterValues = Array.from(selects).map(s => s.value.toLowerCase());

        const customDropdowns = toolbar.querySelectorAll('.custom-dropdown-btn .selected-text');
        filterValues = filterValues.concat(Array.from(customDropdowns).map(span => span.textContent.toLowerCase().trim()));

        const rows = dataTable.querySelectorAll('tbody tr');
        rows.forEach(row => {
            let textMatch = true;
            let selectMatch = true;

            if (searchText) {
                textMatch = row.textContent.toLowerCase().includes(searchText);
            }

            filterValues.forEach(val => {
                // Ignore placeholder and non-filtering options
                if (val && !val.startsWith('all ') && val !== 'last modified' && !val.startsWith('department: all') && !val.startsWith('status: all') && !val.startsWith('sort: ') && val !== 'academic year' && val !== 'newest first' && val !== 'oldest first') {
                    if (!row.textContent.toLowerCase().includes(val)) {
                        selectMatch = false;
                    }
                }
            });

            if (textMatch && selectMatch) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    toolbars.forEach(toolbar => {
        toolbar.addEventListener('filterChange', () => filterTable(toolbar));
    });

    searchInputs.forEach(input => {
        input.addEventListener('input', function() {
            const toolbar = this.closest('.table-toolbar');
            if (toolbar) filterTable(toolbar);
        });
    });

    selectFilters.forEach(select => {
        select.addEventListener('change', function() {
            const toolbar = this.closest('.table-toolbar');
            if (toolbar) filterTable(toolbar);
        });
    });

    clearFilterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const toolbar = this.closest('.table-toolbar');
            if (toolbar) {
                const searchInput = toolbar.querySelector('.toolbar-search input');
                if (searchInput) searchInput.value = '';
                
                const selects = toolbar.querySelectorAll('.toolbar-select select');
                selects.forEach(s => s.selectedIndex = 0);
                
                const customDropdowns = toolbar.querySelectorAll('.custom-dropdown');
                customDropdowns.forEach(dropdown => {
                    const firstItem = dropdown.querySelector('.custom-dropdown-item');
                    const selectedText = dropdown.querySelector('.selected-text');
                    if (firstItem && selectedText) {
                        selectedText.textContent = firstItem.textContent;
                    }
                });
                
                filterTable(toolbar);
            }
        });
    });

    // Global Search Ctrl+K Shortcut
    window.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && (e.key === 'k' || e.key === 'K')) {
            e.preventDefault();
            const searchInput = document.getElementById('adminGlobalSearchInput');
            if (searchInput) {
                searchInput.focus();
                searchInput.select();
            }
        }
    });

});
