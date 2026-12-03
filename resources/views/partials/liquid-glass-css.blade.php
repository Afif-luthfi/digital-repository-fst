/* ============================================================
   Digital Repository FST — Bento editorial design system
   Plus Jakarta Sans · 8px spacing scale · WCAG AA · light/dark
   ============================================================ */

/* Reset */
*, *::before, *::after { box-sizing: border-box; }
html { -webkit-text-size-adjust: 100%; scroll-behavior: smooth; }
body { margin: 0; }
img, svg { display: block; max-width: 100%; }

:root {
    color-scheme: light dark;

    /* 60% background · 30% surface · 10% accent */
    --color-primary: #1D4ED8;
    --color-on-primary: #FFFFFF;
    --color-secondary: #0B1220;
    --color-on-secondary: #FFFFFF;
    --color-accent: #1D4ED8;
    --color-on-accent: #FFFFFF;
    --color-background: #F5F7FA;
    --color-foreground: #0B1220;
    --color-card: #FFFFFF;
    --color-card-foreground: #0B1220;
    --color-muted: #EDF1F7;
    --color-muted-foreground: #55617A;
    --color-border: #E1E6EF;
    --color-ring: #1D4ED8;
    --color-danger: #B91C1C;
    --color-on-danger: #FFFFFF;
    --color-success: #15803D;

    /* Back-compat aliases for existing markup */
    --text: var(--color-foreground);
    --muted: var(--color-muted-foreground);
    --accent: var(--color-primary);
    --accent-contrast: var(--color-on-primary);
    --danger: var(--color-danger);
    --success: var(--color-success);
    --accent-soft: #E8EFFF;
    --accent-hover: #1E40AF;

    /* Dark feature panel (hero, upload card) */
    --panel-bg: #0B1220;
    --panel-glow: rgba(37, 99, 235, .38);
    --panel-ink: #F5F7FA;
    --panel-muted: #A9B6CC;
    --panel-border: rgba(255, 255, 255, .12);

    --glass-bg: var(--color-card);
    --glass-border: var(--color-border);
    --shadow-sm: 0 1px 2px rgba(11, 18, 32, .05);
    --shadow-md: 0 24px 48px -32px rgba(11, 18, 32, .45);

    /* 8px spacing scale */
    --space-1: 8px;  --space-2: 16px; --space-3: 24px; --space-4: 32px;
    --space-5: 40px; --space-6: 48px; --space-8: 64px; --space-10: 80px; --space-12: 96px;

    --radius: 16px;
    --radius-sm: 8px;
    --radius-md: 12px;
    --radius-pill: 999px;
    --maxw: 1200px;
    --gutter: 24px;
    --nav-height: 72px;

    --font-sans: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    --text-xs: .75rem;  --text-sm: .875rem; --text-base: 1rem; --text-lg: 1.125rem;
    --text-xl: 1.375rem; --text-2xl: 1.75rem; --text-3xl: 2.25rem;
    --leading: 1.65;
    --dur: 180ms;
}

@media (prefers-color-scheme: dark) {
    :root {
        --color-primary: #7EB0FF;
        --color-on-primary: #06101F;
        --color-secondary: #E8EDF5;
        --color-on-secondary: #07090D;
        --color-accent: #7EB0FF;
        --color-on-accent: #06101F;
        --color-background: #07090D;
        --color-foreground: #E8EDF5;
        --color-card: #0F131A;
        --color-card-foreground: #E8EDF5;
        --color-muted: #151B24;
        --color-muted-foreground: #9AA6B8;
        --color-border: #232B38;
        --color-ring: #7EB0FF;
        --color-danger: #F87171;
        --color-on-danger: #1A0505;
        --color-success: #4ADE80;
        --accent-soft: #13213A;
        --accent-hover: #A9C8FF;
        --panel-bg: #101A2E;
        --panel-glow: rgba(126, 176, 255, .22);
        --panel-border: rgba(255, 255, 255, .1);
        --shadow-sm: 0 1px 2px rgba(0, 0, 0, .5);
        --shadow-md: 0 24px 48px -28px rgba(0, 0, 0, .8);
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
    text-rendering: optimizeLegibility;
    -webkit-font-smoothing: antialiased;
}

h1, h2, h3, h4 {
    margin: 0 0 var(--space-2);
    line-height: 1.2;
    letter-spacing: -.02em;
    font-weight: 700;
    color: var(--color-card-foreground);
    text-wrap: balance;
}
h1 { font-size: clamp(2rem, 3.2vw, 2.75rem); letter-spacing: -.035em; line-height: 1.1; font-weight: 800; }
h2 { font-size: var(--text-xl); }
h3 { font-size: var(--text-lg); }
p { margin: 0 0 var(--space-2); }
p:last-child { margin-bottom: 0; }
small, .meta { color: var(--color-muted-foreground); font-size: var(--text-sm); }
.lead {
    font-size: clamp(1rem, 1.4vw, 1.1875rem);
    line-height: 1.7;
    color: var(--color-muted-foreground);
    max-width: 54ch;
}
a { color: var(--color-primary); text-decoration: none; }
a:hover { text-decoration: underline; text-underline-offset: 3px; }

::selection { background: var(--accent-soft); color: var(--color-foreground); }

/* Focus + interaction */
a, button, [role="button"], summary, label[for] { cursor: pointer; }
:where(a, button, input, select, textarea, summary, [tabindex]):focus-visible {
    outline: 2px solid var(--color-ring);
    outline-offset: 2px;
    border-radius: 6px;
}

/* Skip link */
.skip-link {
    position: fixed; top: 8px; left: 8px; z-index: 100;
    padding: 10px 16px; border-radius: var(--radius-sm);
    background: var(--color-primary); color: var(--color-on-primary);
    font-weight: 600; transform: translateY(-160%);
    transition: transform var(--dur) ease;
}
.skip-link:focus { transform: translateY(0); text-decoration: none; }

/* Layout */
.app { display: flex; flex-direction: column; min-height: 100vh; }
.container {
    width: min(var(--maxw), 100% - 2 * var(--gutter));
    margin-inline: auto;
    flex: 1;
    padding-block: var(--space-5) var(--space-8);
}
.row { display: flex; gap: 12px; flex-wrap: wrap; align-items: center; }
.inline { display: inline; }
.grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: var(--space-3); }
.grid > * { min-width: 0; }
.master-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 420px), 1fr)); gap: var(--space-3); align-items: start; }
.master-grid > .card { margin-bottom: 0; }
.page-header { display: flex; align-items: center; justify-content: space-between; gap: var(--space-2); flex-wrap: wrap; margin-bottom: var(--space-3); }
.page-header h1 { margin: 0; }
.section-head {
    display: flex; align-items: flex-end; justify-content: space-between;
    gap: var(--space-2); flex-wrap: wrap;
    margin-bottom: var(--space-3);
}
.section-head h2 { margin: 0; }
.section-head .count { margin: 0; }

/* Top navigation */
.navbar {
    position: sticky; top: 0; z-index: 50;
    background: var(--color-background);
    background: color-mix(in srgb, var(--color-background) 88%, transparent);
    border-bottom: 1px solid var(--color-border);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
}
.nav-inner {
    display: flex; align-items: center; gap: var(--space-3);
    width: min(var(--maxw), 100% - 2 * var(--gutter));
    min-height: var(--nav-height);
    margin-inline: auto;
}
.brand {
    display: inline-flex; align-items: center; gap: 12px;
    font-weight: 800; font-size: var(--text-base); letter-spacing: -.02em;
    color: var(--color-foreground); white-space: nowrap;
}
.brand:hover { text-decoration: none; }
.brand-mark {
    display: inline-flex; align-items: center; justify-content: center;
    width: 38px; height: 38px; flex-shrink: 0;
    border-radius: 11px;
    background: var(--color-primary); color: var(--color-on-primary);
    box-shadow: 0 6px 16px -8px var(--color-primary);
}
.brand-icon { width: 20px; height: 20px; color: currentColor; flex-shrink: 0; }
.brand-text { display: inline-flex; align-items: baseline; gap: 6px; }
.brand-sub { color: var(--color-muted-foreground); font-weight: 500; font-size: var(--text-sm); }

.nav-links { display: flex; align-items: center; gap: 2px; flex: 1; min-width: 0; }
.nav-link {
    display: inline-flex; align-items: center; gap: 8px;
    min-height: 40px; padding: 8px 10px;
    border-radius: var(--radius-md);
    color: var(--color-muted-foreground);
    font-size: var(--text-sm); font-weight: 600;
    white-space: nowrap;
    transition: color var(--dur) ease, background var(--dur) ease;
}
.nav-link:hover { color: var(--color-foreground); background: var(--color-muted); text-decoration: none; }
.nav-icon { width: 17px; height: 17px; flex-shrink: 0; opacity: .85; }
.nav-active, .nav-active:hover { color: var(--color-primary); background: var(--accent-soft); }

.nav-actions { display: flex; align-items: center; gap: 8px; margin-left: auto; }
.nav-actions .btn { min-height: 40px; padding: 8px 16px; font-size: var(--text-sm); }
.lang-switch {
    display: inline-flex; align-items: center; gap: 2px;
    padding: 3px; border-radius: var(--radius-pill);
    background: var(--color-muted);
}
.lang-btn {
    display: inline-flex; align-items: center; justify-content: center;
    min-height: 34px; min-width: 40px; padding: 4px 10px;
    border-radius: var(--radius-pill);
    color: var(--color-muted-foreground);
    font-size: var(--text-xs); font-weight: 700; letter-spacing: .04em;
    transition: background var(--dur) ease, color var(--dur) ease;
}
.lang-btn:hover { color: var(--color-foreground); text-decoration: none; }
.lang-btn.lang-active { background: var(--color-card); color: var(--color-foreground); box-shadow: var(--shadow-sm); }

.icon-btn {
    display: inline-flex; align-items: center; justify-content: center;
    width: 44px; height: 44px; flex-shrink: 0; padding: 0;
    border: 1px solid var(--color-border); border-radius: var(--radius-md);
    background: var(--color-card); color: var(--color-foreground);
    transition: border-color var(--dur) ease, background var(--dur) ease;
}
.icon-btn:hover { border-color: var(--color-primary); background: var(--color-muted); }
.nav-toggle { display: none; }

/* Mobile navigation panel */
.mobile-panel {
    position: fixed; inset: 0; z-index: 60;
    display: flex; flex-direction: column; gap: var(--space-3);
    padding: var(--space-2) var(--space-2) var(--space-4);
    background: var(--color-background);
    visibility: hidden;
    transform: translateX(100%);
    transition: transform 200ms ease, visibility 200ms ease;
    overflow-y: auto;
}
body.nav-open { overflow: hidden; }
body.nav-open .mobile-panel { visibility: visible; transform: translateX(0); }
.mobile-head { display: flex; align-items: center; justify-content: space-between; gap: var(--space-2); min-height: 48px; }
.mobile-links { display: flex; flex-direction: column; gap: 4px; }
.mobile-links .nav-link {
    width: 100%; justify-content: flex-start;
    min-height: 48px; padding: 12px 16px; font-size: var(--text-base);
}
.mobile-foot {
    margin-top: auto; display: flex; flex-direction: column; gap: var(--space-2);
    padding-top: var(--space-3); border-top: 1px solid var(--color-border);
}
.mobile-foot .lang-switch { width: 100%; justify-content: center; }
.mobile-foot .lang-btn { flex: 1; }
.mobile-foot .btn { width: 100%; }

@media (min-width: 1280px) {
    .mobile-panel { display: none; }
    body.nav-open { overflow: auto; }
}
@media (max-width: 1279px) {
    .nav-links, .nav-actions { display: none; }
    .nav-toggle { display: inline-flex; margin-left: auto; }
}

/* Buttons */
.btn {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    min-height: 44px; padding: 10px 18px;
    border: 1px solid var(--color-border); border-radius: var(--radius-md);
    font: inherit; font-size: .9375rem; font-weight: 600; line-height: 1.2;
    background: var(--color-card); color: var(--color-foreground);
    text-decoration: none; white-space: nowrap;
    transition: background var(--dur) ease, border-color var(--dur) ease,
                color var(--dur) ease, box-shadow var(--dur) ease, transform var(--dur) ease;
}
.btn:hover { text-decoration: none; border-color: var(--color-muted-foreground); background: var(--color-muted); }
.btn:active { transform: translateY(1px); }
.btn-primary {
    background: var(--color-primary); color: var(--color-on-primary);
    border-color: var(--color-primary);
    box-shadow: 0 8px 20px -12px var(--color-primary);
}
.btn-primary:hover { background: var(--accent-hover); border-color: var(--accent-hover); color: var(--color-on-primary); }
.btn-ghost { background: transparent; border-color: transparent; }
.btn-ghost:hover { background: var(--color-muted); border-color: transparent; }
.btn-danger { background: transparent; border-color: color-mix(in srgb, var(--color-danger) 40%, transparent); color: var(--color-danger); }
.btn-danger:hover { background: var(--color-danger); border-color: var(--color-danger); color: var(--color-on-danger); }
.btn-lg { min-height: 52px; padding: 14px 24px; font-size: var(--text-base); border-radius: var(--radius); }
.btn[disabled] { opacity: .5; cursor: not-allowed; }

/* Cards */
.card, .glass {
    background: var(--color-card);
    color: var(--color-card-foreground);
    border: 1px solid var(--color-border);
    border-radius: var(--radius);
    box-shadow: var(--shadow-sm);
    padding: var(--space-3);
    margin-bottom: var(--space-3);
}
.card h2, .glass h2, .card h3, .glass h3 { margin-top: 0; }
.card h1 { margin-top: 0; }
.glass.interactive { transition: border-color var(--dur) ease, box-shadow var(--dur) ease, transform var(--dur) ease; }
.glass.interactive:hover {
    border-color: color-mix(in srgb, var(--color-primary) 45%, var(--color-border));
    box-shadow: var(--shadow-md);
    transform: translateY(-2px);
}
.card h3 a { color: inherit; }
.card h3 a:hover { color: var(--color-primary); text-decoration: none; }

/* Hero */
.hero {
    display: grid;
    grid-template-columns: minmax(0, 1.1fr) minmax(0, .9fr);
    gap: var(--space-6);
    align-items: center;
    padding-block: var(--space-6) var(--space-8);
}
.hero h1 { font-size: clamp(2.4rem, 4.6vw, 3.9rem); max-width: 16ch; margin-bottom: var(--space-3); }
.hero .lead { margin-bottom: var(--space-4); }
.eyebrow {
    display: inline-flex; align-items: center; gap: 8px;
    margin: 0 0 var(--space-2);
    font-size: var(--text-xs); font-weight: 700;
    letter-spacing: .16em; text-transform: uppercase;
    color: var(--color-primary);
}
.eyebrow-dot { width: 7px; height: 7px; border-radius: 50%; background: currentColor; flex-shrink: 0; }
.hero-actions { display: flex; flex-wrap: wrap; gap: 12px; }

.hero-panel {
    position: relative; overflow: hidden;
    padding: var(--space-4);
    border: 1px solid var(--panel-border);
    border-radius: var(--radius);
    background:
        radial-gradient(120% 120% at 100% 0%, var(--panel-glow), transparent 58%),
        var(--panel-bg);
    color: var(--panel-ink);
    box-shadow: var(--shadow-md);
}
.panel-kicker {
    margin: 0 0 var(--space-3);
    font-size: var(--text-xs); font-weight: 700;
    letter-spacing: .16em; text-transform: uppercase;
    color: var(--panel-muted);
}
.panel-label { display: block; margin-bottom: 8px; font-size: var(--text-sm); font-weight: 600; color: var(--panel-muted); }
.search-row { display: flex; gap: 8px; }
.search-row input {
    flex: 1; min-width: 0;
    font: inherit; font-size: var(--text-base);
    min-height: 48px; padding: 10px 16px;
    color: var(--panel-ink);
    background: rgba(255, 255, 255, .08);
    border: 1px solid var(--panel-border);
    border-radius: var(--radius-md);
    transition: border-color var(--dur) ease, box-shadow var(--dur) ease;
}
.search-row input::placeholder { color: var(--panel-muted); opacity: .85; }
.search-row input:focus {
    outline: none;
    border-color: #9CC0FF;
    box-shadow: 0 0 0 3px rgba(126, 176, 255, .25);
}
.search-row .btn { min-height: 48px; flex-shrink: 0; }
.panel-stats {
    display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-2);
    margin: var(--space-3) 0 0; padding-top: var(--space-3);
    border-top: 1px solid var(--panel-border);
}
.panel-stats dt {
    font-size: var(--text-xs); font-weight: 600;
    letter-spacing: .1em; text-transform: uppercase;
    color: var(--panel-muted);
}
.panel-stats dd { margin: 4px 0 0; font-size: 1.5rem; font-weight: 800; letter-spacing: -.03em; }

/* Bento grid */
.bento {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: var(--space-3);
    margin-bottom: var(--space-8);
}
.bento-card {
    display: flex; flex-direction: column;
    padding: var(--space-4);
    background: var(--color-card);
    border: 1px solid var(--color-border);
    border-radius: var(--radius);
    box-shadow: var(--shadow-sm);
}
.bento-wide { grid-column: span 2; }
.bento-head { display: flex; align-items: center; justify-content: space-between; gap: var(--space-2); margin-bottom: var(--space-2); }
.bento-head h2 { margin: 0; font-size: var(--text-lg); }
.bento-head .meta { white-space: nowrap; }
.chips { display: flex; flex-wrap: wrap; gap: 8px; }
.chip {
    display: inline-flex; align-items: center;
    min-height: 38px; padding: 8px 16px;
    border-radius: var(--radius-pill);
    background: var(--color-muted);
    color: var(--color-foreground);
    font-size: var(--text-sm); font-weight: 600;
    transition: background var(--dur) ease, color var(--dur) ease;
}
.chip:hover, .chip:focus-visible {
    background: var(--accent-soft);
    color: var(--color-primary);
    text-decoration: none;
}
.chip-active { background: var(--color-primary); color: var(--color-on-primary); }
.chip-active:hover, .chip-active:focus-visible { background: var(--accent-hover); color: var(--color-on-primary); }
.stat-value {
    margin: 0 0 4px;
    font-size: clamp(2.75rem, 5vw, 3.75rem);
    font-weight: 800; line-height: 1; letter-spacing: -.04em;
}
.stat-label { margin: 0; font-weight: 600; color: var(--color-muted-foreground); }
.bento-dark {
    justify-content: space-between;
    background:
        radial-gradient(120% 120% at 100% 0%, var(--panel-glow), transparent 58%),
        var(--panel-bg);
    border-color: var(--panel-border);
    color: var(--panel-ink);
}
.bento-dark h2 { color: var(--panel-ink); }
.bento-dark p { max-width: 46ch; color: var(--panel-muted); margin-bottom: var(--space-3); }

/* Catalog filters */
.catalog { scroll-margin-top: calc(var(--nav-height) + 16px); }
.filters {
    padding: var(--space-3);
    margin-bottom: var(--space-3);
    background: var(--color-card);
    border: 1px solid var(--color-border);
    border-radius: var(--radius);
    box-shadow: var(--shadow-sm);
}
.filters-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: var(--space-2); align-items: end; }
.filters-search { grid-column: 1 / -1; }
.filters label { display: flex; flex-direction: column; gap: 8px; font-size: var(--text-sm); font-weight: 600; color: var(--color-muted-foreground); }
.filters-actions { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; justify-content: flex-end; margin-top: var(--space-2); }
.filters input, .filters select, .form input, .form select, .form textarea {
    font: inherit; font-size: var(--text-base);
    color: var(--color-foreground); background: var(--color-background);
    border: 1px solid var(--color-border); border-radius: var(--radius-md);
    padding: 10px 14px; min-height: 44px; width: 100%;
    transition: border-color var(--dur) ease, box-shadow var(--dur) ease, background var(--dur) ease;
}
.filters input[type="search"], .filters input[type="text"], .form input[type="text"],
.filters input[type="number"], .form input[type="number"], .form input[type="email"],
.form input[type="password"] { background: var(--color-card); }
.filters input:focus, .filters select:focus, .form input:focus, .form select:focus, .form textarea:focus {
    outline: none;
    border-color: var(--color-primary);
    box-shadow: 0 0 0 3px color-mix(in srgb, var(--color-primary) 18%, transparent);
}
.filters input::placeholder, .form input::placeholder, .form textarea::placeholder { color: var(--color-muted-foreground); opacity: .8; }

/* Forms */
.form { display: grid; gap: var(--space-2); max-width: 640px; }
.form label { display: flex; flex-direction: column; gap: 8px; font-weight: 600; }
.form .hint { color: var(--color-muted-foreground); font-weight: 400; font-size: var(--text-sm); }
.form input[type="checkbox"] { width: auto; min-height: 0; accent-color: var(--color-primary); }

/* Badges + counts */
.badge {
    display: inline-flex; align-items: center;
    padding: 3px 10px;
    border-radius: var(--radius-pill);
    background: var(--accent-soft); color: var(--color-primary);
    font-size: var(--text-xs); font-weight: 700;
    white-space: nowrap;
}
.count { color: var(--color-muted-foreground); margin-bottom: var(--space-2); }

/* Pagination */
.pagination {
    display: flex; gap: 8px; flex-wrap: wrap; align-items: center;
    justify-content: center; margin-top: var(--space-6);
}
.pagination .page-link {
    display: inline-flex; align-items: center; justify-content: center;
    min-height: 44px; padding: 8px 18px;
    border: 1px solid var(--color-border); border-radius: var(--radius-md);
    background: var(--color-card); color: var(--color-foreground);
    font-size: var(--text-sm); font-weight: 600;
    transition: border-color var(--dur) ease, background var(--dur) ease, color var(--dur) ease;
}
.pagination a.page-link:hover { border-color: var(--color-primary); color: var(--color-primary); text-decoration: none; }
.pagination .is-disabled { opacity: .45; cursor: not-allowed; }
.pagination .page-status { padding: 0 8px; font-size: var(--text-sm); font-weight: 600; color: var(--color-muted-foreground); }

/* Tables */
.table-wrap { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; }
th, td { text-align: left; padding: 12px 14px; border-bottom: 1px solid var(--color-border); vertical-align: top; }
th { color: var(--color-muted-foreground); font-size: var(--text-xs); font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
tbody tr { transition: background var(--dur) ease; }
tbody tr:hover { background: var(--color-muted); }
tbody tr:last-child td { border-bottom: 0; }

/* Toasts */
.toast { padding: 12px 16px; margin-bottom: var(--space-3); border-left: 4px solid var(--color-border); }
.toast ul { margin: 0; padding-left: var(--space-3); }
.toast-success { border-left-color: var(--color-success); }
.toast-error { border-left-color: var(--color-danger); }

/* PDF */
.pdf-frame { width: 100%; height: min(75vh, 900px); border: 1px solid var(--color-border); border-radius: var(--radius-md); background: var(--color-muted); }

/* KPI */
.kpi { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: var(--space-3); margin-bottom: var(--space-6); }
.kpi .card { margin: 0; }
.kpi .num { font-size: clamp(2rem, 3.4vw, 2.75rem); font-weight: 800; line-height: 1.1; letter-spacing: -.03em; }

/* Reviews */
.review { padding: var(--space-2) 0; border-bottom: 1px solid var(--color-border); }
.review:last-child { border-bottom: 0; }
.stars { color: var(--color-primary); letter-spacing: 2px; }

/* Footer */
.footer {
    border-top: 1px solid var(--color-border);
    background: var(--color-card);
    margin-top: auto;
}
.footer-inner {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr;
    gap: var(--space-4);
    width: min(var(--maxw), 100% - 2 * var(--gutter));
    margin-inline: auto;
    padding-block: var(--space-6) var(--space-4);
}
.footer-brand p { max-width: 36ch; margin: var(--space-2) 0 0; color: var(--color-muted-foreground); font-size: var(--text-sm); }
.footer-title {
    margin: 0 0 12px;
    font-size: var(--text-xs); font-weight: 700;
    letter-spacing: .14em; text-transform: uppercase;
    color: var(--color-muted-foreground);
}
.footer-links { display: flex; flex-direction: column; gap: 8px; align-items: flex-start; }
.footer-links a { color: var(--color-foreground); font-size: var(--text-sm); font-weight: 500; }
.footer-links a:hover { color: var(--color-primary); }
.footer-meta { display: flex; flex-direction: column; gap: 12px; align-items: flex-start; }
.footer-meta .meta { font-size: var(--text-xs); }

/* Utilities */
.sr-only {
    position: absolute; width: 1px; height: 1px;
    padding: 0; margin: -1px; overflow: hidden;
    clip: rect(0, 0, 0, 0); border: 0; white-space: nowrap;
}

/* Reduced motion */
@media (prefers-reduced-motion: reduce) {
    html { scroll-behavior: auto; }
    *, *::before, *::after { transition: none !important; animation: none !important; }
    .glass.interactive:hover { transform: none; }
}

/* Responsive */
@media (max-width: 1023px) {
    .hero { grid-template-columns: 1fr; gap: var(--space-4); padding-block: var(--space-4) var(--space-6); }
    .hero h1 { max-width: 20ch; }
    .bento { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .footer-inner { grid-template-columns: 1fr 1fr; }
    .footer-brand { grid-column: 1 / -1; }
}
@media (max-width: 767px) {
    :root { --gutter: 16px; }
    .container { padding-block: var(--space-4) var(--space-6); }
    .nav-inner { min-height: 64px; }
    .hero-panel { padding: var(--space-3); }
    .bento { grid-template-columns: 1fr; margin-bottom: var(--space-6); }
    .bento-wide { grid-column: auto; }
    .grid { grid-template-columns: 1fr; }
    .filters-grid { grid-template-columns: 1fr; }
    .filters-search { grid-column: auto; }
    .filters-actions { justify-content: stretch; }
    .filters-actions .btn { flex: 1 1 0; }
    .footer-inner { grid-template-columns: 1fr; gap: var(--space-3); }
    .kpi { grid-template-columns: 1fr 1fr; }
    .pdf-frame { height: 60vh; }
    .card, .glass { padding: var(--space-2); }
    .hero-panel .search-row { flex-direction: column; }
    .hero-panel .search-row .btn { width: 100%; }
}
@media (max-width: 560px) {
    .brand-sub { display: none; }
    h1 { font-size: 1.85rem; }
    .stat-value { font-size: 2.5rem; }
    .hero-actions .btn { flex: 1 1 auto; }
}
