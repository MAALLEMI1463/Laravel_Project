<!DOCTYPE html>
<!-- {{-- Dans ton layout ou en haut de dashboard.blade.php --}}
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-error">
        {{ session('error') }}
    </div>
@endif -->
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>AutoElite — Tableau de bord Admin</title>

  <!-- Google Fonts : Nunito (body) + Plus Jakarta Sans (display) -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet" />

  <!-- Lucide icons (SVG sprite via CDN) -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/lucide/0.263.1/lucide.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    /* =====================================================
       CSS CUSTOM PROPERTIES — design tokens
    ===================================================== */
    :root {
      --blue-900: #0c1f4a;
      --blue-800: #133270;
      --blue-700: #1a4699;
      --blue-600: #1e55c2;
      --blue-500: #2563eb;
      --blue-400: #3b82f6;
      --blue-300: #93c5fd;
      --blue-100: #dbeafe;
      --blue-50:  #eff6ff;

      --white:    #ffffff;
      --gray-50:  #f8fafc;
      --gray-100: #f1f5f9;
      --gray-200: #e2e8f0;
      --gray-400: #94a3b8;
      --gray-500: #64748b;
      --gray-700: #334155;
      --gray-900: #0f172a;

      --accent-green:  #10b981;
      --accent-amber:  #f59e0b;
      --accent-red:    #ef4444;
      --accent-violet: #8b5cf6;

      --sidebar-w:     260px;
      --sidebar-w-col: 72px;

      --radius-sm: 8px;
      --radius-md: 14px;
      --radius-lg: 20px;
      --radius-xl: 28px;

      --shadow-card: 0 2px 12px rgba(37,99,235,.08), 0 1px 3px rgba(0,0,0,.06);
      --shadow-hover: 0 8px 28px rgba(37,99,235,.15), 0 2px 6px rgba(0,0,0,.08);
      --shadow-sidebar: 4px 0 24px rgba(12,31,74,.12);

      --transition: .22s cubic-bezier(.4,0,.2,1);
    }

    /* =====================================================
       RESET & BASE
    ===================================================== */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    html { font-size: 15px; }

    body {
      font-family: 'Nunito', sans-serif;
      background: var(--gray-50);
      color: var(--gray-900);
      min-height: 100vh;
      display: flex;
      overflow-x: hidden;
    }

    a { text-decoration: none; color: inherit; }
    ul { list-style: none; }

    /* =====================================================
       SIDEBAR
    ===================================================== */
    .sidebar {
      position: fixed;
      top: 0; left: 0;
      width: var(--sidebar-w);
      height: 100vh;
      background: linear-gradient(180deg, #e0f2fe 0%, #bae6fd 100%);
      box-shadow: var(--shadow-sidebar);
      display: flex;
      flex-direction: column;
      z-index: 100;
      transition: width var(--transition);
      overflow: hidden;
      border-right: 1px solid #93c5fd;
    }

    /* Logo zone */
    .sidebar-logo {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 28px 22px 22px;
      border-bottom: 1px solid rgba(37,99,235,.15);
      flex-shrink: 0;
    }

    .logo-icon {
      width: 40px; height: 40px;
      background: var(--blue-500);
      border-radius: var(--radius-sm);
      display: grid;
      place-items: center;
      flex-shrink: 0;
    }

    .logo-icon svg { color: #fff; width: 22px; height: 22px; }

    .logo-text {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 1.25rem;
      font-weight: 800;
      color: var(--blue-800);
      letter-spacing: -.01em;
      white-space: nowrap;
    }

    .logo-text span { color: var(--blue-500); }

    /* Navigation */
    .sidebar-nav {
      flex: 1;
      padding: 20px 12px;
      overflow-y: auto;
      overflow-x: hidden;
    }

    .nav-section-title {
      font-size: .7rem;
      font-weight: 700;
      letter-spacing: .1em;
      text-transform: uppercase;
      color: var(--blue-600);
      opacity: .7;
      padding: 0 10px 8px;
      white-space: nowrap;
    }

    .nav-item {
      display: flex;
      align-items: center;
      gap: 13px;
      padding: 11px 14px;
      border-radius: var(--radius-sm);
      color: var(--blue-800);
      font-size: .92rem;
      font-weight: 600;
      cursor: pointer;
      transition: background var(--transition), color var(--transition), transform var(--transition);
      margin-bottom: 2px;
      white-space: nowrap;
      position: relative;
    }

    .nav-item svg {
      width: 18px; height: 18px;
      flex-shrink: 0;
      transition: color var(--transition);
    }

    /* Hover state */
    .nav-item:hover {
      background: rgba(37,99,235,.1);
      color: var(--blue-700);
      transform: translateX(2px);
    }

    /* Active state */
    .nav-item.active {
      background: var(--blue-500);
      color: #fff;
      box-shadow: 0 4px 14px rgba(37,99,235,.35);
    }

    .nav-item.active svg { color: #fff; }

    /* Badge */
    .nav-badge {
      margin-left: auto;
      background: var(--accent-red);
      color: #fff;
      font-size: .68rem;
      font-weight: 700;
      padding: 2px 7px;
      border-radius: 20px;
    }

    /* Sidebar footer */
    .sidebar-footer {
      padding: 16px 12px 24px;
      border-top: 1px solid rgba(37,99,235,.15);
      flex-shrink: 0;
    }

    .user-card {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 10px 14px;
      border-radius: var(--radius-sm);
      cursor: pointer;
      transition: background var(--transition);
    }

    .user-card:hover { background: rgba(37,99,235,.1); }

    .user-avatar {
      width: 36px; height: 36px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--blue-400), var(--blue-600));
      display: grid;
      place-items: center;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: .85rem;
      font-weight: 700;
      color: #fff;
      flex-shrink: 0;
    }

    .user-info { overflow: hidden; white-space: nowrap; }
    .user-name { font-size: .88rem; font-weight: 700; color: var(--blue-900); }
    .user-role { font-size: .75rem; color: var(--blue-600); }

    /* Logout button */
    .logout-item {
      color: var(--accent-red) !important;
      font-weight: 700 !important;
    }
    .logout-item:hover {
      background: #fee2e2 !important;
      color: var(--accent-red) !important;
      transform: translateX(2px);
    }
    .logout-item svg { color: var(--accent-red); }

    /* =====================================================
       MAIN CONTENT
    ===================================================== */
    .main-content {
      margin-left: var(--sidebar-w);
      flex: 1;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      transition: margin-left var(--transition);
    }

    /* =====================================================
       TOPBAR
    ===================================================== */
    .topbar {
      position: sticky;
      top: 0;
      z-index: 50;
      background: rgba(248,250,252,.85);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--gray-200);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 32px;
      height: 64px;
      gap: 16px;
    }

    /* Hamburger (mobile) */
    .topbar-toggle {
      display: none;
      background: none;
      border: none;
      cursor: pointer;
      color: var(--gray-700);
      padding: 6px;
      border-radius: var(--radius-sm);
      transition: background var(--transition);
    }
    .topbar-toggle:hover { background: var(--gray-200); }
    .topbar-toggle svg { width: 22px; height: 22px; }

    /* Page title */
    .topbar-title {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 1.2rem;
      font-weight: 700;
      color: var(--gray-900);
    }

    /* Search bar */
    .topbar-search {
      flex: 1;
      max-width: 360px;
      position: relative;
    }

    .topbar-search input {
      width: 100%;
      padding: 9px 16px 9px 40px;
      border: 1.5px solid var(--gray-200);
      border-radius: 30px;
      background: var(--white);
      font-size: .88rem;
      font-family: 'Nunito', sans-serif;
      color: var(--gray-900);
      outline: none;
      transition: border-color var(--transition), box-shadow var(--transition);
    }
    .topbar-search input:focus {
      border-color: var(--blue-400);
      box-shadow: 0 0 0 3px rgba(59,130,246,.12);
    }
    .topbar-search input::placeholder { color: var(--gray-400); }

    .topbar-search-icon {
      position: absolute;
      left: 14px; top: 50%;
      transform: translateY(-50%);
      color: var(--gray-400);
      width: 16px; height: 16px;
    }

    /* Right actions */
    .topbar-actions {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .topbar-btn {
      width: 38px; height: 38px;
      border-radius: 50%;
      border: 1.5px solid var(--gray-200);
      background: var(--white);
      display: grid;
      place-items: center;
      cursor: pointer;
      color: var(--gray-700);
      position: relative;
      transition: border-color var(--transition), box-shadow var(--transition), background var(--transition);
    }
    .topbar-btn:hover { border-color: var(--blue-400); box-shadow: 0 0 0 3px rgba(59,130,246,.1); }
    .topbar-btn svg { width: 17px; height: 17px; }

    .topbar-notif-dot {
      position: absolute;
      top: 4px; right: 4px;
      width: 8px; height: 8px;
      border-radius: 50%;
      background: var(--accent-red);
      border: 2px solid var(--white);
    }

    .topbar-avatar {
      width: 38px; height: 38px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--blue-400), var(--blue-600));
      display: grid;
      place-items: center;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: .82rem;
      font-weight: 700;
      color: #fff;
      cursor: pointer;
      border: 2px solid var(--blue-300);
      transition: box-shadow var(--transition);
    }
    .topbar-avatar:hover { box-shadow: 0 0 0 3px rgba(59,130,246,.25); }

    /* =====================================================
       PAGE BODY
    ===================================================== */
    .page-body {
      padding: 32px;
      display: flex;
      flex-direction: column;
      gap: 32px;
    }

    /* Section header */
    .section-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 18px;
    }

    .section-title {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 1.05rem;
      font-weight: 700;
      color: var(--gray-900);
    }

    .section-subtitle {
      font-size: .8rem;
      color: var(--gray-400);
      margin-top: 2px;
    }

    .section-action {
      font-size: .82rem;
      font-weight: 600;
      color: var(--blue-500);
      cursor: pointer;
      padding: 6px 14px;
      border-radius: 30px;
      border: 1.5px solid var(--blue-200, #bfdbfe);
      background: var(--blue-50);
      transition: background var(--transition), box-shadow var(--transition);
      display: flex;
      align-items: center;
      gap: 5px;
    }
    .section-action:hover { background: var(--blue-100); box-shadow: 0 2px 8px rgba(37,99,235,.1); }
    .section-action svg { width: 14px; height: 14px; }

    /* =====================================================
       STAT CARDS
    ===================================================== */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 18px;
    }

    .stat-card {
      background: var(--white);
      border-radius: var(--radius-md);
      padding: 22px 22px 18px;
      box-shadow: var(--shadow-card);
      display: flex;
      flex-direction: column;
      gap: 14px;
      position: relative;
      overflow: hidden;
      border: 1px solid rgba(255,255,255,.8);
      cursor: default;
      transition: transform var(--transition), box-shadow var(--transition);
    }

    .stat-card:hover {
      transform: translateY(-3px);
      box-shadow: var(--shadow-hover);
    }

    /* Decorative strip top */
    .stat-card::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 3px;
      border-radius: var(--radius-md) var(--radius-md) 0 0;
    }

    .stat-card:nth-child(1)::before { background: var(--blue-500); }
    .stat-card:nth-child(2)::before { background: var(--accent-green); }
    .stat-card:nth-child(3)::before { background: var(--accent-amber); }
    .stat-card:nth-child(4)::before { background: var(--accent-violet); }
    .stat-card:nth-child(5)::before { background: var(--accent-red); }

    .stat-card-top {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
    }

    .stat-label {
      font-size: .78rem;
      font-weight: 600;
      color: var(--gray-500);
      text-transform: uppercase;
      letter-spacing: .04em;
    }

    .stat-icon-wrap {
      width: 40px; height: 40px;
      border-radius: var(--radius-sm);
      display: grid;
      place-items: center;
      flex-shrink: 0;
    }

    .stat-icon-wrap svg { width: 20px; height: 20px; }

    .stat-card:nth-child(1) .stat-icon-wrap { background: var(--blue-50); color: var(--blue-500); }
    .stat-card:nth-child(2) .stat-icon-wrap { background: #d1fae5; color: var(--accent-green); }
    .stat-card:nth-child(3) .stat-icon-wrap { background: #fef3c7; color: var(--accent-amber); }
    .stat-card:nth-child(4) .stat-icon-wrap { background: #ede9fe; color: var(--accent-violet); }
    .stat-card:nth-child(5) .stat-icon-wrap { background: #fee2e2; color: var(--accent-red); }

    .stat-value {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 1.9rem;
      font-weight: 800;
      color: var(--gray-900);
      line-height: 1;
      letter-spacing: -.02em;
    }

    .stat-card-bottom {
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .stat-trend {
      display: flex;
      align-items: center;
      gap: 3px;
      font-size: .75rem;
      font-weight: 600;
      padding: 3px 8px;
      border-radius: 20px;
    }
    .stat-trend.up   { background: #d1fae5; color: #059669; }
    .stat-trend.down { background: #fee2e2; color: var(--accent-red); }
    .stat-trend svg  { width: 12px; height: 12px; }

    .stat-period { font-size: .74rem; color: var(--gray-400); }

    /* =====================================================
       CHARTS SECTION
    ===================================================== */
    .charts-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    /* Chart placeholder card */
    .chart-card {
      background: var(--white);
      border-radius: var(--radius-md);
      box-shadow: var(--shadow-card);
      border: 1px solid var(--gray-200);
      overflow: hidden;
      display: flex;
      flex-direction: column;
    }

    .chart-card-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 18px 22px 14px;
      border-bottom: 1px solid var(--gray-100);
    }

    .chart-card-title {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: .95rem;
      font-weight: 700;
      color: var(--gray-900);
    }

    .chart-card-subtitle {
      font-size: .75rem;
      color: var(--gray-400);
      margin-top: 2px;
    }

    .chart-pill {
      display: flex;
      gap: 4px;
    }

    .chart-pill button {
      font-size: .72rem;
      font-weight: 600;
      padding: 4px 10px;
      border-radius: 20px;
      border: 1px solid var(--gray-200);
      background: transparent;
      color: var(--gray-500);
      cursor: pointer;
      font-family: 'Nunito', sans-serif;
      transition: all var(--transition);
    }
    .chart-pill button.active,
    .chart-pill button:hover {
      background: var(--blue-500);
      border-color: var(--blue-500);
      color: #fff;
    }

    /* The actual placeholder area */
    .chart-placeholder {
      flex: 1;
      min-height: 220px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 12px;
      padding: 24px;
      background: repeating-linear-gradient(
        0deg,
        transparent,
        transparent 29px,
        var(--gray-100) 29px,
        var(--gray-100) 30px
      ),
      repeating-linear-gradient(
        90deg,
        transparent,
        transparent 39px,
        var(--gray-100) 39px,
        var(--gray-100) 40px
      );
    }

    .chart-ph-icon {
      width: 48px; height: 48px;
      border-radius: 50%;
      background: var(--blue-50);
      display: grid;
      place-items: center;
      color: var(--blue-300);
    }
    .chart-ph-icon svg { width: 24px; height: 24px; }

    .chart-ph-text {
      text-align: center;
    }
    .chart-ph-text p {
      font-size: .82rem;
      color: var(--gray-400);
    }
    .chart-ph-text strong {
      display: block;
      font-size: .88rem;
      font-weight: 600;
      color: var(--gray-500);
      margin-bottom: 4px;
    }

    .chart-ph-badge {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      background: var(--blue-50);
      color: var(--blue-500);
      font-size: .74rem;
      font-weight: 600;
      padding: 5px 12px;
      border-radius: 20px;
      border: 1px dashed var(--blue-300);
    }
    .chart-ph-badge svg { width: 12px; height: 12px; }

    /* =====================================================
       UNPAID ORDERS SECTION
    ===================================================== */

    /* Filter tabs */
    .filter-tabs {
      display: flex;
      gap: 6px;
      align-items: center;
    }

    .filter-tab {
      font-size: .8rem;
      font-weight: 600;
      padding: 6px 14px;
      border-radius: 20px;
      border: 1.5px solid var(--gray-200);
      background: var(--white);
      color: var(--gray-500);
      cursor: pointer;
      font-family: 'Nunito', sans-serif;
      transition: all var(--transition);
      display: flex;
      align-items: center;
      gap: 5px;
    }
    .filter-tab:hover { border-color: var(--blue-400); color: var(--blue-500); }
    .filter-tab.active { background: var(--blue-500); border-color: var(--blue-500); color: #fff; }

    /* Orders list */
    .orders-list {
      display: flex;
      flex-direction: column;
      gap: 14px;
    }

    /* Single order card */
    .order-card {
      background: var(--white);
      border-radius: var(--radius-md);
      box-shadow: var(--shadow-card);
      border: 1px solid var(--gray-200);
      padding: 20px 24px;
      display: grid;
      grid-template-columns: auto 1fr auto;
      gap: 20px;
      align-items: center;
      transition: transform var(--transition), box-shadow var(--transition), border-color var(--transition);
    }

    .order-card:hover {
      transform: translateY(-2px);
      box-shadow: var(--shadow-hover);
      border-color: var(--blue-200, #bfdbfe);
    }

    /* Left: avatar initials */
    .order-avatar {
      width: 50px; height: 50px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--blue-400) 0%, var(--blue-700) 100%);
      display: grid;
      place-items: center;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 1rem;
      font-weight: 700;
      color: #fff;
      flex-shrink: 0;
      box-shadow: 0 4px 12px rgba(37,99,235,.25);
    }

    /* Middle: info grid */
    .order-info-grid {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
      gap: 12px 28px;
    }

    .order-field {}

    .order-field-label {
      font-size: .7rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: .06em;
      color: var(--gray-400);
      margin-bottom: 3px;
    }

    .order-field-value {
      font-size: .88rem;
      font-weight: 500;
      color: var(--gray-900);
      display: flex;
      align-items: center;
      gap: 5px;
    }

    .order-field-value svg {
      width: 13px; height: 13px;
      color: var(--blue-400);
      flex-shrink: 0;
    }

    .order-car-pill {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      background: var(--blue-50);
      color: var(--blue-700);
      font-size: .82rem;
      font-weight: 600;
      padding: 4px 10px;
      border-radius: 6px;
    }
    .order-car-pill svg { width: 13px; height: 13px; }

    /* Right: status + actions */
    .order-right {
      display: flex;
      flex-direction: column;
      align-items: flex-end;
      gap: 12px;
    }

    /* Status badge */
    .status-badge {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      font-size: .75rem;
      font-weight: 700;
      padding: 5px 12px;
      border-radius: 20px;
      letter-spacing: .02em;
    }

    .status-badge::before {
      content: '';
      width: 6px; height: 6px;
      border-radius: 50%;
    }

    .status-badge.pending {
      background: #fef3c7;
      color: #92400e;
    }
    .status-badge.pending::before { background: var(--accent-amber); }

    .status-badge.unpaid {
      background: #fee2e2;
      color: #991b1b;
    }
    .status-badge.unpaid::before { background: var(--accent-red); }

    /* Action buttons */
    .order-actions {
      display: flex;
      gap: 6px;
    }

    .order-btn {
      font-size: .76rem;
      font-weight: 600;
      padding: 6px 13px;
      border-radius: 8px;
      border: none;
      cursor: pointer;
      font-family: 'Nunito', sans-serif;
      transition: all var(--transition);
    }

    .order-btn.primary {
      background: var(--blue-500);
      color: #fff;
    }
    .order-btn.primary:hover { background: var(--blue-600); box-shadow: 0 3px 10px rgba(37,99,235,.3); }

    .order-btn.ghost {
      background: var(--gray-100);
      color: var(--gray-700);
      border: 1px solid var(--gray-200);
    }
    .order-btn.ghost:hover { background: var(--gray-200); }

    /* Order ID */
    .order-id {
      font-size: .73rem;
      color: var(--gray-400);
      font-weight: 500;
    }

    /* =====================================================
       RESPONSIVE — TABLET
    ===================================================== */
    @media (max-width: 1200px) {
      .stats-grid { grid-template-columns: repeat(3, 1fr); }
      .charts-grid { grid-template-columns: 1fr; }
      .order-info-grid { grid-template-columns: 1fr 1fr; }
    }

    @media (max-width: 960px) {
      :root { --sidebar-w: var(--sidebar-w-col); }

      .sidebar-logo .logo-text,
      .nav-section-title,
      .nav-item span,
      .nav-badge,
      .user-info { display: none; }

      .sidebar-logo { justify-content: center; padding: 28px 0 22px; }
      .logo-icon { margin: 0 auto; }
      .nav-item { justify-content: center; padding: 12px; }
      .user-card { justify-content: center; padding: 10px; }

      .topbar-toggle { display: grid; }
      .topbar-search { display: none; }
    }

    @media (max-width: 768px) {
      .page-body { padding: 20px 16px; }
      .stats-grid { grid-template-columns: 1fr 1fr; }
      .topbar { padding: 0 16px; }

      .order-card {
        grid-template-columns: 1fr;
        gap: 14px;
      }
      .order-right { align-items: flex-start; flex-direction: row; flex-wrap: wrap; }
      .order-info-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 480px) {
      .stats-grid { grid-template-columns: 1fr; }
    }

    /* =====================================================
       SIDEBAR OVERLAY (mobile)
    ===================================================== */
    .sidebar-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(12,31,74,.4);
      z-index: 99;
      backdrop-filter: blur(2px);
    }

    /* =====================================================
       SMOOTH ANIMATIONS
    ===================================================== */
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(16px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .stat-card  { animation: fadeInUp .4s ease both; }
    .chart-card { animation: fadeInUp .4s ease both; }
    .order-card { animation: fadeInUp .4s ease both; }

    .stat-card:nth-child(1)  { animation-delay: .05s; }
    .stat-card:nth-child(2)  { animation-delay: .10s; }
    .stat-card:nth-child(3)  { animation-delay: .15s; }
    .stat-card:nth-child(4)  { animation-delay: .20s; }
    .stat-card:nth-child(5)  { animation-delay: .25s; }

    .order-card:nth-child(1) { animation-delay: .05s; }
    .order-card:nth-child(2) { animation-delay: .12s; }
    .order-card:nth-child(3) { animation-delay: .19s; }
    .order-card:nth-child(4) { animation-delay: .26s; }
  </style>
</head>
<body>

<!-- =====================================================
     SIDEBAR OVERLAY (mobile dark bg)
===================================================== -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- =====================================================
     SIDEBAR
===================================================== -->
<aside class="sidebar" id="sidebar">

  <!-- Logo -->
  <div class="sidebar-logo">
    <div class="logo-icon">
      <!-- Car icon -->
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
           stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M5 17H3a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h14l4 4v4a2 2 0 0 1-2 2h-2"/>
        <circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/>
        <path d="M5 9h10l2 2"/>
      </svg>
    </div>
    <span class="logo-text">Auto<span>Elite</span></span>
  </div>

  <!-- Navigation principale -->
  <nav class="sidebar-nav">
    <p class="nav-section-title">Menu principal</p>

    <!-- Dashboard (actif) -->
    <a href="{{ route('dashboard') }}" class="nav-item active">
      <i data-lucide="layout-dashboard"></i>
      <span>Dashboard</span>
    </a>

    <!-- Cars -->
    <a href="{{ route('home') }}" class="nav-item">
      <i data-lucide="car"></i>
      <span>Voitures</span>
    </a>

    <!-- Orders -->
    <a href="{{ route('cars.create') }}" class="nav-item">
      <i data-lucide="shopping-bag"></i>
      <span>Add Cars</span>
      <span class="nav-badge">12</span>
    </a>

    <!-- Customers -->
    <a href="#" class="nav-item">
      <i data-lucide="users"></i>
      <span>Clients</span>
    </a>

    <!-- Payments -->
    <a href="#" class="nav-item">
      <i data-lucide="credit-card"></i>
      <span>Paiements</span>
    </a>

    <p class="nav-section-title" style="margin-top:20px">Configuration</p>

    <!-- Settings -->
    <a href="#" class="nav-item">
      <i data-lucide="settings"></i>
      <span>Paramètres</span>
    </a>

    <!-- Help -->
    <a href="#" class="nav-item">
      <i data-lucide="help-circle"></i>
      <span>Aide</span>
    </a>
  </nav>

  <!-- Bouton Logout -->
  <div class="sidebar-footer">
    <a href="{{ route('logout') }}" class="nav-item logout-item"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
      <i data-lucide="log-out"></i>
      <span>Déconnexion</span>
    </a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
      @csrf
    </form>
  </div>
</aside>

<!-- =====================================================
     MAIN CONTENT
===================================================== -->
<main class="main-content">

  <!-- TOPBAR -->
  <header class="topbar">
    <!-- Bouton hamburger (mobile/tablet) -->
    <button class="topbar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
      <i data-lucide="menu"></i>
    </button>

    <h1 class="topbar-title">Tableau de bord</h1>

    <!-- Barre de recherche -->
    <div class="topbar-search">
      <i data-lucide="search" class="topbar-search-icon"></i>
      <input type="text" placeholder="Rechercher une voiture, commande…" />
    </div>

    <!-- Actions droite -->
    <div class="topbar-actions">
      <!-- Notifications -->
      <div class="topbar-btn" title="Notifications">
        <i data-lucide="bell"></i>
        <span class="topbar-notif-dot"></span>
      </div>
      <!-- Messages -->
      <div class="topbar-btn" title="Messages">
        <i data-lucide="message-square"></i>
      </div>
      <!-- Avatar -->
      <div class="topbar-avatar" title="Mon compte">AE</div>
    </div>
  </header>

  <!-- PAGE BODY -->
  <div class="page-body">

    <!-- ==================================================
         1. CARTES STATISTIQUES
    ================================================== -->
    <section>
      <div class="section-header">
        <div>
          <h2 class="section-title">Vue d'ensemble</h2>
          <p class="section-subtitle">Statistiques globales — Mis à jour aujourd'hui</p>
        </div>
        <button class="section-action">
          <i data-lucide="download"></i>
          Exporter
        </button>
      </div>

      <div class="stats-grid">

        <!-- ================================================
             Carte 1 : Nombre de voitures
             BACKEND Laravel → passer $totalCars depuis le contrôleur
             Exemple : $totalCars = Car::count();
        ================================================ -->
        <div class="stat-card">
          <div class="stat-card-top">
            <span class="stat-label">Voitures</span>
            <div class="stat-icon-wrap">
              <i data-lucide="garage">V</i>
            </div>
          </div>
          <span class="stat-value">{{ $totalCars }}</span>
        </div>

        <!-- ================================================
             Carte 2 : Nombre de commandes
             BACKEND Laravel → passer $totalOrders depuis le contrôleur
             Exemple : $totalOrders = Order::count();
        ================================================ -->
        <div class="stat-card">
          <div class="stat-card-top">
            <span class="stat-label">Commandes</span>
            <div class="stat-icon-wrap">
              <i data-lucide="clipboard-list">O</i>
            </div>
          </div>
          <span class="stat-value">{{ $totalOrders }}</span>
        </div>

        <!-- ================================================
             Carte 3 : Total des ventes (chiffre d'affaires)
             BACKEND Laravel → passer $totalRevenue depuis le contrôleur
             Exemple : $totalRevenue = Order::where('status', 'paid')->sum('total_price');
        ================================================ -->
        <div class="stat-card">
          <div class="stat-card-top">
            <span class="stat-label">Total ventes</span>
            <div class="stat-icon-wrap">
              <i data-lucide="circle-dollar-sign">€</i>
            </div>
          </div>
          <span class="stat-value">{{ number_format($totalRevenue, 1) }} €</span>
        </div>

        <!-- ================================================
             Carte 4 : Nombre de clients
             BACKEND Laravel → passer $totalCustomers depuis le contrôleur
             Exemple : $totalCustomers = User::where('role', 'customer')->count();
        ================================================ -->
        <div class="stat-card">
          <div class="stat-card-top">
            <span class="stat-label">Clients</span>
            <div class="stat-icon-wrap">
              <i data-lucide="user-round-check">C</i>
            </div>
          </div>
          <span class="stat-value">{{ $totalClients }}</span>
        </div>

        <!-- ================================================
             Carte 5 : Nombre de commandes payées
             BACKEND Laravel → passer $totalPaidOrders depuis le contrôleur
             Exemple : $totalPaidOrders = Order::where('status', 'paid')->count();
        ================================================ -->
        <div class="stat-card">
          <div class="stat-card-top">
            <span class="stat-label">Payées</span>
            <div class="stat-icon-wrap">
              <i data-lucide="badge-check">P</i>
            </div>
          </div>
          <span class="stat-value">{{ $completedOrders }}</span>
        </div>

      </div><!-- .stats-grid -->
    </section>

    <!-- ==================================================
         2. GRAPHIQUES (emplacements réservés Chart.js)
    ================================================== -->
    <section>
      <div class="section-header">
        <div>
          <h2 class="section-title">Analytiques</h2>
          <p class="section-subtitle">Intégrez vos graphiques Chart.js dans chaque emplacement</p>
        </div>
      </div>

      <!-- Ligne 1 -->
      <div class="charts-grid" style="margin-bottom:20px">

        <!-- Graphique 1 : Évolution des ventes -->
        <div class="chart-card">
          <div class="chart-card-header">
              <div>
                  <p class="chart-card-title">Évolution des ventes</p>
                  <p class="chart-card-subtitle">Revenu mensuel (DZD)</p>
              </div>
          </div>

            {{-- Canvas Chart.js --}}
          <canvas id="salesChart" height="100"></canvas>
        </div>

        <!-- Graphique 2 : Commandes par statut -->
        <div class="chart-card">
            <div class="chart-card-header">
                <div>
                    <p class="chart-card-title">Commandes par statut</p>
                    <p class="chart-card-subtitle">Distribution en temps réel</p>
                </div>
            </div>

            {{-- Canvas Chart.js --}}
            <div style="max-height: 280px; position: relative;">
                <canvas id="statusChart"></canvas>
            </div>
        </div>


      </div><!-- fin ligne 1 -->

      <!-- Ligne 2 -->
      <div class="charts-grid">

        <!-- Graphique 3 : Top véhicules vendus -->
        <div class="chart-card">
            <div class="chart-card-header">
                <div>
                    <p class="chart-card-title">Top véhicules vendus</p>
                    <p class="chart-card-subtitle">Classement par modèle</p>
                </div>
            </div>

            <div style="position: relative; height: 300px;">
                <canvas id="topCarsChart"></canvas>
            </div>
        </div>

        <!-- Graphique 4 : Orders par mois -->
        <div class="chart-card">
            <div class="chart-card-header">
                <div>
                    <p class="chart-card-title">Commandes mensuelles</p>
                    <p class="chart-card-subtitle">Nombre de commandes par mois</p>
                </div>
            </div>

            <canvas id="customersChart" width="400" height="200"></canvas>
        </div>

      </div><!-- fin ligne 2 -->
    </section>

    <!-- ==================================================
         3. COMMANDES NON PAYÉES / EN ATTENTE
    ================================================== -->
    <section>
      <div class="section-header">
        <div>
          <h2 class="section-title">Commandes en attente</h2>
          <p class="section-subtitle">Commandes non payées ou en cours de préparation</p>
        </div>
        <!-- Filtres rapides -->
        <div class="filter-tabs">
          <button class="filter-tab active">Toutes</button>
          <button class="filter-tab">
            <i data-lucide="clock" style="width:13px;height:13px"></i> En attente
          </button>
          <button class="filter-tab">
            <i data-lucide="x-circle" style="width:13px;height:13px"></i> Non payées
          </button>
        </div>
      </div>

      <!-- Liste des commandes (cards horizontales) -->
      <div class="orders-list">

          @forelse($pendingOrdersList as $order)

          {{-- Initiales du client --}}
          @php
              $email    = $order->client->Email    ?? 'IN';
              $initials = strtoupper(substr($email, 0, 2));
          @endphp

          <div class="order-card">

              <!-- Avatar initiales client -->
              <div class="order-avatar">{{ $initials }}</div>

              <!-- Informations de la commande -->
              <div class="order-info-grid">

                  <div class="order-field">
                      <p class="order-field-label">Client</p>
                      <p class="order-field-value">
                          <i data-lucide="user"></i>
                          {{ $order->client->Email ?? 'N/A' }}
                      </p>
                  </div>

                  <div class="order-field">
                      <p class="order-field-label">Adresse de livraison</p>
                      <p class="order-field-value">
                          <i data-lucide="map-pin"></i>
                          {{ $order->client->Addresse ?? 'N/A' }}
                      </p>
                  </div>

                  <div class="order-field">
                      <p class="order-field-label">Téléphone</p>
                      <p class="order-field-value">
                          <i data-lucide="phone"></i>
                          {{ $order->client->Telephone ?? 'N/A' }}
                      </p>
                  </div>

                  <div class="order-field">
                      <p class="order-field-label">Voiture commandée</p>
                      <p class="order-field-value">
                          <span class="order-car-pill">
                              <i data-lucide="car"></i>
                              {{ $order->car->brand ?? 'N/A' }} 
                              {{ $order->car->model ?? '' }}
                          </span>
                      </p>
                  </div>

                  <div class="order-field">
                      <p class="order-field-label">Date de commande</p>
                      <p class="order-field-value">
                          <i data-lucide="calendar"></i>
                          {{ \Carbon\Carbon::parse($order->created_at)->translatedFormat('d F Y') }}
                      </p>
                  </div>

              </div><!-- .order-info-grid -->

              <!-- Droite : statut + actions -->
              <div class="order-right">
                  <div>
                      <p class="order-id">#ORD-{{ str_pad($order->id_Order, 4, '0', STR_PAD_LEFT) }}</p>
                      <span class="status-badge unpaid">En attente</span>
                  </div>
                  <div class="order-actions">
                      <button class="order-btn ghost">Détails</button>
                      
                      @php
                          $orderId = str_pad($order->id_Order, 4, '0', STR_PAD_LEFT);
                      @endphp

                      <form action="{{ route('orders.confirm', $order->id_Order) }}" 
                            method="POST" 
                            style="display:inline;"
                            onsubmit="return confirm('Confirmer la commande #ORD-{{ $orderId }} ?')">
                          @csrf
                          @method('PATCH')
                          <button type="submit" class="order-btn primary">Traiter</button>
                      </form>
                  </div>
              </div>

          </div><!-- .order-card -->

          @empty

          {{-- Aucune commande pending --}}
          <div style="text-align:center; padding: 2rem; color: #6b7280;">
              <i data-lucide="check-circle" style="width:48px; height:48px; color: #22c55e;"></i>
              <p style="margin-top: 0.5rem;">Aucune commande en attente 🎉</p>
          </div>

          @endforelse

      </div><!-- .orders-list -->
    </section>

  </div><!-- .page-body -->
</main>

<!-- =====================================================
     JAVASCRIPT
===================================================== -->
<script>
  /* --------------------------------------------------
     Initialisation des icônes Lucide
  -------------------------------------------------- */
  lucide.createIcons();

  /* --------------------------------------------------
     Sidebar toggle (mobile / tablet)
  -------------------------------------------------- */
  const sidebar        = document.getElementById('sidebar');
  const sidebarToggle  = document.getElementById('sidebarToggle');
  const sidebarOverlay = document.getElementById('sidebarOverlay');

  function openSidebar() {
    sidebar.style.width = '260px';
    sidebarOverlay.style.display = 'block';
    // Ré-afficher les textes cachés
    document.querySelectorAll('.logo-text, .nav-section-title, .nav-item span, .nav-badge, .user-info')
      .forEach(el => el.style.display = '');
  }

  function closeSidebar() {
    sidebar.style.width = '';          // retour CSS natif
    sidebarOverlay.style.display = 'none';
  }

  sidebarToggle.addEventListener('click', () => {
    if (sidebar.style.width === '260px') closeSidebar();
    else openSidebar();
  });

  sidebarOverlay.addEventListener('click', closeSidebar);

  /* --------------------------------------------------
     Navigation active (clic sur un lien)
  -------------------------------------------------- */
  document.querySelectorAll('.nav-item').forEach(item => {
    item.addEventListener('click', e => {
      e.preventDefault();
      document.querySelectorAll('.nav-item').forEach(i => i.classList.remove('active'));
      item.classList.add('active');
    });
  });

  /* --------------------------------------------------
     Filtres tabs (commandes en attente)
  -------------------------------------------------- */
  document.querySelectorAll('.filter-tab').forEach(tab => {
    tab.addEventListener('click', () => {
      document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
      tab.classList.add('active');
      // TODO: filtrer les .order-card selon le statut sélectionné
    });
  });

  /* --------------------------------------------------
     Sélecteur de période graphiques (chart pills)
  -------------------------------------------------- */
  document.querySelectorAll('.chart-pill').forEach(group => {
    group.querySelectorAll('button').forEach(btn => {
      btn.addEventListener('click', () => {
        group.querySelectorAll('button').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        // TODO: recharger le graphique Chart.js avec la nouvelle période
      });
    });
  });
</script>
{{-- Script Chart.js --}}
<script>
    const salesLabels = {!! $salesLabelsJson !!};
    const salesData   = {!! $salesDataJson !!};

    const ctx = document.getElementById('salesChart').getContext('2d');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: salesLabels,
            datasets: [{
                label: 'Ventes (DZD)',
                data: salesData,
                borderColor:     'rgba(99, 102, 241, 1)',
                backgroundColor: 'rgba(99, 102, 241, 0.1)',
                borderWidth: 2,
                pointRadius: 4,
                pointBackgroundColor: 'rgba(99, 102, 241, 1)',
                fill: true,
                tension: 0.4,  // courbe lissée
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => ' ' + ctx.parsed.y.toFixed(2) + ' DZD'
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: value => value + ' DZD'
                    }
                }
            }
        }
    });
</script>

{{-- Script Pie Chart --}}
<script>
    const statusLabels = {!! $statusLabelsJson !!};
    const statusData   = {!! $statusDataJson !!};

    const statusColors = statusLabels.map(label => {
        const colors = {
            'paid' : 'rgba(34,  197, 94,  0.85)',  // vert
            'Pending'   : 'rgba(244, 171, 24, 0.91)',  // jaune
            'failed' : 'rgba(239, 68,  68,  0.85)',  // rouge
            'Confirmed': 'rgb(14, 18, 247)',  // violet
        };
        // Couleur par défaut si statut inconnu
        return colors[label] ?? 'rgba(156, 163, 175, 0.85)';
    });

    const ctxStatus = document.getElementById('statusChart').getContext('2d');

    new Chart(ctxStatus, {
        type: 'doughnut',
        data: {
            labels: statusLabels,
            datasets: [{
                data: statusData,
                backgroundColor: statusColors,
                borderColor: '#ffffff',
                borderWidth: 3,
                hoverOffset: 8,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,  // ← garder les proportions
            cutout: '65%',   // épaisseur du donut (0% = pie, 65% = donut)
            layout: {
                padding: 10
            },
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 10,
                        usePointStyle: true,
                        font: { size: 12 }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(ctx) {
                            const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                            const pct   = ((ctx.parsed / total) * 100).toFixed(1);
                            return ` ${ctx.label} : ${ctx.parsed} (${pct}%)`;
                        }
                    }
                }
            }
        }
    });
</script>

{{-- Script Bar Chart --}}
<script>
    const topCarsLabels = {!! $topCarsLabelsJson !!};
    const topCarsData   = {!! $topCarsDataJson !!};

    const barColors = [
        'rgba(99,  102, 241, 0.85)',  // violet  — 1er
        'rgba(34,  197, 94,  0.85)',  // vert    — 2ème
        'rgba(234, 179, 8,   0.85)',  // jaune   — 3ème
        'rgba(239, 68,  68,  0.85)',  // rouge   — 4ème
    ];

    const ctxTopCars = document.getElementById('topCarsChart').getContext('2d');

    new Chart(ctxTopCars, {
        type: 'bar',
        data: {
            labels: topCarsLabels,
            datasets: [{
                label: 'Nombre de commandes',
                data: topCarsData,
                backgroundColor: barColors,
                borderColor: barColors.map(c => c.replace('0.85', '1')),
                borderWidth: 2,
                borderRadius: 8,        // coins arrondis
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => ` ${ctx.parsed.y} commande(s)`
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        callback: value => value + ' cmd'
                    },
                    grid: {
                        color: 'rgba(0,0,0,0.05)'
                    }
                },
                x: {
                    grid: { display: true },
                    ticks: {
                        color: '#374151',
                        font: { size: 12, weight: 'bold' },
                        // ── Fix principal : forcer l'affichage complet ──
                        maxRotation: 0,      // pas de rotation
                        minRotation: 0,
                        autoSkip: false,     // ne jamais sauter un label
                    }
                }
            }
        }
    });
</script>

<script>
    const ordersMonthLabels = {!! $ordersMonthLabelsJson !!};
    const ordersMonthData   = {!! $ordersMonthDataJson !!};

    // Dégradé de couleur par valeur
    const ordersColors = ordersMonthData.map(value => {
        if (value === 0)        return 'rgba(209, 213, 219, 0.7)'; // gris  — 0 commande
        if (value <= 1)         return 'rgba(99,  102, 241, 0.8)'; // violet — faible
        if (value <= 2)         return 'rgba(34,  197, 94,  0.8)'; // vert   — moyen
        return                         'rgba(239, 68,  68,  0.8)'; // rouge  — élevé
    });

    const ctxOrders = document.getElementById('customersChart').getContext('2d');

    new Chart(ctxOrders, {
        type: 'bar',                    // bar vertical = column chart
        data: {
            labels: ordersMonthLabels,
            datasets: [{
                label: 'Commandes',
                data: ordersMonthData,
                backgroundColor: ordersColors,
                borderColor: ordersColors.map(c => c.replace('0.8', '1').replace('0.7', '1')),
                borderWidth: 2,
                borderRadius: 6,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        title: ctx  => 'Mois : ' + ctx[0].label,
                        label: ctx  => ` ${ctx.parsed.y} commande(s)`
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        callback: value => value + ' cmd'
                    },
                    grid: { color: 'rgba(0,0,0,0.05)' }
                },
                x: {
                    grid: { display: false },
                    ticks: {
                        autoSkip: false,
                        maxRotation: 0,
                        minRotation: 0,
                        color: '#374151',
                        font: { size: 11 }
                    }
                }
            }
        }
    });
</script>
</body>
</html>
