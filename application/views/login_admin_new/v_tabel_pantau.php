<?php $this->load->view('login_admin_new/_partials/head'); ?>
<body class="alt-menu sidebar-noneoverflow">
<?php $this->load->view('login_admin_new/_partials/header'); ?>

<div class="main-container sidebar-closed sbar-open" id="container">
    <div class="overlay"></div>
    <div class="cs-overlay"></div>
    <div class="search-overlay"></div>
    <?php $this->load->view('login_admin_new/_partials/topbar'); ?>

    <div id="content" class="main-content" style="background-color: var(--bg-color); min-height: 100vh;">
        
        <div class="layout-px-spacing mt-4" style="padding: 0 30px;">
            
<!-- Theme Toggle Button -->
<button class="theme-toggle" id="theme-toggle" title="Toggle Dark Mode">
    <i class="flaticon-moon"></i> 🌓
</button>


        <!-- Global Stats Ticker -->
        <div class="ticker-container">
            <div class="ticker-wrapper">
                <div class="ticker-track" id="ticker-track">
                    <!-- Content populated by JS -->
                </div>
            </div>
        </div>

        <!-- Hero Section / Highlights -->
        <div class="hero-section">
            <div class="hero-card">
                <div class="card-title">Total Peminat <span class="arrow">›</span></div>
                <div class="card-value"><span id="total-peminat">25.4K</span> <span class="percent-change down"
                        id="total-peminat-growth">▼ 1.2%</span></div>
                <div class="mini-chart" id="chart-peminat"></div>
            </div>
            <div class="hero-card">
                <div class="card-title">Rata-rata Passing Grade <span class="arrow">›</span></div>
                <div class="card-value"><?= isset($passing_grade) ? number_format((float)$passing_grade, 1) : 685 ?> <span class="percent-change up">▲ 0.5%</span></div>
                <div class="mini-chart" id="chart-grade"></div>
            </div>
            <div class="hero-card">
                <div class="card-title">Tingkat Persaingan <span class="arrow">›</span></div>
                <div class="gauge-container">
                    <div class="gauge-value">78</div>
                    <div class="gauge-label">Sangat Ketat</div>
                    <div class="gauge-bar">
                        <div class="gauge-fill" style="width: 78%; background: #ea3943;"></div>
                    </div>
                </div>
            </div>
            <div class="hero-card">
                <div class="card-title">Asal Pendaftar <span class="arrow">›</span></div>
                <div class="registration-stats">
                    <div class="stat-row">
                        <span class="stat-label">SMA</span>
                        <span class="stat-value" id="count-sma">30</span>
                    </div>
                    <div class="stat-bar">
                        <div class="stat-fill" id="bar-sma" style="width: 10.1%"></div>
                    </div>

                    <div class="stat-row">
                        <span class="stat-label">SMK</span>
                        <span class="stat-value" id="count-smk">137</span>
                    </div>
                    <div class="stat-bar">
                        <div class="stat-fill" id="bar-smk" style="width: 46.3%"></div>
                    </div>

                    <div class="stat-row">
                        <span class="stat-label">Lainnya</span>
                        <span class="stat-value" id="count-other">94</span>
                    </div>
                    <div class="stat-bar">
                        <div class="stat-fill" id="bar-other" style="width: 31.8%"></div>
                    </div>

                    <div class="stat-row">
                        <span class="stat-label">Universitas</span>
                        <span class="stat-value" id="count-uni">35</span>
                    </div>
                    <div class="stat-bar">
                        <div class="stat-fill" id="bar-uni" style="width: 11.8%; background: #9b59b6;"></div>
                    </div>
                </div>
            </div>
            <div class="hero-card wide-card">
                <div class="card-title">Prodi Pendaftar Terbanyak <span class="badge">Top 3</span></div>
                <div id="top-prodi-list" class="top-prodi-list">
                    <!-- Top 3 items will be injected here -->
                </div>
            </div>
        </div>

        <div class="market-header">
            <h2>Peringkat Program Studi Berdasarkan Growth</h2>
            <div class="filters">
                <?php $currentMonthIndex = (int) date('n') - 1; ?>
                <select id="monthFilter" class="filter-dropdown">
                    <option value="0" <?= $currentMonthIndex === 0 ? 'selected' : ''; ?>>Januari</option>
                    <option value="1" <?= $currentMonthIndex === 1 ? 'selected' : ''; ?>>Februari</option>
                    <option value="2" <?= $currentMonthIndex === 2 ? 'selected' : ''; ?>>Maret</option>
                    <option value="3" <?= $currentMonthIndex === 3 ? 'selected' : ''; ?>>April</option>
                    <option value="4" <?= $currentMonthIndex === 4 ? 'selected' : ''; ?>>Mei</option>
                    <option value="5" <?= $currentMonthIndex === 5 ? 'selected' : ''; ?>>Juni</option>
                    <option value="6" <?= $currentMonthIndex === 6 ? 'selected' : ''; ?>>Juli</option>
                    <option value="7" <?= $currentMonthIndex === 7 ? 'selected' : ''; ?>>Agustus</option>
                    <option value="8" <?= $currentMonthIndex === 8 ? 'selected' : ''; ?>>September</option>
                    <option value="9" <?= $currentMonthIndex === 9 ? 'selected' : ''; ?>>Oktober</option>
                    <option value="10" <?= $currentMonthIndex === 10 ? 'selected' : ''; ?>>November</option>
                    <option value="11" <?= $currentMonthIndex === 11 ? 'selected' : ''; ?>>Desember</option>
                </select>
            </div>
        </div>

        <div class="table-container">
            <table class="market-table">
                <thead>
                    <tr>
                        <th rowspan="2" class="sticky-col">#</th>
                        <th rowspan="2" class="sticky-col name-col">Nama Prodi</th>
                        <th colspan="2" class="text-center">2025/2026</th>
                        <th colspan="2" class="text-center">2026/2027</th>
                        <th colspan="2" class="text-center">Growth (YoY)</th>
                        <th rowspan="2">Grafik Growth YoY</th>
                    </tr>
                    <tr>
                        <th>
                            <button type="button" class="sort-trigger" data-sort-key="year25_awal">
                                Daftar Awal <span class="sort-indicator">↕</span>
                            </button>
                        </th>
                        <th>
                            <button type="button" class="sort-trigger" data-sort-key="year25_ulang">
                                Daftar Ulang <span class="sort-indicator">↕</span>
                            </button>
                        </th>
                        <th>
                            <button type="button" class="sort-trigger" data-sort-key="year26_awal">
                                Daftar Awal <span class="sort-indicator">↕</span>
                            </button>
                        </th>
                        <th>
                            <button type="button" class="sort-trigger" data-sort-key="year26_ulang">
                                Daftar Ulang <span class="sort-indicator">↕</span>
                            </button>
                        </th>
                        <th>
                            <button type="button" class="sort-trigger" data-sort-key="growth_awal">
                                Daftar Awal % <span class="sort-indicator">↕</span>
                            </button>
                        </th>
                        <th>
                            <button type="button" class="sort-trigger" data-sort-key="growth_ulang">
                                Daftar Ulang % <span class="sort-indicator">↕</span>
                            </button>
                        </th>
                    </tr>
                </thead>
                <tbody id="prodi-list">
                    <!-- Data will be injected here via JS -->
                </tbody>
                <tfoot id="table-footer">
                    <!-- Totals will be injected here via JS -->
                </tfoot>
            </table>
        </div>
    
        </div>
        
        <?php $this->load->view('login_admin_new/_partials/footer'); ?>
    </div>
</div>

<?php $this->load->view('login_admin_new/_partials/script'); ?>

<!-- CONTOH UI STYLES -->
<style>
/* Adjust body conflict styles to isolate to main-content specifically */
#content.main-content {
    font-family: 'Inter', sans-serif;
    color: var(--text-primary);
}

/* Force CI defaults to respect our theme */
body { font-family: var(--font-family) !important; background-color: var(--bg-color) !important; color: var(--text-primary) !important; }
.main-container { background-color: transparent !important; }
.header-container, .topbar-nav.header, .navbar { background: var(--card-bg) !important; border-bottom: 1px solid var(--border-color) !important; }

:root {
    --bg-color: #f8f9fa;
    --card-bg: #ffffff;
    --text-primary: #1e293b;
    --text-secondary: #64748b;
    --accent-blue: #3861fb;
    --accent-green: #16c784;
    --accent-red: #ea3943;
    --border-color: #e2e8f0;
    --hover-color: #f1f5f9;
    --font-family: 'Inter', sans-serif;
}
[data-theme="dark"] {
    --bg-color: #0d1421;
    --card-bg: #171924;
    --text-primary: #ffffff;
    --text-secondary: #a1a5b7;
    --border-color: #222531;
    --hover-color: #1f222e;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: var(--font-family);
    background-color: var(--bg-color);
    color: var(--text-primary);
    line-height: 1.5;
    -webkit-font-smoothing: antialiased;
}

a {
    text-decoration: none;
    color: inherit;
}

/* Navbar */
.navbar {
    background-color: var(--bg-color);
    border-bottom: 1px solid var(--border-color);
    padding: 1rem 2rem;
    position: sticky;
    top: 0;
    z-index: 100;
    background: rgba(13, 20, 33, 0.85);
    backdrop-filter: blur(10px);
}

/* Keep profile dropdown above topbar on this page */
body > header.header.navbar {
    position: relative;
    isolation: isolate;
    z-index: 3100 !important;
}

body > header.header.navbar .navbar-item .nav-item.user-profile-dropdown .dropdown-menu,
body > header.header.navbar .navbar-item .nav-item.user-profile-dropdown .dropdown-menu.show {
    z-index: 3200 !important;
}

body > .main-container .topbar-nav.header.navbar {
    position: relative;
    z-index: 1200 !important;
}

.nav-container {
    max-width: 1400px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.logo {
    display: flex;
    align-items: center;
    font-weight: 700;
    font-size: 1.2rem;
    gap: 0.5rem;
}

.logo-icon {
    width: 32px;
    height: 32px;
    background: var(--accent-blue);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

.nav-links {
    display: flex;
    gap: 2rem;
    font-weight: 600;
    font-size: 0.9rem;
}

.nav-links a {
    color: var(--text-primary);
    transition: color 0.2s;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.nav-links a:hover,
.nav-links a.active {
    color: var(--accent-blue);
}

.nav-links a i {
    font-size: 0.9rem;
}

.nav-actions {
    display: flex;
    gap: 1rem;
    align-items: center;
}

.search-bar {
    background: var(--card-bg);
    border-radius: 8px;
    padding: 0.5rem 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    border: 1px solid var(--border-color);
}

.search-bar input {
    background: transparent;
    border: none;
    color: var(--text-primary);
    outline: none;
    width: 200px;
}

.btn-connect {
    background: var(--accent-blue);
    color: white;
    border: none;
    padding: 0.6rem 1.2rem;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: opacity 0.2s;
}

.btn-connect:hover {
    opacity: 0.9;
}

.btn-account {
    background-color: var(--accent-blue);
    color: white;
    border: none;
    padding: 0.6rem 1.2rem;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: opacity 0.2s;
    font-size: 0.9rem;
}

.btn-account:hover {
    opacity: 0.9;
}

/* Main Content */
.main-content {
    max-width: 1400px;
    margin: 2rem auto;
    padding: 0 1rem;
}

/* Global Stats */
.global-stats {
    display: flex;
    gap: 2rem;
    margin-bottom: 2rem;
    font-size: 0.85rem;
    color: var(--text-secondary);
    padding-bottom: 1rem;
    border-bottom: 1px solid var(--border-color);
}

.stat-item .value {
    color: var(--accent-blue);
    font-weight: 600;
    margin-left: 0.3rem;
}

.stat-item .monitor-green {
    color: var(--accent-green);
}

.stat-item .indicator {
    font-size: 0.75rem;
    vertical-align: middle;
}

/* Market Header */
.market-header {
    display: flex;
    justify-content: flex-start;
    align-items: center;
    margin-bottom: 1.5rem;
    gap: 1.5rem;
}

.market-header h2 {
    font-size: 1.5rem;
    margin-bottom: 1rem;
}

.filters {
    display: flex;
    gap: 0.5rem;
}

.filter-btn {
    background: var(--card-bg);
    /* Use card-bg instead transparent/variable issues */
    border: 1px solid var(--border-color);
    color: var(--text-primary);
    padding: 0.4rem 0.8rem;
    border-radius: 20px;
    cursor: pointer;
    font-size: 0.85rem;
    font-weight: 600;
}

.filter-btn.active {
    background: var(--hover-color);
    color: var(--accent-blue);
    border-color: var(--accent-blue);
}

/* Table */
.table-container {
    overflow-x: auto;
    border-radius: 8px;
    /* Smooth corners */
    /* Remove background so table rows can have their own bg or transparency */
}

.market-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1000px;
    font-size: 0.9rem;
}

.market-table th {
    text-align: right;
    padding: 1rem;
    color: var(--text-secondary);
    font-weight: 600;
    border-bottom: 1px solid var(--border-color);
    font-size: 0.8rem;
    vertical-align: bottom;
    /* Align multi-row headers */
}

.text-center {
    text-align: center !important;
}

.filter-dropdown {
    background: var(--card-bg);
    color: var(--text-primary);
    border: 1px solid var(--border-color);
    padding: 0.5rem 1rem;
    border-radius: 8px;
    font-family: var(--font-family);
    cursor: pointer;
    outline: none;
}

.filter-dropdown:focus {
    border-color: var(--accent-blue);
}

.market-table th:first-child,
.market-table th:nth-child(2) {
    text-align: left;
}

.sort-trigger {
    border: 0;
    background: transparent;
    color: inherit;
    font: inherit;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    cursor: pointer;
}

.sort-trigger:hover {
    color: var(--accent-blue);
}

.sort-trigger.active {
    color: var(--accent-blue);
}

.sort-indicator {
    font-size: 0.75rem;
    line-height: 1;
}

.market-table td {
    padding: 0.35rem 0.75rem;
    font-size: 0.9rem;
    border-bottom: 1px solid var(--border-color);
    vertical-align: middle;
    text-align: right;
}

.market-table tr:hover {
    background-color: var(--hover-color);
}

.market-table td:first-child,
.market-table td:nth-child(2) {
    text-align: left;
}

.prodi-name-container {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

/* Footer styling */
.market-table tfoot tr {
    background-color: var(--card-bg);
    border-top: 2px solid var(--border-color);
    position: sticky;
    bottom: 0;
    z-index: 10;
}

.market-table tfoot td {
    padding: 1rem;
    font-weight: 700;
    color: var(--text-primary);
    border-top: 2px solid var(--accent-blue);
    /* Highlight the total row */
}

/* Sticky Columns */
.sticky-col {
    position: sticky;
    left: 0;
    background-color: var(--bg-color);
    z-index: 2;
}

.market-table td:first-child {
    position: sticky;
    left: 0;
    background-color: inherit;
    /* Matches row bg */
}

.market-table td:nth-child(2) {
    position: sticky;
    /* Adjust this value based on the width of the first column (#) */
    left: 50px;
    background-color: inherit;
    z-index: 1;
    /* Ensure it stays above scrolled content */
}

.rank-col {
    color: var(--text-secondary);
    width: 50px;
}

.coin-info {
    display: flex;
    align-items: center;
    gap: 0.8rem;
}

.coin-icon {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    object-fit: cover;
    background: #333;
    /* Fallback */
}

.coin-name {
    font-weight: 700;
    color: var(--text-primary);
}

.coin-symbol {
    color: var(--text-secondary);
    font-weight: 500;
    margin-left: 0.5rem;
    font-size: 0.8rem;
}

.price-text {
    font-weight: 600;
}

.percent-change {
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 0.2rem;
}

.up {
    color: var(--accent-green);
}

.down {
    color: var(--accent-red);
}

.volume-col {
    color: var(--text-secondary);
    font-size: 0.85rem;
}

.volume-fiat {
    display: block;
    color: var(--text-primary);
    font-weight: 500;
}

.sparkline {
    width: 140px;
    height: 40px;
}

/* Hero Section */
.hero-section {
    display: flex;
    gap: 1rem;
    margin-bottom: 2rem;
    overflow-x: auto;
    padding-bottom: 1rem;
    /* For scrollbar space */
}

.hero-card {
    background: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 0.75rem;
    min-width: 240px;
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.hero-card.wide-card {
    min-width: 320px;
}

.card-title {
    font-size: 0.8rem;
    color: var(--text-secondary);
    display: flex;
    align-items: center;
    gap: 0.3rem;
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.card-title .arrow {
    font-size: 1rem;
    line-height: 1;
}

.card-value {
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--text-primary);
    display: flex;
    align-items: baseline;
    gap: 0.5rem;
}

.card-value .percent-change {
    font-size: 0.8rem;
}

.mini-chart {
    height: 30px;
    margin-top: 0.5rem;
    position: relative;
    /* We can inject SVG here via JS or simple BG for now */
    opacity: 0.8;
}

/* Gauge Style */
.gauge-container {
    display: flex;
    flex-direction: column;
    gap: 0.3rem;
}

.gauge-value {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--text-primary);
}

.gauge-label {
    font-size: 0.8rem;
    color: var(--text-secondary);
}

.gauge-bar {
    height: 6px;
    background: #323546;
    border-radius: 3px;
    margin-top: 0.3rem;
    overflow: hidden;
}

.gauge-fill {
    height: 100%;
    border-radius: 3px;
}

/* Registration Stats */
.registration-stats {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
    font-size: 0.85rem;
}

.stat-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.1rem;
}

.stat-label {
    color: var(--text-secondary);
}

.stat-value {
    font-weight: 700;
    color: var(--text-primary);
}

.stat-bar {
    height: 4px;
    background: #323546;
    border-radius: 2px;
    overflow: hidden;
    margin-bottom: 0.2rem;
}

.stat-fill {
    height: 100%;
    border-radius: 2px;
    background: var(--accent-blue);
}

#bar-sma {
    background: #3861fb;
}

#bar-smk {
    background: #16c784;
}

#bar-other {
    background: #f3ba2f;
}

/* News */
.badge {
    background: var(--accent-blue);
    color: white;
    font-size: 0.6rem;
    padding: 2px 6px;
    border-radius: 4px;
}

.news-item {
    font-size: 0.85rem;
    line-height: 1.4;
}

.news-tag {
    color: var(--accent-blue);
    font-weight: 600;
    margin-right: 0.3rem;
}

/* Scrollbar */
::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

::-webkit-scrollbar-track {
    background: var(--bg-color);
}

::-webkit-scrollbar-thumb {
    background: #333;
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: #555;
}

/* Dropdown Menu Styles */
/* Container for the link and the dropdown */
.dropdown-container {
    position: relative;
    display: flex;
    align-items: center;
    height: 100%;
    cursor: pointer;
}

/* The dropdown menu itself */
.dropdown-container > .dropdown-menu {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    width: 280px;
    /* Slightly wider */
    background-color: var(--card-bg);
    /* Dark contrast */
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.5);
    /* Stronger shadow for depth */
    border-radius: 12px;
    padding: 0.5rem 0;
    z-index: 1000;
    flex-direction: column;
    margin-top: 0.5rem;
    /* Gap from navbar */
    border: 1px solid var(--border-color);
    /* Subtle border */
    text-align: left;
    /* Ensure left alignment */
}

/* Show on hover */
.dropdown-container:hover > .dropdown-menu {
    display: flex;
}

.dropdown-menu-right {
    left: auto;
    right: 0;
}

.user-avatar {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    object-fit: cover;
}

.dropdown-divider {
    height: 1px;
    background-color: var(--border-color);
    margin: 0.4rem 0;
}

/* Invisible bridge to prevent hover loss during gap crossing */
.dropdown-container::after {
    content: '';
    position: absolute;
    top: 100%;
    left: 0;
    width: 100%;
    height: 0.5rem;
    /* Matches dropdown-menu margin-top */
}

/* Dropdown items */
.dropdown-item {
    display: block;
    padding: 0.35rem 1rem;
    /* Compact spacing */
    color: var(--text-secondary);
    /* Secondary text default */
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 500;
    transition: all 0.2s;
    width: 100%;
    line-height: 1.5;
}

.dropdown-menu .dropdown-item:hover {
    background-color: var(--accent-blue);
    /* Blue accent hover */
    color: #000000;
    padding-left: 1.25rem;
    /* Slight movement on hover */
}

/* Active item inside dropdown (optional) */
.dropdown-item.active {
    color: var(--accent-blue);
    background-color: rgba(56, 97, 251, 0.1);
}

/* Ticker Styles */
.ticker-container {
    width: 100%;
    overflow: hidden;
    background-color: transparent;
    /* Removed block background */
    border-bottom: 1px solid var(--border-color);
    padding: 12px 0;
    margin-bottom: 20px;
    position: relative;
    white-space: nowrap;
    mask-image: linear-gradient(to right, transparent, black 10%, black 90%, transparent);
    -webkit-mask-image: linear-gradient(to right, transparent, black 10%, black 90%, transparent);
}

.ticker-wrapper {
    display: flex;
    overflow: hidden;
}

.ticker-track {
    display: flex;
    animation: scroll 40s linear infinite;
    width: max-content;
}

.ticker-item {
    display: inline-flex;
    align-items: center;
    padding: 0 24px;
    font-size: 0.9rem;
    color: var(--text-primary);
    border-right: 1px solid var(--border-color);
    /* Kept separator */
}

.ticker-item:last-child {
    border-right: none;
}

.ticker-item .symbol {
    font-weight: bold;
    margin-right: 8px;
    color: var(--text-secondary);
}

.ticker-item .value {
    font-weight: 600;
}

.ticker-item:hover {
    /* Removed background hover */
    cursor: pointer;
}



@keyframes scroll {
    0% {
        transform: translateX(0);
    }

    100% {
        transform: translateX(-50%);
    }
}

.top-prodi-list {
    display: flex;
    flex-direction: column;
    gap: 0.8rem;
}

.top-prodi-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.4rem;
    background: rgba(255, 255, 255, 0.03);
    border-radius: 8px;
    border: 1px solid transparent;
    transition: all 0.2s;
}

.top-prodi-item:hover {
    background: rgba(255, 255, 255, 0.07);
    border-color: var(--border-color);
    transform: translateX(5px);
}

.prodi-rank-badge {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 0.8rem;
    margin-right: 0.8rem;
    color: #fff;
}

.rank-1 {
    background: linear-gradient(135deg, #FFD700 0%, #FDB931 100%);
    color: #000;
    box-shadow: 0 0 10px rgba(255, 215, 0, 0.4);
}

.rank-2 {
    background: linear-gradient(135deg, #E0E0E0 0%, #BDBDBD 100%);
    color: #000;
}

.rank-3 {
    background: linear-gradient(135deg, #CD7F32 0%, #A0522D 100%);
}

.prodi-info-names {
    display: flex;
    flex-direction: column;
}

.prodi-name-small {
    font-weight: 600;
    font-size: 0.9rem;
    color: var(--text-primary);
}

.prodi-total-val {
    font-weight: bold;
    color: var(--accent-green);
    font-size: 0.9rem;
}
.theme-toggle {
    position: fixed;
    bottom: 20px;
    right: 20px;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: var(--accent-blue);
    color: white;
    border: none;
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    cursor: pointer;
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    transition: all 0.3s;
}
.theme-toggle:hover { transform: scale(1.1); }

</style>

<!-- CONTOH UI SCRIPTS -->
<script>
const totalCapacity = <?= isset($total_capacity) ? (int)$total_capacity : 0 ?>;
<?php
// Dynamically generate JS data from $daftar_mhs
$js_prodi_list = [];
$js_raw_data = [];
$prodi_data_map = [];
$found_years = [];

if (!function_exists('normalize_prodi_name_for_dashboard')) {
    function normalize_prodi_name_for_dashboard($name)
    {
        $cleanName = trim(preg_replace('/\s+/', ' ', (string) $name));

        if (preg_match('/^\[\s*RPL\s*\]\s*Magister\s+Teknik\s+Lingkungan$/i', $cleanName)) {
            return 'Magister Teknik Lingkungan';
        }

        if (preg_match('/^\[\s*RPL\s*\]\s*Magister\s+Teknik\s+Industri$/i', $cleanName)) {
            return 'Magister Teknik Industri';
        }

        return $cleanName;
    }
}

if (!function_exists('is_excluded_prodi_for_dashboard')) {
    function is_excluded_prodi_for_dashboard($name)
    {
        return (bool) preg_match('/^Desain\s+Produk$/i', (string) $name);
    }
}

// 1. Build Prodi List and Initial Map
if (isset($daftar_mhs) && !empty($daftar_mhs)) {
    foreach ($daftar_mhs->result_array() as $row) {
        $name = normalize_prodi_name_for_dashboard($row['nama_jurusan']);

        if (is_excluded_prodi_for_dashboard($name)) {
            continue;
        }

        if (isset($prodi_data_map[$name])) {
            continue;
        }
        
        // Generate Symbol
        $words = explode(' ', $name);
        $symbol = '';
        foreach($words as $w) {
            if(!empty($w) && !in_array(strtolower($w), ['dan', 'of', 'in'])) {
                $symbol .= strtoupper(substr($w, 0, 1));
            }
        }
        
        $js_prodi_list[] = [
            'name' => $name,
            'symbol' => $symbol,
            'type' => (stripos($name, 'Magister') !== false) ? 'S2' : 'S1'
        ];
        $prodi_data_map[$name] = [];
    }
}

// 2. Map Monthly Results from Database
if (isset($monthly_stats) && !empty($monthly_stats)) {
    foreach ($monthly_stats as $stat) {
        $name = normalize_prodi_name_for_dashboard($stat['nama_jurusan']);

        if (is_excluded_prodi_for_dashboard($name)) {
            continue;
        }

        $year = $stat['tahun'];
        
        if (!in_array($year, $found_years)) {
            $found_years[] = $year;
        }
        
        if (isset($prodi_data_map[$name])) {
            $prodi_data_map[$name][] = [
                'bulan' => $year . '-' . str_pad($stat['bulan'], 2, '0', STR_PAD_LEFT),
                'total_daftar' => (int)$stat['daftar'],
                'total_daftar_ulang' => (int)$stat['daftar_ulang']
            ];
        }
    }
}

sort($found_years);
$current_target_year = !empty($found_years) ? max($found_years) : date('Y');
$prev_year = $current_target_year - 1;

// 3. Finalize JS Raw Data array
foreach($prodi_data_map as $name => $data) {
    $js_raw_data[] = [
        'prodi' => $name,
        'data' => $data
    ];
}
?>
const prodiList = <?= json_encode(!empty($js_prodi_list) ? $js_prodi_list : []) ?>;
const rawData = <?= json_encode(!empty($js_raw_data) ? $js_raw_data : []) ?>;
const currentYearStr = "<?= $current_target_year ?>";
const prevYearStr = "<?= $prev_year ?>";
const dbAsalSekolah = <?= isset($asal_sekolah) ? json_encode($asal_sekolah) : '[]' ?>;
const initialMonthIndex = <?= isset($currentMonthIndex) ? (int) $currentMonthIndex : ((int) date('n') - 1) ?>;
const database = {};
const tableState = {
    monthIndex: initialMonthIndex,
    sortKey: null,
    sortDir: 'desc'
};

function initDatabase() {
    prodiList.forEach(prodi => {
        database[prodi.symbol] = Array(12).fill(null).map((_, i) => ({
            monthIndex: i,
            data: {
                year25: { awal: 0, ulang: 0 },
                year26: { awal: 0, ulang: 0 }
            }
        }));
    });

    rawData.forEach(item => {
        const prodi = prodiList.find(p => p.name.toUpperCase() === item.prodi.toUpperCase());

        if (prodi && item.data && Array.isArray(item.data)) {
            item.data.forEach(monthData => {
                const parts = monthData.bulan.split('-');
                if (parts.length === 2) {
                    const year = parts[0];
                    const month = parseInt(parts[1], 10);
                    const mIndex = month - 1;

                    if (mIndex >= 0 && mIndex < 12) {
                        const dataPoint = database[prodi.symbol][mIndex].data;

                        if (year === prevYearStr) {
                            dataPoint.year25.awal = monthData.total_daftar || 0;
                            dataPoint.year25.ulang = monthData.total_daftar_ulang || 0;
                        } else if (year === currentYearStr) {
                            dataPoint.year26.awal = monthData.total_daftar || 0;
                            dataPoint.year26.ulang = monthData.total_daftar_ulang || 0;
                        }
                    }
                }
            });
        }
    });
}

function calculateGlobalStats() {
    let totalPeminat26 = 0;
    let totalPeminat25 = 0;
    let totalMaba26 = 0;

    rawData.forEach(item => {
        if (item.data && Array.isArray(item.data)) {
            item.data.forEach(monthData => {
                const parts = monthData.bulan.split('-'); // e.g. 2024-12
                const year = parts[0];

                if (year === currentYearStr) {
                    totalPeminat26 += (monthData.total_daftar || 0);
                    totalMaba26 += (monthData.total_daftar_ulang || 0);
                } else if (year === prevYearStr) {
                    totalPeminat25 += (monthData.total_daftar || 0);
                }
            });
        }
    });

    // Growth Calculation
    let growthPeminat = 0;
    if (totalPeminat25 > 0) {
        growthPeminat = ((totalPeminat26 - totalPeminat25) / totalPeminat25) * 100;
    }

    // Update DOM Elements
    // Total Prodi
    const totalProdiEl = document.getElementById('total-prodi');
    if (totalProdiEl) {
        totalProdiEl.innerText = prodiList.length;
    }

    // Total Peminat
    const totalPeminatEl = document.getElementById('total-peminat');
    if (totalPeminatEl) {
        // Format: 25.4K if > 1000
        const formattedPeminat = totalPeminat26 >= 1000
            ? (totalPeminat26 / 1000).toFixed(1) + 'K'
            : totalPeminat26;
        totalPeminatEl.innerText = formattedPeminat;
    }

    // Growth Peminat
    const growthEl = document.getElementById('total-peminat-growth');
    if (growthEl) {
        const isUp = growthPeminat >= 0;
        growthEl.className = `percent-change ${isUp ? 'up' : 'down'}`;
        growthEl.innerHTML = `${isUp ? '▲' : '▼'} ${Math.abs(growthPeminat).toFixed(1)}%`;
    }

    // Total Mahasiswa (Maba)
    const totalMabaEl = document.getElementById('total-mahasiswa');
    if (totalMabaEl) {
        totalMabaEl.innerText = new Intl.NumberFormat('id-ID').format(totalMaba26);
    }

    // Update Competition Gauge
    const elGaugeVal = document.querySelector('.gauge-value');
    const elGaugeLabel = document.querySelector('.gauge-label');
    const elGaugeFill = document.querySelector('.gauge-fill');
    
    if (elGaugeVal && totalCapacity > 0) {
        const competitionLevel = (totalPeminat26 / totalCapacity) * 100;
        elGaugeVal.innerText = Math.round(competitionLevel);
        
        let label = "Normal";
        let color = "#3861fb";
        if (competitionLevel > 100) {
            label = "Sangat Ketat";
            color = "#ea3943";
        } else if (competitionLevel > 50) {
            label = "Ketat";
            color = "#f3ba2f";
        }
        
        elGaugeLabel.innerText = label;
        elGaugeFill.style.width = `${Math.min(100, competitionLevel)}%`;
        elGaugeFill.style.background = color;
    }

    renderRegistrationStats(totalPeminat26);
}

initDatabase();
calculateGlobalStats();

// Helper to generate random numbers
function randomFloat(min, max, decimals = 2) {
    const str = (Math.random() * (max - min) + min).toFixed(decimals);
    return parseFloat(str);
}

function randomInt(min, max) {
    return Math.floor(Math.random() * (max - min + 1) + min);
}

// Sparkline SVG generator
function generateSparkline(isUp) {
    const color = isUp ? '#16c784' : '#ea3943';
    let points = "";
    let currentY = isUp ? 30 : 10; // Start low if going up, start high if going down to allow room
    const width = 140;
    const height = 40;
    const step = width / 10;

    for (let i = 0; i <= 10; i++) {
        const x = i * step;
        // Logic to force trend
        // If isUp, we want generally decreasing Y (since SVG Y=0 is top)
        // If !isUp, we want generally increasing Y
        const trend = isUp ? -2 : 2;
        const randomFluctuation = randomInt(-5, 5);

        currentY += trend + randomFluctuation;

        // Clamp values
        if (currentY < 5) currentY = 5;
        if (currentY > 35) currentY = 35;

        points += `${x},${currentY} `;
    }

    return `<svg class="sparkline" viewBox="0 0 ${width} ${height}" fill="none">
        <polyline points="${points}" stroke="${color}" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>`;
}

function formatCurrency(num) {
    return new Intl.NumberFormat('id-ID', { style: 'decimal' }).format(num);
}

function getSortValue(rowData, sortKey) {
    switch (sortKey) {
        case 'year25_awal':
            return rowData.year25_awal;
        case 'year25_ulang':
            return rowData.year25_ulang;
        case 'year26_awal':
            return rowData.year26_awal;
        case 'year26_ulang':
            return rowData.year26_ulang;
        case 'growth_awal':
            return rowData.growth_awal;
        case 'growth_ulang':
            return rowData.growth_ulang;
        default:
            return rowData.originalIndex;
    }
}

function updateSortIndicators() {
    document.querySelectorAll('.sort-trigger').forEach(btn => {
        const key = btn.dataset.sortKey;
        const indicator = btn.querySelector('.sort-indicator');
        const isActive = key === tableState.sortKey;

        btn.classList.toggle('active', isActive);
        if (indicator) {
            indicator.textContent = isActive ? (tableState.sortDir === 'asc' ? '▲' : '▼') : '↕';
        }
    });
}

function initSortHeader() {
    document.querySelectorAll('.sort-trigger').forEach(btn => {
        btn.addEventListener('click', () => {
            const key = btn.dataset.sortKey;
            if (!key) return;

            if (tableState.sortKey === key) {
                tableState.sortDir = tableState.sortDir === 'asc' ? 'desc' : 'asc';
            } else {
                tableState.sortKey = key;
                tableState.sortDir = 'desc';
            }

            updateSortIndicators();
            renderTable(tableState.monthIndex);
        });
    });
}

function renderTable(monthIndex) {
    tableState.monthIndex = monthIndex;
    const tbody = document.getElementById('prodi-list');
    const tfoot = document.getElementById('table-footer');
    tbody.innerHTML = '';
    tfoot.innerHTML = '';

    let totalAwal25 = 0;
    let totalUlang25 = 0;
    let totalAwal26 = 0;
    let totalUlang26 = 0;

    const rowsData = prodiList.map((prodi, originalIndex) => {
        const monthData = database[prodi.symbol][monthIndex].data;

        // Accumulate totals
        totalAwal25 += monthData.year25.awal;
        totalUlang25 += monthData.year25.ulang;
        totalAwal26 += monthData.year26.awal;
        totalUlang26 += monthData.year26.ulang;

        // Calculate Growth (YoY)
        // Avoid division by zero
        const growthAwal = monthData.year25.awal > 0 ? ((monthData.year26.awal - monthData.year25.awal) / monthData.year25.awal * 100) : 0;
        const growthUlang = monthData.year25.ulang > 0 ? ((monthData.year26.ulang - monthData.year25.ulang) / monthData.year25.ulang * 100) : 0;

        return {
            prodi,
            monthData,
            originalIndex,
            year25_awal: monthData.year25.awal,
            year25_ulang: monthData.year25.ulang,
            year26_awal: monthData.year26.awal,
            year26_ulang: monthData.year26.ulang,
            growth_awal: growthAwal,
            growth_ulang: growthUlang
        };
    });

    if (tableState.sortKey) {
        rowsData.sort((a, b) => {
            const aVal = getSortValue(a, tableState.sortKey);
            const bVal = getSortValue(b, tableState.sortKey);

            if (aVal === bVal) {
                return a.originalIndex - b.originalIndex;
            }

            return tableState.sortDir === 'asc' ? aVal - bVal : bVal - aVal;
        });
    }

    rowsData.forEach((rowData, index) => {
        const { prodi, monthData, growth_awal: growthAwal, growth_ulang: growthUlang } = rowData;

        const row = document.createElement('tr');

        row.innerHTML = `
            <td class="rank-col">${index + 1}</td>
            <td>
                <div class="coin-info">
                    <div class="coin-icon" style="background-color: hsl(${index * 30}, 70%, 50%); display:flex; align-items:center; justify-content:center; color:#fff; font-size:0.8rem; font-weight:bold;">${prodi.symbol}</div>
                    <div class="prodi-name-container">
                        <div class="coin-name">${prodi.name}</div>
                        <span class="badge badge-sm" style="background-color: rgba(56, 97, 251, 0.1); color: #3861fb; padding: 2px 6px; border-radius: 4px; font-size: 0.7rem;">${prodi.type}</span>
                    </div>
                </div>
            </td>
            <td>
                <div class="price-text">${formatCurrency(monthData.year25.awal)}</div>
            </td>
            <td>
                <div class="price-text" style="color:var(--text-secondary)">${formatCurrency(monthData.year25.ulang)}</div>
            </td>
            <td>
                <div class="price-text">${formatCurrency(monthData.year26.awal)}</div>
            </td>
            <td>
                <div class="price-text" style="color:var(--text-secondary)">${formatCurrency(monthData.year26.ulang)}</div>
            </td>
            <td>
                <div class="percent-change ${growthAwal >= 0 ? 'up' : 'down'}">
                    ${growthAwal >= 0 ? '▲' : '▼'} ${Math.abs(growthAwal).toFixed(2)}%
                </div>
            </td>
            <td>
                <div class="percent-change ${growthUlang >= 0 ? 'up' : 'down'}">
                    ${growthUlang >= 0 ? '▲' : '▼'} ${Math.abs(growthUlang).toFixed(2)}%
                </div>
            </td>
            <td>
                ${generateSparkline(growthAwal >= 0)}
            </td>
        `;

        tbody.appendChild(row);
    });

    // Calculate Total Growth
    const totalGrowthAwal = totalAwal25 > 0 ? ((totalAwal26 - totalAwal25) / totalAwal25 * 100).toFixed(2) : 0;
    const totalGrowthUlang = totalUlang25 > 0 ? ((totalUlang26 - totalUlang25) / totalUlang25 * 100).toFixed(2) : 0;

    // Render Footer
    const footerRow = document.createElement('tr');
    footerRow.innerHTML = `
        <td colspan="2" style="text-align:right; font-weight:bold; color:var(--text-primary);">Total Keseluruhan</td>
        <td><div class="price-text" style="color:var(--text-primary); font-weight:bold;">${formatCurrency(totalAwal25)}</div></td>
        <td><div class="price-text" style="color:var(--text-primary); font-weight:bold;">${formatCurrency(totalUlang25)}</div></td>
        <td><div class="price-text" style="color:var(--text-primary); font-weight:bold;">${formatCurrency(totalAwal26)}</div></td>
        <td><div class="price-text" style="color:var(--text-primary); font-weight:bold;">${formatCurrency(totalUlang26)}</div></td>
        <td>
            <div class="percent-change ${totalGrowthAwal >= 0 ? 'up' : 'down'}" style="font-weight:bold;">
                ${totalGrowthAwal >= 0 ? '▲' : '▼'} ${Math.abs(totalGrowthAwal)}%
            </div>
        </td>
        <td>
            <div class="percent-change ${totalGrowthUlang >= 0 ? 'up' : 'down'}" style="font-weight:bold;">
                ${totalGrowthUlang >= 0 ? '▲' : '▼'} ${Math.abs(totalGrowthUlang)}%
            </div>
        </td>
        <td>
            ${generateSparkline(totalGrowthUlang >= 0)}
        </td>
    `;
    tfoot.appendChild(footerRow);
}

// Event Listener for Filter
document.getElementById('monthFilter').addEventListener('change', (e) => {
    tableState.monthIndex = parseInt(e.target.value);
    renderTable(tableState.monthIndex);
});

// Calculate and render Hero Charts
function renderHeroCharts() {
    // Peminat Chart (Red down)
    const peminatChartIdx = document.getElementById('chart-peminat');
    if (peminatChartIdx) {
        peminatChartIdx.innerHTML = generateSparkline(false).replace('width="140"', 'width="100%"').replace('height="40"', 'height="100%"');
    }
    // Grade Chart (Green up)
    const gradeChartIdx = document.getElementById('chart-grade');
    if (gradeChartIdx) {
        gradeChartIdx.innerHTML = generateSparkline(true).replace('width="140"', 'width="100%"').replace('height="40"', 'height="100%"');
    }
}




function renderTicker() {
    const tickerTrack = document.getElementById('ticker-track');
    if (!tickerTrack) return;

    let itemsHtml = '';

    // Calculate growth for each prodi based on latest data (Year 26 vs Year 25)
    // We'll use "Daftar Awal" as the primary metric for growth
    prodiList.forEach(prodi => {
        // Aggregate totals for 2024 and 2025
        let total25 = 0;
        let total26 = 0;

        const prodiData = database[prodi.symbol];
        if (prodiData && Array.isArray(prodiData)) {
            prodiData.forEach(monthItem => {
                total25 += monthItem.data.year25.awal;
                total26 += monthItem.data.year26.awal;
            });
        }

        const growth = total25 > 0 ? ((total26 - total25) / total25 * 100) : 0;
        const isUp = growth >= 0;
        const colorClass = isUp ? 'up' : 'down';
        const arrow = isUp ? '▲' : '▼';

        itemsHtml += `
            <div class="ticker-item">
                <span class="symbol">${prodi.name}</span>
                <span class="value ${colorClass}">${arrow} ${Math.abs(growth).toFixed(1)}%</span>
            </div>
        `;
    });

    // Duplicate content for seamless scrolling
    // We append the same list twice. CSS transforms -50% to show the second half taking place of first.
    tickerTrack.innerHTML = itemsHtml + itemsHtml;
}


// Render Top 3 Prodi
function renderTopProdi() {
    const listContainer = document.getElementById('top-prodi-list');
    if (!listContainer) return;

    // Calculate total applicants per prodi
    const prodiTotals = prodiList.map(prodi => {
        let total = 0;
        const prodiData = database[prodi.symbol];
        if (prodiData && Array.isArray(prodiData)) {
            prodiData.forEach(monthItem => {
                total += monthItem.data.year26.awal;
            });
        }
        return { ...prodi, total };
    });

    // Sort descending and take top 3
    const top3 = prodiTotals.sort((a, b) => b.total - a.total).slice(0, 3);

    let html = '';
    top3.forEach((item, index) => {
        const rankClass = index === 0 ? 'rank-1' : index === 1 ? 'rank-2' : 'rank-3';

        html += `
            <div class="top-prodi-item">
                <div class="prodi-rank-badge ${rankClass}">
                    ${index + 1}
                </div>
                <div class="prodi-info-names">
                    <div class="prodi-name-small">${item.name}</div>
                </div>
                <div class="prodi-total-val">
                    ${item.total}
                </div>
            </div>
        `;
    });

    listContainer.innerHTML = html;
}
function renderRegistrationStats(totalPeminat) {
    if (!totalPeminat) return;

    let smaCount = 0;
    let smkCount = 0;
    let otherCount = 0;
    let uniCount = 0;

    // Map database labels
    dbAsalSekolah.forEach(item => {
        let label = item.jenis_sekolah ? item.jenis_sekolah.toLowerCase() : '';
        let total = parseInt(item.total) || 0;
        
        if (label.includes('sma')) {
            smaCount += total;
        } else if (label.includes('smk')) {
            smkCount += total;
        } else if (label.includes('universitas') || label.includes('institut') || label.includes('akademi') || label.includes('politeknik') || label.includes('perguruan') || label.includes('sekolah tinggi')) {
            uniCount += total;
        } else {
            otherCount += total;
        }
    });

    const totalSpecific = smaCount + smkCount + otherCount + uniCount;
    if (totalSpecific === 0) return; // Prevent division by zero

    const updateStat = (id, count, total, barId) => {
        const el = document.getElementById(id);
        const bar = document.getElementById(barId);
        if (el) el.innerText = new Intl.NumberFormat('id-ID').format(count);
        if (bar) bar.style.width = `${(count / total) * 100}%`;
    };

    updateStat('count-sma', smaCount, totalSpecific, 'bar-sma');
    updateStat('count-smk', smkCount, totalSpecific, 'bar-smk');
    updateStat('count-other', otherCount, totalSpecific, 'bar-other');
    updateStat('count-uni', uniCount, totalSpecific, 'bar-uni');
}

// Initial Render (Current Month)
initSortHeader();
updateSortIndicators();
renderTable(tableState.monthIndex);
renderHeroCharts();
renderTicker();
renderTopProdi();



// Dropdown Interaction
document.querySelectorAll('.dropdown-item').forEach(item => {
    item.addEventListener('click', (e) => {
        e.preventDefault();
        // Visual feedback for clicking
        alert(`Navigating to: ${item.innerText}`);
    });
});

// Theme Toggle Logic
const themeToggleBtn = document.getElementById('theme-toggle');
const htmlElement = document.documentElement;

// Check Local Storage (Default to light)
const savedTheme = localStorage.getItem('pmc-theme') || 'light';
htmlElement.setAttribute('data-theme', savedTheme);

themeToggleBtn.addEventListener('click', () => {
    const currentTheme = htmlElement.getAttribute('data-theme');
    const newTheme = currentTheme === 'light' ? 'dark' : 'light';
    htmlElement.setAttribute('data-theme', newTheme);
    localStorage.setItem('pmc-theme', newTheme);
});

</script>

</body>
</html>