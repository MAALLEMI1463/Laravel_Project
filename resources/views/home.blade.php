<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>AutoElite — Voitures disponibles</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet" />
  <script src="https://cdnjs.cloudflare.com/ajax/libs/lucide/0.263.1/lucide.min.js"></script>

  <style>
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
      --sidebar-w:     260px;
      --sidebar-w-col: 72px;
      --radius-sm: 8px;
      --radius-md: 14px;
      --radius-lg: 20px;
      --shadow-card:    0 2px 12px rgba(37,99,235,.08), 0 1px 3px rgba(0,0,0,.06);
      --shadow-hover:   0 8px 28px rgba(37,99,235,.15), 0 2px 6px rgba(0,0,0,.08);
      --shadow-sidebar: 4px 0 24px rgba(12,31,74,.12);
      --transition: .22s cubic-bezier(.4,0,.2,1);
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { font-size: 15px; }
    body { font-family: 'Nunito', sans-serif; background: var(--gray-50); color: var(--gray-900); min-height: 100vh; display: flex; overflow-x: hidden; }
    a { text-decoration: none; color: inherit; }

    /* ===================================================== SIDEBAR ===================================================== */
    .sidebar {
      position: fixed; top: 0; left: 0;
      width: var(--sidebar-w); height: 100vh;
      background: linear-gradient(180deg, #e0f2fe 0%, #bae6fd 100%);
      box-shadow: var(--shadow-sidebar); border-right: 1px solid #93c5fd;
      display: flex; flex-direction: column;
      z-index: 100; transition: width var(--transition); overflow: hidden;
    }

    .sidebar-logo { display: flex; align-items: center; gap: 12px; padding: 28px 22px 22px; border-bottom: 1px solid rgba(37,99,235,.15); flex-shrink: 0; }
    .logo-icon { width: 40px; height: 40px; background: var(--blue-500); border-radius: var(--radius-sm); display: grid; place-items: center; flex-shrink: 0; }
    .logo-icon svg { color: #fff; width: 22px; height: 22px; }
    .logo-text { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.25rem; font-weight: 800; color: var(--blue-800); letter-spacing: -.01em; white-space: nowrap; }
    .logo-text span { color: var(--blue-500); }

    .sidebar-nav { flex: 1; padding: 20px 12px; overflow-y: auto; overflow-x: hidden; }
    .nav-section-title { font-size: .7rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: var(--blue-600); opacity: .7; padding: 0 10px 8px; white-space: nowrap; }

    .nav-item { display: flex; align-items: center; gap: 13px; padding: 11px 14px; border-radius: var(--radius-sm); color: var(--blue-800); font-size: .92rem; font-weight: 600; cursor: pointer; margin-bottom: 2px; white-space: nowrap; transition: background var(--transition), color var(--transition), transform var(--transition); }
    .nav-item svg { width: 18px; height: 18px; flex-shrink: 0; }
    .nav-item:hover { background: rgba(37,99,235,.1); color: var(--blue-700); transform: translateX(2px); }
    .nav-item.active { background: var(--blue-500); color: #fff; box-shadow: 0 4px 14px rgba(37,99,235,.35); }
    .nav-item.active svg { color: #fff; }
    .nav-badge { margin-left: auto; background: var(--accent-red); color: #fff; font-size: .68rem; font-weight: 700; padding: 2px 7px; border-radius: 20px; }

    .sidebar-footer { padding: 16px 12px 24px; border-top: 1px solid rgba(37,99,235,.15); flex-shrink: 0; }
    .logout-item { color: var(--accent-red) !important; font-weight: 700 !important; }
    .logout-item:hover { background: #fee2e2 !important; color: var(--accent-red) !important; transform: translateX(2px); }
    .logout-item svg { color: var(--accent-red); }

    .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(12,31,74,.4); z-index: 99; backdrop-filter: blur(2px); }

    /* ===================================================== MAIN ===================================================== */
    .main-content { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; min-height: 100vh; transition: margin-left var(--transition); }

    /* TOPBAR */
    .topbar { position: sticky; top: 0; z-index: 50; background: rgba(248,250,252,.85); backdrop-filter: blur(12px); border-bottom: 1px solid var(--gray-200); display: flex; align-items: center; justify-content: space-between; padding: 0 32px; height: 64px; gap: 16px; }
    .topbar-toggle { display: none; background: none; border: none; cursor: pointer; color: var(--gray-700); padding: 6px; border-radius: var(--radius-sm); transition: background var(--transition); }
    .topbar-toggle:hover { background: var(--gray-200); }
    .topbar-toggle svg { width: 22px; height: 22px; }
    .topbar-title { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.2rem; font-weight: 700; color: var(--gray-900); }
    .topbar-breadcrumb { display: flex; align-items: center; gap: 6px; font-size: .82rem; color: var(--gray-400); }
    .topbar-breadcrumb span { color: var(--blue-500); font-weight: 600; }
    .topbar-breadcrumb svg { width: 14px; height: 14px; }
    .topbar-actions { display: flex; align-items: center; gap: 8px; }
    .topbar-btn { width: 38px; height: 38px; border-radius: 50%; border: 1.5px solid var(--gray-200); background: var(--white); display: grid; place-items: center; cursor: pointer; color: var(--gray-700); position: relative; transition: border-color var(--transition), box-shadow var(--transition); }
    .topbar-btn:hover { border-color: var(--blue-400); box-shadow: 0 0 0 3px rgba(59,130,246,.1); }
    .topbar-btn svg { width: 17px; height: 17px; }
    .topbar-notif-dot { position: absolute; top: 4px; right: 4px; width: 8px; height: 8px; border-radius: 50%; background: var(--accent-red); border: 2px solid var(--white); }
    .topbar-avatar { width: 38px; height: 38px; border-radius: 50%; background: linear-gradient(135deg, var(--blue-400), var(--blue-600)); display: grid; place-items: center; font-family: 'Plus Jakarta Sans', sans-serif; font-size: .82rem; font-weight: 700; color: #fff; cursor: pointer; border: 2px solid var(--blue-300); transition: box-shadow var(--transition); }
    .topbar-avatar:hover { box-shadow: 0 0 0 3px rgba(59,130,246,.25); }

    .page-body { padding: 32px; flex: 1; }

    /* ===================================================== CARS SECTION ===================================================== */
    .cars-section { }

    /* Section header */
    .section-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 12px; }

    .section-title { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.45rem; font-weight: 800; color: var(--gray-900); letter-spacing: -.02em; }
    .section-subtitle { font-size: .88rem; color: var(--gray-400); margin-top: 4px; }

    /* Add car button */
    .btn-add-new {
      display: inline-flex; align-items: center; gap: 8px;
      padding: 10px 20px;
      background: var(--blue-500); color: #fff;
      font-family: 'Plus Jakarta Sans', sans-serif; font-size: .88rem; font-weight: 700;
      border: none; border-radius: var(--radius-sm); cursor: pointer;
      text-decoration: none;
      transition: background var(--transition), box-shadow var(--transition), transform var(--transition);
    }
    .btn-add-new svg { width: 16px; height: 16px; }
    .btn-add-new:hover { background: var(--blue-600); box-shadow: 0 4px 14px rgba(37,99,235,.3); transform: translateY(-1px); }

    /* ---- Cars grid ---- */
    .cards-container {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
      gap: 22px;
    }

    /* ---- Single car card ---- */
    .car-card {
      background: var(--white);
      border-radius: var(--radius-md);
      box-shadow: var(--shadow-card);
      border: 1px solid var(--gray-200);
      overflow: hidden;
      display: flex; flex-direction: column;
      transition: transform var(--transition), box-shadow var(--transition), border-color var(--transition);
      animation: fadeInUp .35s ease both;
    }
    .car-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-hover); border-color: var(--blue-300); }

    @keyframes fadeInUp { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } }

    /* Image zone */
    .car-card-image {
      position: relative;
      height: 180px;
      overflow: hidden;
      background: var(--gray-100);
    }

    .car-card-image img {
      width: 100%; height: 100%;
      object-fit: cover;
      transition: transform .4s ease;
    }
    .car-card:hover .car-card-image img { transform: scale(1.05); }

    /* Discount badge */
    .discount-badge {
      position: absolute; top: 12px; left: 12px;
      background: var(--accent-red); color: #fff;
      font-size: .75rem; font-weight: 800;
      padding: 4px 10px; border-radius: 20px;
      letter-spacing: .02em;
      box-shadow: 0 2px 8px rgba(239,68,68,.35);
    }

    /* View details icon */
    .view-details-icon {
      position: absolute; top: 12px; right: 12px;
      width: 34px; height: 34px; border-radius: 50%;
      background: rgba(255,255,255,.9);
      display: grid; place-items: center;
      backdrop-filter: blur(6px);
      box-shadow: 0 2px 8px rgba(0,0,0,.12);
      transition: background var(--transition), transform var(--transition);
      font-size: 1rem; line-height: 1;
      text-decoration: none;
      color: var(--blue-600);
    }
    .view-details-icon:hover { background: var(--white); transform: scale(1.1); }
    .view-details-icon svg { width: 16px; height: 16px; }

    /* Card content */
    .car-card-content { padding: 18px 18px 16px; display: flex; flex-direction: column; gap: 6px; flex: 1; }

    .car-brand { font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: var(--blue-500); }

    .car-model { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.05rem; font-weight: 700; color: var(--gray-900); line-height: 1.2; }

    .car-price {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 1.1rem; font-weight: 800;
      color: var(--blue-600); margin-top: 4px;
    }
    .car-price span { font-size: .78rem; font-weight: 500; color: var(--gray-400); }

    /* Admin action buttons */
    .card-buttons {
      display: flex; gap: 8px; margin-top: 12px;
      padding-top: 12px;
      border-top: 1px solid var(--gray-100);
    }

    .btn-delete {
      flex: 1; display: inline-flex; align-items: center; justify-content: center; gap: 5px;
      padding: 8px 12px;
      background: #fee2e2; color: var(--accent-red);
      font-family: 'Nunito', sans-serif; font-size: .8rem; font-weight: 700;
      border: 1.5px solid #fecaca; border-radius: var(--radius-sm); cursor: pointer;
      transition: all var(--transition);
    }
    .btn-delete:hover { background: var(--accent-red); color: #fff; border-color: var(--accent-red); box-shadow: 0 3px 10px rgba(239,68,68,.25); }
    .btn-delete svg { width: 13px; height: 13px; }

    .btn-update {
      flex: 1; display: inline-flex; align-items: center; justify-content: center; gap: 5px;
      padding: 8px 12px;
      background: #fef3c7; color: #92400e;
      font-family: 'Nunito', sans-serif; font-size: .8rem; font-weight: 700;
      border: 1.5px solid #fde68a; border-radius: var(--radius-sm); cursor: pointer;
      transition: all var(--transition);
    }
    .btn-update:hover { background: var(--accent-amber); color: #fff; border-color: var(--accent-amber); box-shadow: 0 3px 10px rgba(245,158,11,.25); }
    .btn-update svg { width: 13px; height: 13px; }

    /* ---- Empty state ---- */
    .no-cars {
      display: flex; flex-direction: column; align-items: center; justify-content: center;
      gap: 16px; padding: 80px 20px;
      background: var(--white); border-radius: var(--radius-lg);
      border: 2px dashed var(--gray-200);
      text-align: center;
    }

    .no-cars-icon { width: 64px; height: 64px; border-radius: 50%; background: var(--blue-50); display: grid; place-items: center; color: var(--blue-300); }
    .no-cars-icon svg { width: 30px; height: 30px; }
    .no-cars h3 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.1rem; font-weight: 700; color: var(--gray-700); }
    .no-cars p { font-size: .88rem; color: var(--gray-400); max-width: 300px; }

    /* Stagger animation for cards */
    .car-card:nth-child(1)  { animation-delay: .04s; }
    .car-card:nth-child(2)  { animation-delay: .08s; }
    .car-card:nth-child(3)  { animation-delay: .12s; }
    .car-card:nth-child(4)  { animation-delay: .16s; }
    .car-card:nth-child(5)  { animation-delay: .20s; }
    .car-card:nth-child(6)  { animation-delay: .24s; }

    /* ===================================================== RESPONSIVE ===================================================== */
    @media (max-width: 960px) {
      :root { --sidebar-w: var(--sidebar-w-col); }
      .sidebar-logo .logo-text, .nav-section-title, .nav-item span, .nav-badge { display: none; }
      .sidebar-logo { justify-content: center; padding: 28px 0 22px; }
      .logo-icon { margin: 0 auto; }
      .nav-item { justify-content: center; padding: 12px; }
      .topbar-toggle { display: grid; }
    }
    @media (max-width: 768px) {
      .page-body { padding: 20px 16px; }
      .topbar { padding: 0 16px; }
      .topbar-breadcrumb { display: none; }
      .cards-container { grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 16px; }
    }
    @media (max-width: 480px) {
      .cards-container { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- ===================================================== SIDEBAR ===================================================== -->
<aside class="sidebar" id="sidebar">

  <div class="sidebar-logo">
    <div class="logo-icon">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
           stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M5 17H3a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h14l4 4v4a2 2 0 0 1-2 2h-2"/>
        <circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/>
        <path d="M5 9h10l2 2"/>
      </svg>
    </div>
    <span class="logo-text">Auto<span>Elite</span></span>
  </div>

  <nav class="sidebar-nav">
    <p class="nav-section-title">Menu principal</p>

    <a href="{{ route('dashboard') }}" class="nav-item">
      <i data-lucide="layout-dashboard"></i>
      <span>Dashboard</span>
    </a>

    <!-- Voitures — actif -->
    <a href="{{ route('home') }}" class="nav-item active">
      <i data-lucide="car"></i>
      <span>Voitures</span>
    </a>

    <a href="{{ route('cars.create') }}" class="nav-item">
      <i data-lucide="shopping-bag"></i>
      <span>Add Cars</span>
      <span class="nav-badge">12</span>
    </a>

    <a href="#" class="nav-item">
      <i data-lucide="users"></i>
      <span>Clients</span>
    </a>

    <a href="#" class="nav-item">
      <i data-lucide="credit-card"></i>
      <span>Paiements</span>
    </a>

    <p class="nav-section-title" style="margin-top:20px">Configuration</p>

    <a href="#" class="nav-item">
      <i data-lucide="settings"></i>
      <span>Paramètres</span>
    </a>

    <a href="#" class="nav-item">
      <i data-lucide="help-circle"></i>
      <span>Aide</span>
    </a>
  </nav>

  <!-- Logout -->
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

<!-- ===================================================== MAIN CONTENT ===================================================== -->
<main class="main-content">

  <header class="topbar">
    <button class="topbar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
      <i data-lucide="menu"></i>
    </button>

    <h1 class="topbar-title">Voitures disponibles</h1>

    <div class="topbar-breadcrumb">
      <a href="dashboard.html">Dashboard</a>
      <i data-lucide="chevron-right"></i>
      <span>Voitures</span>
    </div>

    <div class="topbar-actions">
      <div class="topbar-btn" title="Notifications">
        <i data-lucide="bell"></i>
        <span class="topbar-notif-dot"></span>
      </div>
      <div class="topbar-btn" title="Messages">
        <i data-lucide="message-square"></i>
      </div>
      <div class="topbar-avatar">AE</div>
    </div>
  </header>

  <div class="page-body">

    <!-- ===================================================== CARS SECTION ===================================================== -->
    <section class="cars-section">

      <div class="section-header">
        <div>
          <h2 class="section-title">Voitures disponibles</h2>
          <p class="section-subtitle">Gérez l'inventaire de vos véhicules</p>
        </div>
        {{-- Bouton Ajouter une voiture --}}
        <a href="{{ route('cars.create') }}" class="btn-add-new">
          <i data-lucide="plus-circle"></i>
          Ajouter une voiture
        </a>
      </div>

      {{-- Liste des voitures --}}
      @if($cars->count() > 0)
        <div class="cards-container">
          @foreach($cars as $car)
            <div class="car-card">

              {{-- Image --}}
              <div class="car-card-image">

                {{-- Icône "Voir détails" --}}
                <a href="{{ route('cars.show', $car->id_car) }}" class="view-details-icon" title="Voir les détails">
                  <i data-lucide="eye"></i>
                </a>

                <img src="{{ asset('Image/' . $car->image) }}"
                     alt="{{ $car->brand }} {{ $car->model }}" />

                {{-- Badge remise --}}
                @if($car->discount > 0)
                  <div class="discount-badge">-{{ floor($car->discount) }}%</div>
                @endif
              </div>

              {{-- Contenu --}}
              <div class="car-card-content">
                <div class="car-brand">{{ $car->brand }}</div>
                <div class="car-model">{{ $car->model }}</div>

                <div class="car-price">
                  @if($car->price)
                    ${{ number_format($car->price, 2) }} <span>/ jour</span>
                  @else
                    <span>Prix non disponible</span>
                  @endif
                </div>

                {{-- Boutons Delete / Update : seulement si connecté ET propriétaire --}}
                @auth
                  @if(Auth::id() === $car->user_id)
                    <div class="card-buttons">

                      {{-- Supprimer --}}
                      <form action="{{ route('cars.destroy', $car->id_car) }}" method="POST" style="flex:1">
                        @csrf
                        
                        <button type="submit" class="btn-delete" style="width:100%"
                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette voiture ?')">
                          <i data-lucide="trash-2"></i>
                          Supprimer
                        </button>
                      </form>

                      {{-- Modifier --}}
                      <button class="btn-update"
                              onclick="window.location.href='{{ route('cars.edit', $car->id_car) }}'">
                        <i data-lucide="pencil"></i>
                        Modifier
                      </button>

                    </div>
                  @endif
                @endauth
              </div>

            </div>
          @endforeach
        </div>

      {{-- État vide --}}
      @else
        <div class="no-cars">
          <div class="no-cars-icon">
            <i data-lucide="car-off"></i>
          </div>
          <h3>Aucune voiture disponible</h3>
          <p>Aucune voiture n'a encore été ajoutée à l'inventaire.</p>
          <a href="{{ route('cars.create') }}" class="btn-add-new">
            <i data-lucide="plus-circle"></i>
            Ajouter la première voiture
          </a>
        </div>
      @endif

    </section>

  </div><!-- .page-body -->
</main>

<script>
  lucide.createIcons();

  const sidebar        = document.getElementById('sidebar');
  const sidebarToggle  = document.getElementById('sidebarToggle');
  const sidebarOverlay = document.getElementById('sidebarOverlay');

  function openSidebar() {
    sidebar.style.width = '260px';
    sidebarOverlay.style.display = 'block';
    document.querySelectorAll('.logo-text, .nav-section-title, .nav-item span, .nav-badge')
      .forEach(el => el.style.display = '');
  }
  function closeSidebar() {
    sidebar.style.width = '';
    sidebarOverlay.style.display = 'none';
  }

  sidebarToggle.addEventListener('click', () => {
    sidebar.style.width === '260px' ? closeSidebar() : openSidebar();
  });
  sidebarOverlay.addEventListener('click', closeSidebar);

  document.querySelectorAll('.nav-item').forEach(item => {
    item.addEventListener('click', e => {
      if (item.classList.contains('logout-item')) return;
      e.preventDefault();
      document.querySelectorAll('.nav-item').forEach(i => i.classList.remove('active'));
      item.classList.add('active');
    });
  });
</script>
</body>
</html>
