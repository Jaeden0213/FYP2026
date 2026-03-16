<x-app-layout>
<style>
    body, html {
        margin: 0;
        padding: 0;
        height: 100%;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
        overflow: hidden;
    }

    .app-container {
        display: flex;
        height: 100vh;
        background: #f3f4f6;
        overflow: hidden;
    }

    /* ── Sidebar ── */
    .sidebar {
        width: 70px;
        background: linear-gradient(180deg, #6366f1 0%, #4f46e5 100%);
        color: white;
        padding-top: 20px;
        box-sizing: border-box;
        transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        flex-shrink: 0;
        display: flex;
        flex-direction: column;
        box-shadow: 4px 0 20px rgba(0,0,0,0.08);
        z-index: 10;
        overflow: hidden;
    }
    .sidebar.active { width: 250px; }

    .toggle-btn {
        display: flex;
        align-items: center;
        background: none;
        border: none;
        color: white;
        font-size: 1.5rem;
        cursor: pointer;
        padding: 12px 15px;
        white-space: nowrap;
        transition: all 0.3s ease;
        border-radius: 8px;
        margin: 0 10px 20px;
    }
    .toggle-btn:hover { background: rgba(255,255,255,0.1); }
    .toggle-btn-text {
        margin-left: 15px;
        font-size: 1.1rem;
        font-weight: 600;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    .sidebar.active .toggle-btn-text { opacity: 1; }

    .sidebar-content { padding: 0 10px; }

    .sidebar a {
        display: flex;
        align-items: center;
        padding: 12px 15px;
        margin: 4px 0;
        color: rgba(255,255,255,0.9);
        text-decoration: none;
        border-radius: 8px;
        white-space: nowrap;
        overflow: hidden;
        transition: all 0.2s ease;
        position: relative;
    }
    .sidebar a:hover {
        background: rgba(255,255,255,0.15);
        transform: translateX(4px);
    }
    .sidebar-icon {
        font-size: 1.3rem;
        min-width: 30px;
        text-align: center;
    }
    .sidebar-text {
        margin-left: 15px;
        opacity: 0;
        transition: opacity 0.3s ease;
        font-size: 0.95rem;
        font-weight: 500;
    }
    .sidebar.active .sidebar-text { opacity: 1; }

    .icon-tooltip {
        position: absolute;
        left: 80px;
        background: #1f2937;
        color: white;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 0.85rem;
        white-space: nowrap;
        opacity: 0;
        visibility: hidden;
        transition: all 0.2s ease;
        z-index: 1000;
        pointer-events: none;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .sidebar:not(.active) a:hover .icon-tooltip {
        opacity: 1;
        visibility: visible;
    }

    /* ── Main area ── */
    .main-content-area {
        flex: 1;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        min-width: 0;
    }

    .page-header-strip {
        background: white;
        border-bottom: 1px solid #e5e7eb;
        padding: 18px 28px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        flex-shrink: 0;
    }
    .page-header-strip h1 {
        font-size: 1.5rem;
        font-weight: 700;
        margin: 0;
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .dashboard-scroll-area {
        flex: 1;
        overflow-y: auto;
        overflow-x: hidden;
        padding: 28px;
        min-height: 0;
    }

    .analytics-scope {
        max-width: 1400px;
        margin: 0 auto;
        width: 100%;
    }

    /* ── Tabs ── */
    .tabs-row {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 24px;
    }
    .tab-btn {
        display: inline-flex;
        align-items: center;
        padding: 10px 22px;
        border-radius: 999px;
        border: 1.5px solid #d1d5db;
        background: white;
        color: #374151;
        font-size: 0.95rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .tab-btn:hover {
        border-color: #4f46e5;
        color: #4f46e5;
        background: #f5f3ff;
    }
    .tab-btn.active {
        background: #0f172a;
        color: white;
        border-color: #0f172a;
        box-shadow: 0 4px 12px rgba(15,23,42,0.18);
    }

    /* ── Filters ── */
    .filters-bar {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 18px 20px;
        margin-bottom: 24px;
        display: grid;
        grid-template-columns: 1fr 1fr 1fr 1fr auto auto;
        gap: 14px;
        align-items: end;
    }
    .filter-group label {
        display: block;
        margin-bottom: 6px;
        font-size: 0.85rem;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .filter-group input,
    .filter-group select {
        width: 100%;
        height: 42px;
        border-radius: 8px;
        border: 1.5px solid #e5e7eb;
        padding: 0 12px;
        font-size: 0.95rem;
        box-sizing: border-box;
        transition: all 0.2s ease;
        background: white;
        color: #111827;
    }
    .filter-group input:focus,
    .filter-group select:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79,70,229,0.1);
    }
    .btn-apply {
        height: 42px;
        padding: 0 22px;
        border-radius: 8px;
        border: none;
        background: #0f172a;
        color: white;
        font-weight: 600;
        font-size: 0.95rem;
        cursor: pointer;
        transition: all 0.2s ease;
        white-space: nowrap;
    }
    .btn-apply:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(15,23,42,0.2);
    }
    .btn-reset {
        height: 42px;
        padding: 0 22px;
        border-radius: 8px;
        border: 1.5px solid #e5e7eb;
        background: white;
        color: #374151;
        font-weight: 600;
        font-size: 0.95rem;
        cursor: pointer;
        transition: all 0.2s ease;
        white-space: nowrap;
    }
    .btn-reset:hover {
        background: #f9fafb;
        border-color: #d1d5db;
    }

    /* ── Cards & Panels ── */
    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    .kpi-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 20px 22px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.03);
    }
    .kpi-label {
        font-size: 0.83rem;
        font-weight: 600;
        color: #9ca3af;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 10px;
    }
    .kpi-value {
        font-size: 2rem;
        font-weight: 800;
        color: #111827;
        line-height: 1;
    }
    .kpi-value.accent { color: #4f46e5; }
    .kpi-value.danger  { color: #ef4444; }
    .kpi-value.success { color: #10b981; }

    .panel {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.03);
    }
    .panel-title {
        font-size: 1rem;
        font-weight: 700;
        color: #111827;
        margin-bottom: 18px;
    }
    .panel-title-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
    }
    .panel-title-row .panel-title { margin-bottom: 0; }

    .chart-box {
        width: 100%;
        height: 280px;
        position: relative;
    }

    .two-col {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    .two-col > .panel { margin-bottom: 0; }

    /* subtask progress bar */
    .progress-track {
        width: 100%;
        background: #f3f4f6;
        border-radius: 999px;
        height: 12px;
        margin-top: 14px;
        overflow: hidden;
    }
    .progress-fill {
        height: 12px;
        background: linear-gradient(90deg, #6366f1, #4f46e5);
        border-radius: 999px;
        transition: width 0.6s ease;
        width: 0%;
    }
    .subtask-stats {
        display: flex;
        gap: 24px;
        margin-top: 14px;
    }
    .subtask-stat { font-size: 0.95rem; color: #6b7280; }
    .subtask-stat strong { color: #111827; font-weight: 700; }

    /* hist nav */
    .hist-nav {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .hist-week-label {
        font-size: 0.95rem;
        font-weight: 600;
        color: #374151;
        min-width: 240px;
        text-align: center;
    }
    .hist-nav-btn {
        padding: 8px 16px;
        border-radius: 8px;
        border: 1.5px solid #e5e7eb;
        background: white;
        color: #374151;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        white-space: nowrap;
    }
    .hist-nav-btn:hover {
        background: #f9fafb;
        border-color: #d1d5db;
    }

    /* insights */
    .insights-loader {
        display: none;
        text-align: center;
        padding: 40px 0;
    }
    .insights-spinner {
        width: 34px;
        height: 34px;
        border: 3px solid #e5e7eb;
        border-top: 3px solid #4f46e5;
        border-radius: 50%;
        animation: spin 0.9s linear infinite;
        margin: 0 auto 12px;
    }
    .insights-loader p {
        color: #9ca3af;
        font-size: 0.9rem;
        margin: 0;
    }
    @keyframes spin { to { transform: rotate(360deg); } }

    .insight-item {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 18px 20px;
        background: #fafafa;
        color: #374151;
        margin-bottom: 12px;
        line-height: 1.8;
        font-size: 0.97rem;
    }
    .insight-item:last-child { margin-bottom: 0; }
    .insight-item strong { color: #111827; font-weight: 700; }

    /* tab panels */
    .tab-panel.hidden { display: none; }

    /* ── Responsive ── */
    @media (max-width: 1100px) {
        .kpi-grid { grid-template-columns: repeat(2, 1fr); }
        .filters-bar { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 768px) {
        .sidebar { width: 60px; }
        .sidebar.active { width: 200px; }
        .dashboard-scroll-area { padding: 16px; }
        .kpi-grid, .two-col { grid-template-columns: 1fr; }
        .filters-bar { grid-template-columns: 1fr; }
        .hist-nav { flex-direction: column; align-items: stretch; }
        .hist-week-label { min-width: unset; }
    }
</style>

<div class="app-container">

    {{-- ── Sidebar ── --}}
    <aside id="sidebar" class="sidebar">
        <button id="sidebarToggle" class="toggle-btn" type="button">
            <span class="sidebar-icon">☰</span>
            <span class="toggle-btn-text">Workspace</span>
        </button>
        <div class="sidebar-content">
            <a href="/dashboard">
                <span class="sidebar-icon">🏠</span>
                <span class="sidebar-text">Home</span>
                <span class="icon-tooltip">Home</span>
            </a>
            <a href="{{ route('tasks.index') }}">
                <span class="sidebar-icon">📋</span>
                <span class="sidebar-text">List View</span>
                <span class="icon-tooltip">List View</span>
            </a>
            <a href="{{ route('tasks.calendar') }}">
                <span class="sidebar-icon">📅</span>
                <span class="sidebar-text">Planner</span>
                <span class="icon-tooltip">Planner</span>
            </a>
            <a href="{{ route('notifications.index') }}">
                <span class="sidebar-icon">🔔</span>
                <span class="sidebar-text">Notifications</span>
                <span class="icon-tooltip">Notifications</span>
            </a>
        </div>
    </aside>

    {{-- ── Main ── --}}
    <div class="main-content-area">

        <div class="page-header-strip">
            <h1>Analytics</h1>
        </div>

        <div class="dashboard-scroll-area">
            <div class="analytics-scope">

                {{-- Tabs --}}
                <div class="tabs-row">
                    <button type="button" data-tab="overview"  class="tab-btn active">Overview</button>
                    <button type="button" data-tab="charts"    class="tab-btn">Productivity Charts</button>
                    <button type="button" data-tab="insights"  class="tab-btn">Insights & Recommendations</button>
                </div>

                {{-- Shared filter bar --}}
                <form id="filtersForm" class="filters-bar">
                    <div class="filter-group">
                        <label>From</label>
                        <input type="date" name="from">
                    </div>
                    <div class="filter-group">
                        <label>To</label>
                        <input type="date" name="to">
                    </div>
                    <div class="filter-group">
                        <label>Status</label>
                        <select name="status">
                            <option value="">All</option>
                            <option value="pending">Pending</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Category</label>
                        <select name="category">
                            <option value="">All</option>
                            <option value="chores">Chores</option>
                            <option value="exercise">Exercise</option>
                            <option value="study">Study</option>
                            <option value="assignment">Assignment</option>
                        </select>
                    </div>
                    <button type="submit"  class="btn-apply">Apply</button>
                    <button type="button" id="resetFilters" class="btn-reset">Reset</button>
                </form>

                {{-- ════════════════════════════════════════
                     TAB: OVERVIEW
                ════════════════════════════════════════ --}}
                <div id="tab-overview" class="tab-panel">

                    {{-- KPI row 1: filtered totals --}}
                    <div class="kpi-grid">
                        <div class="kpi-card">
                            <div class="kpi-label">Total Tasks</div>
                            <div id="kpi_total" class="kpi-value">—</div>
                        </div>
                        <div class="kpi-card">
                            <div class="kpi-label">Completed</div>
                            <div id="kpi_completed" class="kpi-value success">—</div>
                        </div>
                        <div class="kpi-card">
                            <div class="kpi-label">Pending / In Progress</div>
                            <div id="kpi_pending" class="kpi-value">—</div>
                        </div>
                        <div class="kpi-card">
                            <div class="kpi-label">Completion Rate</div>
                            <div id="kpi_pct" class="kpi-value accent">—</div>
                        </div>
                    </div>

                    {{-- KPI row 2: this week at a glance --}}
                    <div class="panel">
                        <div class="panel-title">This Week at a Glance</div>
                        <div class="kpi-grid" style="margin-bottom:0">
                            <div class="kpi-card">
                                <div class="kpi-label">Completed This Week</div>
                                <div id="week_completed" class="kpi-value success">—</div>
                            </div>
                            <div class="kpi-card">
                                <div class="kpi-label">Due This Week</div>
                                <div id="week_due" class="kpi-value">—</div>
                            </div>
                            <div class="kpi-card">
                                <div class="kpi-label">Overdue Tasks</div>
                                <div id="week_overdue" class="kpi-value danger">—</div>
                            </div>
                            <div class="kpi-card">
                                <div class="kpi-label">Points This Week</div>
                                <div id="week_points" class="kpi-value accent">—</div>
                            </div>
                        </div>
                    </div>

                    {{-- On-time vs Late + Last 7 days --}}
                    <div class="two-col">
                        <div class="panel">
                            <div class="panel-title">On-Time vs Late Completion</div>
                            <div class="chart-box">
                                <canvas id="chartOnTimeLate"></canvas>
                            </div>
                        </div>
                        <div class="panel">
                            <div class="panel-title">Completed Tasks (Last 7 Days)</div>
                            <div class="chart-box">
                                <canvas id="chartLast7"></canvas>
                            </div>
                        </div>
                    </div>

                </div>{{-- /tab-overview --}}


                {{-- ════════════════════════════════════════
                     TAB: PRODUCTIVITY CHARTS
                ════════════════════════════════════════ --}}
                <div id="tab-charts" class="tab-panel hidden">

                    {{-- Completed vs Pending (full width) --}}
                    <div class="panel">
                        <div class="panel-title">Completed vs Pending (Selected Range)</div>
                        <div class="chart-box">
                            <canvas id="chartCompletedVsPending"></canvas>
                        </div>
                    </div>

                    {{-- Points Trend + Tasks by Category --}}
                    <div class="two-col">
                        <div class="panel">
                            <div class="panel-title">Points Earned per Day</div>
                            <div class="chart-box">
                                <canvas id="chartPointsTrend"></canvas>
                            </div>
                        </div>
                        <div class="panel">
                            <div class="panel-title">Tasks by Category</div>
                            <div class="chart-box">
                                <canvas id="chartCategory"></canvas>
                            </div>
                        </div>
                    </div>

                    {{-- Tasks by Priority + Peak Productivity Hours --}}
                    <div class="two-col">
                        <div class="panel">
                            <div class="panel-title">Tasks by Priority</div>
                            <div class="chart-box">
                                <canvas id="chartPriority"></canvas>
                            </div>
                        </div>
                        <div class="panel">
                            <div class="panel-title">Peak Productivity Hours</div>
                            <div class="chart-box">
                                <canvas id="chartProductivityHours"></canvas>
                            </div>
                        </div>
                    </div>

                    {{-- Subtask Completion Rate --}}
                    <div class="panel">
                        <div class="panel-title">Subtask Completion Rate</div>
                        <div class="subtask-stats">
                            <span class="subtask-stat">Total: <strong id="subtask_total">—</strong></span>
                            <span class="subtask-stat">Completed: <strong id="subtask_completed">—</strong></span>
                            <span class="subtask-stat">Rate: <strong id="subtask_rate">—</strong>%</span>
                        </div>
                        <div class="progress-track">
                            <div id="subtask_progress_bar" class="progress-fill"></div>
                        </div>
                    </div>

                    {{-- Historical Trends (week navigator) --}}
                    <div class="panel">
                        <div class="panel-title-row">
                            <div class="panel-title">Historical Trends</div>
                            <div class="hist-nav">
                                <button type="button" id="histPrevBtn" class="hist-nav-btn">← Prev Week</button>
                                <div id="historicalWeekLabel" class="hist-week-label">Loading…</div>
                                <button type="button" id="histNextBtn" class="hist-nav-btn">Next Week →</button>
                            </div>
                        </div>
                        <div class="chart-box">
                            <canvas id="chartHistorical"></canvas>
                        </div>
                    </div>

                </div>{{-- /tab-charts --}}


                {{-- ════════════════════════════════════════
                     TAB: INSIGHTS & RECOMMENDATIONS
                ════════════════════════════════════════ --}}
                <div id="tab-insights" class="tab-panel hidden">
                    <div class="panel">
                        <div class="panel-title">Insights & Recommendations</div>

                        <div id="insights_loader" class="insights-loader">
                            <div class="insights-spinner"></div>
                            <p>Analyzing your productivity patterns…</p>
                        </div>

                        <div id="insights_list"></div>
                    </div>
                </div>{{-- /tab-insights --}}

            </div>{{-- /analytics-scope --}}
        </div>{{-- /dashboard-scroll-area --}}
    </div>{{-- /main-content-area --}}
</div>{{-- /app-container --}}

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
/* ─────────────────────────────────────────
   Sidebar
───────────────────────────────────────── */
document.getElementById('sidebarToggle').addEventListener('click', () => {
    document.getElementById('sidebar').classList.toggle('active');
});

/* ─────────────────────────────────────────
   Tab switching
───────────────────────────────────────── */
let activeTab = 'overview';

const tabButtons = document.querySelectorAll('.tab-btn');
const tabPanels  = {
    overview : document.getElementById('tab-overview'),
    charts   : document.getElementById('tab-charts'),
    insights : document.getElementById('tab-insights'),
};

function setActiveTab(tab) {
    activeTab = tab;
    tabButtons.forEach(btn => btn.classList.toggle('active', btn.dataset.tab === tab));
    Object.keys(tabPanels).forEach(key => tabPanels[key].classList.toggle('hidden', key !== tab));

    if (tab === 'overview') loadOverview();
    if (tab === 'charts')   loadCharts();
    if (tab === 'insights') loadInsights();
}

tabButtons.forEach(btn => btn.addEventListener('click', () => setActiveTab(btn.dataset.tab)));

/* ─────────────────────────────────────────
   Filters
───────────────────────────────────────── */
function getQueryParams() {
    const params = new URLSearchParams();
    new FormData(document.getElementById('filtersForm')).forEach((v, k) => {
        if (v) params.set(k, v);
    });
    return params.toString();
}

document.getElementById('filtersForm').addEventListener('submit', e => {
    e.preventDefault();
    if (activeTab === 'overview') loadOverview();
    if (activeTab === 'charts')   loadCharts();
    if (activeTab === 'insights') loadInsights();
});

document.getElementById('resetFilters').addEventListener('click', () => {
    document.getElementById('filtersForm').reset();
    if (activeTab === 'overview') loadOverview();
    if (activeTab === 'charts')   loadCharts();
    if (activeTab === 'insights') loadInsights();
});

/* ─────────────────────────────────────────
   Chart helpers
───────────────────────────────────────── */
const CHART_COLORS = {
    blue       : 'rgba(99,  102, 241, 1)',
    blueLight  : 'rgba(99,  102, 241, 0.15)',
    green      : 'rgba(16,  185, 129, 1)',
    greenLight : 'rgba(16,  185, 129, 0.15)',
    red        : 'rgba(239, 68,  68,  1)',
    redLight   : 'rgba(239, 68,  68,  0.15)',
    amber      : 'rgba(245, 158, 11,  1)',
    gray       : 'rgba(156, 163, 175, 1)',
};

const PALETTE = [
    'rgba(99,102,241,0.85)', 'rgba(16,185,129,0.85)',
    'rgba(245,158,11,0.85)', 'rgba(239,68,68,0.85)',
    'rgba(59,130,246,0.85)', 'rgba(168,85,247,0.85)',
];

const baseOpts = (yPrecision = 0) => ({
    responsive: true,
    maintainAspectRatio: false,
    plugins: { legend: { position: 'top', labels: { boxWidth: 12, padding: 16, font: { size: 12 } } } },
    scales: {
        y: { beginAtZero: true, ticks: { precision: yPrecision }, grid: { color: 'rgba(0,0,0,0.04)' } },
        x: { grid: { display: false } },
    },
});

function destroyChart(ref) { if (ref) ref.destroy(); }

/* chart instances */
let c_last7       = null;
let c_onTimeLate  = null;
let c_cvp         = null;
let c_points      = null;
let c_category    = null;
let c_priority    = null;
let c_hours       = null;
let c_historical  = null;

let historicalWeekOffset = 0;

/* ─────────────────────────────────────────
   OVERVIEW
───────────────────────────────────────── */
async function loadOverview() {
    const qs  = getQueryParams();
    const res = await fetch(`/analytics/overview-data?${qs}`);
    const d   = await res.json();

    /* KPI row 1 */
    document.getElementById('kpi_total').textContent     = d.kpis.total_tasks;
    document.getElementById('kpi_completed').textContent = d.kpis.completed_tasks;
    document.getElementById('kpi_pending').textContent   = d.kpis.pending_tasks;
    document.getElementById('kpi_pct').textContent       = d.kpis.completion_percentage + '%';

    /* KPI row 2 */
    document.getElementById('week_completed').textContent = d.week_glance.completed_this_week;
    document.getElementById('week_due').textContent       = d.week_glance.due_this_week;
    document.getElementById('week_overdue').textContent   = d.week_glance.overdue_tasks;
    document.getElementById('week_points').textContent    = d.week_glance.points_this_week;

    /* On-time vs Late doughnut */
    destroyChart(c_onTimeLate);
    c_onTimeLate = new Chart(document.getElementById('chartOnTimeLate'), {
        type: 'doughnut',
        data: {
            labels: d.onTimeLate.labels,
            datasets: [{
                data: d.onTimeLate.data,
                backgroundColor: [CHART_COLORS.green, CHART_COLORS.red],
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, padding: 16 } } },
            cutout: '68%',
        }
    });

    /* Last 7 days line */
    destroyChart(c_last7);
    c_last7 = new Chart(document.getElementById('chartLast7'), {
        type: 'line',
        data: {
            labels: d.last7CompletedChart.labels,
            datasets: [{
                label: 'Completed Tasks',
                data: d.last7CompletedChart.data,
                borderColor: CHART_COLORS.blue,
                backgroundColor: CHART_COLORS.blueLight,
                borderWidth: 2,
                tension: 0.35,
                fill: true,
                pointRadius: 4,
                pointBackgroundColor: CHART_COLORS.blue,
            }]
        },
        options: baseOpts(),
    });
}

/* ─────────────────────────────────────────
   CHARTS
───────────────────────────────────────── */
async function loadCharts() {
    const qs  = getQueryParams();
    const res = await fetch(`/analytics/charts-data?${qs}`);
    const d   = await res.json();

    /* Completed vs Pending */
    destroyChart(c_cvp);
    c_cvp = new Chart(document.getElementById('chartCompletedVsPending'), {
        type: 'line',
        data: {
            labels: d.completedVsPending.labels,
            datasets: [
                {
                    label: 'Completed',
                    data: d.completedVsPending.completed,
                    borderColor: CHART_COLORS.green,
                    backgroundColor: CHART_COLORS.greenLight,
                    borderWidth: 2,
                    tension: 0.35,
                    fill: true,
                    pointRadius: 3,
                },
                {
                    label: 'Pending',
                    data: d.completedVsPending.pending,
                    borderColor: CHART_COLORS.red,
                    backgroundColor: CHART_COLORS.redLight,
                    borderWidth: 2,
                    tension: 0.35,
                    fill: true,
                    pointRadius: 3,
                },
            ]
        },
        options: baseOpts(),
    });

    /* Points Trend */
    destroyChart(c_points);
    c_points = new Chart(document.getElementById('chartPointsTrend'), {
        type: 'bar',
        data: {
            labels: d.pointsTrend.labels,
            datasets: [{
                label: 'Points Earned',
                data: d.pointsTrend.data,
                backgroundColor: CHART_COLORS.blue,
                borderRadius: 6,
            }]
        },
        options: baseOpts(),
    });

    /* Tasks by Category */
    destroyChart(c_category);
    c_category = new Chart(document.getElementById('chartCategory'), {
        type: 'pie',
        data: {
            labels: d.tasksByCategory.labels,
            datasets: [{ data: d.tasksByCategory.data, backgroundColor: PALETTE, borderWidth: 0 }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, padding: 14 } } },
        }
    });

    /* Tasks by Priority */
    destroyChart(c_priority);
    c_priority = new Chart(document.getElementById('chartPriority'), {
        type: 'bar',
        data: {
            labels: d.tasksByPriority.labels,
            datasets: [{
                label: 'Tasks',
                data: d.tasksByPriority.data,
                backgroundColor: PALETTE,
                borderRadius: 6,
            }]
        },
        options: { ...baseOpts(), plugins: { legend: { display: false } } },
    });

    /* Peak Productivity Hours */
    destroyChart(c_hours);
    c_hours = new Chart(document.getElementById('chartProductivityHours'), {
        type: 'bar',
        data: {
            labels: d.productivityHours.labels,
            datasets: [{
                label: 'Completed Tasks',
                data: d.productivityHours.data,
                backgroundColor: CHART_COLORS.amber,
                borderRadius: 4,
            }]
        },
        options: { ...baseOpts(), plugins: { legend: { display: false } } },
    });

    /* Subtask stats */
    document.getElementById('subtask_total').textContent     = d.subtasks.total;
    document.getElementById('subtask_completed').textContent = d.subtasks.completed;
    document.getElementById('subtask_rate').textContent      = d.subtasks.rate;
    document.getElementById('subtask_progress_bar').style.width = `${d.subtasks.rate}%`;

    /* Historical week */
    await loadHistoricalWeek();
}

async function loadHistoricalWeek() {
    const category = document.querySelector('select[name="category"]').value;
    const qs = new URLSearchParams({ week_offset: historicalWeekOffset });
    if (category) qs.set('category', category);

    const res = await fetch(`/analytics/historical-week-data?${qs}`);
    const d   = await res.json();

    document.getElementById('historicalWeekLabel').textContent = d.week_label;

    destroyChart(c_historical);
    c_historical = new Chart(document.getElementById('chartHistorical'), {
        type: 'bar',
        data: {
            labels: d.labels,
            datasets: [{
                label: 'Completed',
                data: d.counts,
                backgroundColor: CHART_COLORS.blue,
                borderRadius: 6,
            }]
        },
        options: { ...baseOpts(), plugins: { legend: { display: false } } },
    });
}

document.getElementById('histPrevBtn').addEventListener('click', () => { historicalWeekOffset--; loadHistoricalWeek(); });
document.getElementById('histNextBtn').addEventListener('click', () => { historicalWeekOffset++; loadHistoricalWeek(); });

/* ─────────────────────────────────────────
   INSIGHTS
───────────────────────────────────────── */
async function loadInsights() {
    const loader = document.getElementById('insights_loader');
    const list   = document.getElementById('insights_list');

    list.innerHTML = '';
    loader.style.display = 'block';

    try {
        const res  = await fetch(`/analytics/insights-data?${getQueryParams()}`);
        const d    = await res.json();

        loader.style.display = 'none';

        if (!d.insights || d.insights.length === 0) {
            list.innerHTML = '<div class="insight-item">No insights available yet. Add more tasks to get started.</div>';
            return;
        }

        d.insights.forEach(msg => {
            const el = document.createElement('div');
            el.className = 'insight-item';
            el.innerHTML = msg;
            list.appendChild(el);
        });

    } catch (err) {
        loader.style.display = 'none';
        list.innerHTML = '<div class="insight-item">Unable to load insights right now. Please try again.</div>';
        console.error(err);
    }
}

/* ─────────────────────────────────────────
   Init
───────────────────────────────────────── */
setActiveTab('overview');
</script>
</x-app-layout>