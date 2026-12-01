/* ============================================================
   Digital Repository FST — Minimal & Professional design system
   Swiss Modernism 2.0. No new dependencies. Accessible (WCAG AA).
   ============================================================ */

/* Reset */
*, *::before, *::after { box-sizing: border-box; }
html { -webkit-text-size-adjust: 100%; }
body { margin: 0; }

:root {
    color-scheme: light dark;

    /* Semantic tokens (PRD NFR Maintainability). Scholarly navy + citation gold accent. */
    --color-primary: #1E3A5F;
    --color-on-primary: #FFFFFF;
    --color-secondary: #334155;
    --color-on-secondary: #FFFFFF;
    --color-accent: #B45309;          /* reserved for rare emphasis, not primary actions */
    --color-on-accent: #FFFFFF;
    --color-background: #F8FAFC;
    --color-foreground: #0F172A;
    --color-card: #FFFFFF;
    --color-card-foreground: #0F172A;
    --color-muted: #E9EEF5;
    --color-muted-foreground: #475569;
    --color-border: #CBD5E1;
    --color-ring: #1E3A5F;
    --color-danger: #DC2626;
    --color-success: #15803D;
    --color-on-danger: #FFFFFF;

    /* Back-compat aliases so existing markup keeps working */
    --text: var(--color-foreground);
    --muted: var(--color-muted-foreground);
    --accent: var(--color-primary);
    --accent-contrast: var(--color-on-primary);
    --danger: var(--color-danger);
    --success: var(--color-success);
    --glass-bg: var(--color-card);
    --glass-border: var(--color-border);
    --glass-shadow: 0 1px 2px rgba(15, 23, 42, .04);

    /* 4px spacing scale */
    --space-1: 4px;  --space-2: 8px;  --space-3: 12px; --space-4: 16px;
    --space-5: 20px; --space-6: 24px; --space-8: 32px; --space-10: 40px;
    --space-12: 48px; --space-16: 64px;

    --radius: 8px;
    --radius-sm: 4px;
    --radius-lg: 12px;
    --maxw: 1120px;
    --nav-height: 64px;

    --font-sans: system-ui, -apple-system, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    --text-xs: .75rem;  --text-sm: .875rem; --text-base: 1rem; --text-lg: 1.125rem;
    --text-xl: 1.25rem; --text-2xl: 1.5rem;  --text-3xl: 1.875rem;
    --leading: 1.5;
    --dur: 150ms;
}

@media (prefers-color-scheme: dark) {
    :root {
        --color-primary: #4DA3FF;
        --color-on-primary: #0B0B0D;
        --color-secondary: #94A3B8;
        --color-on-secondary: #0B0B0D;
        --color-accent: #F5A623;
        --color-on-accent: #0B0B0D;
        --color-background: #0B0B0D;
        --color-foreground: #F5F5F7;
        --color-card: #141417;
        --color-card-foreground: #F5F5F7;
        --color-muted: #1F1F24;
        --color-muted-foreground: #A1A1A8;
        --color-border: #2A2A30;
        --color-ring: #4DA3FF;
        --color-danger: #F87171;
        --color-success: #4ADE80;
        --glass-bg: var(--color-card);
        --glass-border: var(--color-border);
        --glass-shadow: 0 1px 2px rgba(0, 0, 0, .4);
    }
}

/* Typography */
body {
    font-family: var(--font-sans);
    font-size: var(--text-base);
    line-height: var(--leading);
    color: var(--color-foreground);
    background: var(--color-background);
    min-height: 100vh;
}
h1, h2, h3, h4 { line-height: 1.25; letter-spacing: -.01em; margin: 0 0 var(--space-3); font-weight: 600; color: var(--color-card-foreground); }
h1 { font-size: var(--text-3xl); }
h2 { font-size: var(--text-xl); }
h3 { font-size: var(--text-lg); }
p { margin: 0 0 var(--space-3); }
small, .meta { color: var(--color-muted-foreground); font-size: var(--text-sm); }
a { color: var(--color-primary); text-decoration: none; }
a:hover { text-decoration: underline; }

/* Links as actions: pointer cursor + visible focus */
a, button, [role="button"], summary { cursor: pointer; }
:where(a, button, input, select, textarea, summary, [tabindex]):focus-visible {
    outline: 2px solid var(--color-ring);
    outline-offset: 2px;
    border-radius: var(--radius-sm);
}

/* Cards = flat, solid, 1px border. No glass, no heavy shadow. */
.card, .glass {
    background: var(--color-card);
    color: var(--color-card-foreground);
    border: 1px solid var(--color-border);
    border-radius: var(--radius);
    box-shadow: var(--glass-shadow);
    padding: var(--space-4) var(--space-5);
    margin-bottom: var(--space-4);
}
.card h3, .glass h3 { margin: 0 0 var(--space-2); }
.glass.interactive { transition: border-color var(--dur) ease, box-shadow var(--dur) ease; }
.glass.interactive:hover { border-color: var(--color-primary); }

/* Buttons: flat, compact, accessible 44px min hit area */
.btn {
    display: inline-flex; align-items: center; justify-content: center; gap: var(--space-2);
    min-height: 44px; min-width: 44px;
    border: 1px solid var(--color-border); border-radius: var(--radius);
    padding: var(--space-2) var(--space-4);
    font: inherit; font-weight: 500;
    background: var(--color-card); color: var(--color-foreground);
    cursor: pointer;
    transition: background var(--dur) ease, border-color var(--dur) ease, color var(--dur) ease;
}
.btn:hover { text-decoration: none; border-color: var(--color-primary); }
.btn-primary { background: var(--color-primary); color: var(--color-on-primary); border-color: var(--color-primary); }
.btn-primary:hover { filter: brightness(1.08); }
.btn-ghost { background: transparent; border-color: transparent; color: var(--color-foreground); }
.btn-ghost:hover { background: var(--color-muted); }
.btn-danger { color: var(--color-danger); border-color: var(--color-danger); background: transparent; }
.btn-danger:hover { background: var(--color-danger); color: var(--color-on-danger); }

/* Layout */
.app { display: flex; flex-direction: column; min-height: 100vh; padding-top: var(--nav-height); }
.container { width: min(var(--maxw), 92vw); margin: var(--space-6) auto; flex: 1; }
.row { display: flex; gap: var(--space-2); flex-wrap: wrap; align-items: center; }
.grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: var(--space-4); }
.grid > * { min-width: 0; }
/* Two-up data panels: wide enough for tables, stacks on narrow screens */
.master-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 420px), 1fr)); gap: var(--space-4); align-items: start; }
.master-grid > .card { margin-bottom: 0; }

/* Navbar */
.navbar {
    position: sticky; top: 0; z-index: 20;
    display: flex; align-items: center; gap: var(--space-4); flex-wrap: wrap;
    width: 100%; margin: 0; padding: var(--space-3) max(4vw, var(--space-4));
    background: var(--color-card); border-bottom: 1px solid var(--color-border);
    box-shadow: var(--glass-shadow);
}
.brand {
    display: inline-flex; align-items: center; gap: var(--space-2);
    font-weight: 700; color: var(--color-foreground); font-size: var(--text-lg);
}
.brand-icon { width: 20px; height: 20px; color: var(--color-primary); flex-shrink: 0; }
.brand span { color: var(--color-muted-foreground); font-weight: 500; }

.nav-links {
    display: flex; gap: var(--space-2); flex-wrap: wrap; flex: 1; justify-content: center;
    min-width: 0;
}
.nav-link {
    display: inline-flex; align-items: center; gap: var(--space-2);
    min-height: 44px; padding: var(--space-1) var(--space-3);
    border-radius: var(--radius); color: var(--color-muted-foreground);
    font-size: var(--text-sm); font-weight: 500;
    white-space: nowrap; transition: color var(--dur) ease, background var(--dur) ease;
}
.nav-link:hover { color: var(--color-primary); background: var(--color-muted); text-decoration: none; }
.nav-link:focus-visible { outline: 2px solid var(--color-ring); outline-offset: 2px; }
.nav-icon { width: 18px; height: 18px; flex-shrink: 0; }
.nav-active { color: var(--color-primary); background: rgba(30, 58, 95, 0.08); border-bottom: 2px solid var(--color-primary); }

.nav-actions {
    display: flex; align-items: center; gap: var(--space-2); flex-wrap: wrap;
}
.lang-switch { display: inline-flex; border: 1px solid var(--color-border); border-radius: var(--radius); overflow: hidden; }
.lang-switch .lang-btn {
    padding: var(--space-1) var(--space-3); min-height: 44px;
    display: inline-flex; align-items: center; color: var(--color-muted-foreground);
    font-size: var(--text-sm); font-weight: 600; transition: background var(--dur) ease, color var(--dur) ease;
}
.lang-switch .lang-btn:hover { background: var(--color-muted); color: var(--color-foreground); text-decoration: none; }
.lang-switch .lang-btn.lang-active { background: var(--color-primary); color: var(--color-on-primary); }

/* Mobile toggle */
.nav-toggle {
    display: none; align-items: center; justify-content: center;
    width: 44px; height: 44px; padding: 0; border: 1px solid var(--color-border);
    border-radius: var(--radius); background: var(--color-card); color: var(--color-foreground);
    cursor: pointer; transition: border-color var(--dur) ease;
}
.nav-toggle:hover { border-color: var(--color-primary); }
.nav-toggle:focus-visible { outline: 2px solid var(--color-ring); outline-offset: 2px; }
.nav-toggle .nav-toggle-icon { width: 20px; height: 20px; flex-shrink: 0; }

/* Mobile overlay panel */
#mobile-nav {
    position: fixed; inset: 0; z-index: 30; display: flex; flex-direction: column;
    background: var(--color-card); padding: var(--space-6) var(--space-4);
    transform: translateX(100%); transition: transform 220ms ease;
    border-left: 1px solid var(--color-border); overflow-y: auto;
}
body.nav-open #mobile-nav { transform: translateX(0); }
#mobile-nav .nav-links { flex-direction: column; gap: 0; align-items: stretch; }
#mobile-nav .nav-link {
    width: 100%; justify-content: flex-start; padding: var(--space-3) var(--space-4);
    border-radius: 0; border-bottom: 1px solid var(--color-border);
}
#mobile-nav .nav-link:hover { background: var(--color-muted); border-bottom-color: transparent; }
#mobile-nav .nav-active { background: rgba(30, 58, 95, 0.08); border-bottom-color: var(--color-primary); }

/* Mobile nav actions stacked */
#mobile-nav .nav-actions { flex-direction: column; gap: var(--space-2); margin-top: var(--space-4); }
#mobile-nav .lang-switch { width: 100%; justify-content: center; }
#mobile-nav .lang-switch .lang-btn { width: 48%; padding: var(--space-2) var(--space-3); }
#mobile-nav .btn { width: 100%; justify-content: center; }

@media (min-width: 768px) {
    .nav-toggle { display: none; }
    #mobile-nav { display: none !important; }
    body.nav-open { overflow: auto; }
}

@media (max-width: 767px) {
    .nav-toggle { display: inline-flex; }
    .nav-links { position: fixed; inset: 0; display: none !important; }
    .nav-actions { position: fixed; inset: 0; display: none !important; }
}

@media (prefers-reduced-motion: reduce) {
    #mobile-nav { transition: none !important; }
    .nav-link { transition: none !important; }
}

/* Hero */
.hero { padding: var(--space-8) var(--space-5); margin-bottom: var(--space-6); }
.hero h1 { margin-bottom: var(--space-2); }

/* Filters */
.filters { padding: var(--space-4); margin-bottom: var(--space-5); }
.filters-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: var(--space-3); align-items: end; }
.filters-search { grid-column: 1 / -1; }
.filters-actions { display: flex; gap: var(--space-2); flex-wrap: wrap; align-items: center; justify-content: flex-end; margin-top: var(--space-3); }
.filters label { display: flex; flex-direction: column; gap: var(--space-1); font-size: var(--text-sm); color: var(--color-muted-foreground); }
.filters input, .filters select, .form input, .form select, .form textarea {
    font: inherit; color: var(--color-foreground); background: var(--color-card);
    border: 1px solid var(--color-border); border-radius: var(--radius); padding: var(--space-2) var(--space-3);
    min-height: 44px; width: 100%;
}
.form input[type="checkbox"] { width: auto; min-height: 0; }

/* Forms */
.form { display: grid; gap: var(--space-3); max-width: 640px; }
.form label { display: flex; flex-direction: column; gap: var(--space-1); font-weight: 600; }
.form .hint { color: var(--color-muted-foreground); font-weight: 400; font-size: var(--text-sm); }

/* Badges */
.badge {
    display: inline-block; padding: 2px var(--space-2); border-radius: var(--radius-sm);
    border: 1px solid var(--color-border); font-size: var(--text-xs); color: var(--color-muted-foreground); background: var(--color-muted);
}

/* Count + pagination */
.count { color: var(--color-muted-foreground); margin-bottom: var(--space-3); }
.pagination { display: flex; gap: var(--space-1); flex-wrap: wrap; align-items: center; justify-content: center; margin-top: var(--space-6); }
.pagination a, .pagination span { padding: var(--space-2) var(--space-3); border-radius: var(--radius); border: 1px solid var(--color-border); min-height: 44px; display: inline-flex; align-items: center; }
.pagination .active { background: var(--color-primary); color: var(--color-on-primary); border-color: var(--color-primary); }
.pagination .disabled { opacity: .5; }

/* Tables */
.table-wrap { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; }
th, td { text-align: left; padding: var(--space-2) var(--space-3); border-bottom: 1px solid var(--color-border); vertical-align: top; }
th { color: var(--color-muted-foreground); font-size: var(--text-sm); font-weight: 600; }

/* Toasts */
.toast { padding: var(--space-3) var(--space-4); margin-bottom: var(--space-4); border-left-width: 4px; }
.toast ul { margin: 0; padding-left: var(--space-5); }
.toast-success { border-color: var(--color-success); }
.toast-error { border-color: var(--color-danger); }

/* PDF */
.pdf-frame { width: 100%; height: min(75vh, 900px); border: 1px solid var(--color-border); border-radius: var(--radius); background: var(--color-muted); }

/* KPI */
.kpi { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: var(--space-4); margin-bottom: var(--space-6); }
.kpi .card { margin: 0; text-align: center; }
.kpi .num { font-size: var(--text-3xl); font-weight: 700; }

/* Reviews */
.review { padding: var(--space-3) 0; border-bottom: 1px solid var(--color-border); }
.review:last-child { border-bottom: 0; }
.stars { color: var(--color-accent); letter-spacing: 2px; }

/* Footer */
.footer { text-align: center; padding: var(--space-4); margin: var(--space-6) auto var(--space-4); width: min(var(--maxw), 92vw); color: var(--color-muted-foreground); border-top: 1px solid var(--color-border); border-radius: 0; box-shadow: none; }

/* Motion: subtle, 150ms; respect reduced-motion */
@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after { transition: none !important; animation: none !important; }
    .glass.interactive:hover { transform: none; }
}

/* Responsive: 640 / 768 / 1024 */
@media (max-width: 1024px) {
    h1 { font-size: var(--text-2xl); }
}
@media (max-width: 768px) {
    .container { width: 94vw; }
    .hero { padding: var(--space-6) var(--space-4); }
}
@media (max-width: 640px) {
    .navbar { position: static; }
    .nav-links { width: 100%; }
    .filters-grid { grid-template-columns: 1fr; }
    .filters-search { grid-column: auto; }
    .filters-actions { justify-content: stretch; }
    .filters-actions .btn { flex: 1 1 0; }
    .pdf-frame { height: 60vh; }
    .kpi { grid-template-columns: 1fr 1fr; }
}
/* Page header row: title left, actions right; collapse on mobile */
.page-header { display: flex; align-items: center; justify-content: space-between; gap: var(--space-4); flex-wrap: wrap; margin-bottom: var(--space-4); }
.page-header h1 { margin: 0; }
