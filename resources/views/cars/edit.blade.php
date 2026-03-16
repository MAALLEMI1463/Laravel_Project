<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>AutoElite — Modifier une voiture</title>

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

    .topbar { position: sticky; top: 0; z-index: 50; background: rgba(248,250,252,.85); backdrop-filter: blur(12px); border-bottom: 1px solid var(--gray-200); display: flex; align-items: center; justify-content: space-between; padding: 0 32px; height: 64px; gap: 16px; }
    .topbar-toggle { display: none; background: none; border: none; cursor: pointer; color: var(--gray-700); padding: 6px; border-radius: var(--radius-sm); transition: background var(--transition); }
    .topbar-toggle:hover { background: var(--gray-200); }
    .topbar-toggle svg { width: 22px; height: 22px; }
    .topbar-title { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.2rem; font-weight: 700; color: var(--gray-900); }
    .topbar-breadcrumb { display: flex; align-items: center; gap: 6px; font-size: .82rem; color: var(--gray-400); }
    .topbar-breadcrumb span { color: var(--accent-amber); font-weight: 600; }
    .topbar-breadcrumb svg { width: 14px; height: 14px; }
    .topbar-actions { display: flex; align-items: center; gap: 8px; }
    .topbar-btn { width: 38px; height: 38px; border-radius: 50%; border: 1.5px solid var(--gray-200); background: var(--white); display: grid; place-items: center; cursor: pointer; color: var(--gray-700); position: relative; transition: border-color var(--transition), box-shadow var(--transition); }
    .topbar-btn:hover { border-color: var(--blue-400); box-shadow: 0 0 0 3px rgba(59,130,246,.1); }
    .topbar-btn svg { width: 17px; height: 17px; }
    .topbar-notif-dot { position: absolute; top: 4px; right: 4px; width: 8px; height: 8px; border-radius: 50%; background: var(--accent-red); border: 2px solid var(--white); }
    .topbar-avatar { width: 38px; height: 38px; border-radius: 50%; background: linear-gradient(135deg, var(--blue-400), var(--blue-600)); display: grid; place-items: center; font-family: 'Plus Jakarta Sans', sans-serif; font-size: .82rem; font-weight: 700; color: #fff; cursor: pointer; border: 2px solid var(--blue-300); transition: box-shadow var(--transition); }
    .topbar-avatar:hover { box-shadow: 0 0 0 3px rgba(59,130,246,.25); }

    .page-body { padding: 32px; flex: 1; }

    /* ===================================================== UPDATE CAR SECTION ===================================================== */
    .update-car-section { max-width: 860px; }

    .section-title-row { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
    .section-title { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.45rem; font-weight: 800; color: var(--gray-900); letter-spacing: -.02em; }
    .edit-badge { display: inline-flex; align-items: center; gap: 5px; background: #fef3c7; color: #92400e; font-size: .75rem; font-weight: 700; padding: 4px 12px; border-radius: 20px; border: 1px solid #fde68a; }
    .edit-badge svg { width: 13px; height: 13px; }
    .section-subtitle { font-size: .88rem; color: var(--gray-400); margin-top: 5px; margin-bottom: 28px; }

    .form-card { background: var(--white); border-radius: var(--radius-lg); box-shadow: var(--shadow-card); border: 1px solid var(--gray-200); padding: 36px 40px 40px; animation: fadeInUp .4s ease both; }

    @keyframes fadeInUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }

    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
    .form-group { display: flex; flex-direction: column; gap: 7px; }
    .form-group.full { margin-bottom: 20px; }

    .form-group label { font-size: .82rem; font-weight: 700; color: var(--gray-700); display: flex; align-items: center; gap: 5px; }
    .required-dot { width: 5px; height: 5px; border-radius: 50%; background: var(--accent-red); display: inline-block; flex-shrink: 0; }

    .form-group input[type="text"],
    .form-group input[type="number"],
    .form-group textarea {
      width: 100%; padding: 11px 16px;
      border: 1.5px solid var(--gray-200); border-radius: var(--radius-sm);
      background: var(--gray-50); font-family: 'Nunito', sans-serif;
      font-size: .9rem; color: var(--gray-900); outline: none;
      transition: border-color var(--transition), box-shadow var(--transition), background var(--transition);
    }
    .form-group input:focus, .form-group textarea:focus { border-color: var(--blue-400); background: var(--white); box-shadow: 0 0 0 3px rgba(59,130,246,.12); }
    .form-group input::placeholder, .form-group textarea::placeholder { color: var(--gray-400); font-weight: 400; }

    .input-icon-wrap { position: relative; }
    .input-icon-wrap svg { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); width: 15px; height: 15px; color: var(--gray-400); pointer-events: none; }
    .input-icon-wrap input { padding-left: 40px !important; }

    .input-affix-wrap { position: relative; display: flex; align-items: center; }
    .input-affix { position: absolute; left: 14px; font-size: .88rem; font-weight: 700; color: var(--blue-400); pointer-events: none; z-index: 1; }
    .input-affix-right { right: 14px; left: auto; }
    .input-affix-wrap input { padding-left: 34px !important; }
    .input-affix-wrap.has-right input { padding-right: 34px !important; }

    .form-group textarea { min-height: 120px; resize: vertical; line-height: 1.6; }

    /* Image actuelle */
    .current-image-block { display: flex; align-items: center; gap: 18px; padding: 16px 20px; background: var(--blue-50); border: 1.5px solid var(--blue-100); border-radius: var(--radius-md); margin-bottom: 14px; }
    .current-image-thumb { width: 80px; height: 60px; border-radius: var(--radius-sm); object-fit: cover; border: 2px solid var(--blue-300); flex-shrink: 0; box-shadow: var(--shadow-card); }
    .current-image-placeholder { width: 80px; height: 60px; border-radius: var(--radius-sm); background: var(--blue-100); display: grid; place-items: center; color: var(--blue-300); flex-shrink: 0; border: 2px dashed var(--blue-300); }
    .current-image-placeholder svg { width: 24px; height: 24px; }
    .current-image-label { font-size: .75rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: var(--blue-500); margin-bottom: 3px; }
    .current-image-name { font-size: .86rem; font-weight: 600; color: var(--gray-700); }
    .current-image-hint { font-size: .76rem; color: var(--gray-400); margin-top: 2px; }

    /* File upload */
    .file-input-wrapper { position: relative; }
    .file-input-wrapper input[type="file"] { position: absolute; inset: 0; opacity: 0; cursor: pointer; z-index: 2; width: 100%; height: 100%; }
    .file-input-label { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px; padding: 28px 20px; border: 2px dashed var(--blue-300); border-radius: var(--radius-md); background: var(--blue-50); cursor: pointer; transition: border-color var(--transition), background var(--transition); text-align: center; }
    .file-input-wrapper:hover .file-input-label { border-color: var(--blue-500); background: var(--blue-100); }
    .file-upload-icon { width: 46px; height: 46px; border-radius: 50%; background: var(--white); display: grid; place-items: center; box-shadow: var(--shadow-card); color: var(--blue-500); }
    .file-upload-icon svg { width: 20px; height: 20px; }
    .file-upload-text strong { display: block; font-size: .9rem; font-weight: 700; color: var(--blue-700); }
    .file-upload-text p { font-size: .76rem; color: var(--gray-400); margin-top: 2px; }

    .file-name { margin-top: 10px; display: none; align-items: center; gap: 8px; background: #d1fae5; color: #065f46; padding: 8px 14px; border-radius: var(--radius-sm); font-size: .82rem; font-weight: 600; }
    .file-name.visible { display: flex; }
    .file-name svg { width: 15px; height: 15px; color: var(--accent-green); flex-shrink: 0; }

    .form-divider { height: 1px; background: var(--gray-100); margin: 28px 0; }

    .form-actions { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }

    /* Bouton ambre pour update */
    .btn-update-car { display: inline-flex; align-items: center; gap: 9px; padding: 13px 32px; background: var(--accent-amber); color: #fff; font-family: 'Plus Jakarta Sans', sans-serif; font-size: .95rem; font-weight: 700; border: none; border-radius: var(--radius-sm); cursor: pointer; transition: background var(--transition), box-shadow var(--transition), transform var(--transition); }
    .btn-update-car svg { width: 18px; height: 18px; }
    .btn-update-car:hover { background: #d97706; box-shadow: 0 6px 20px rgba(245,158,11,.35); transform: translateY(-1px); }
    .btn-update-car:active { transform: translateY(0); }

    .btn-cancel { display: inline-flex; align-items: center; gap: 7px; padding: 13px 24px; background: var(--white); color: var(--gray-700); font-family: 'Nunito', sans-serif; font-size: .92rem; font-weight: 600; border: 1.5px solid var(--gray-200); border-radius: var(--radius-sm); cursor: pointer; transition: all var(--transition); }
    .btn-cancel:hover { background: var(--gray-100); border-color: var(--gray-400); }
    .btn-cancel svg { width: 15px; height: 15px; }

    /* RESPONSIVE */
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
      .form-card { padding: 24px 20px; }
      .form-row { grid-template-columns: 1fr; }
      .topbar-breadcrumb { display: none; }
      .current-image-block { flex-direction: column; align-items: flex-start; }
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

    <h1 class="topbar-title">Modifier une voiture</h1>

    <div class="topbar-breadcrumb">
      <a href="dashboard.html">Dashboard</a>
      <i data-lucide="chevron-right"></i>
      <a href="#">Voitures</a>
      <i data-lucide="chevron-right"></i>
      <span>Modifier</span>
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

    <!-- UPDATE CAR SECTION -->
    <section class="update-car-section">

      <div class="section-title-row">
        <h2 class="section-title">Modifier la voiture</h2>
        <span class="edit-badge">
          <i data-lucide="pencil"></i>
          Modification
        </span>
      </div>
      <p class="section-subtitle">Modifiez les informations du véhicule. Les champs pré-remplis contiennent les données actuelles.</p>

      <div class="form-card">
        <form action="{{ route('cars.update', $car->id_car) }}" method="POST" enctype="multipart/form-data">
          @csrf
         

          <!-- Marque + Modèle -->
          <div class="form-row">
            <div class="form-group">
              <label for="brand">
                <i data-lucide="tag" style="width:14px;height:14px;color:var(--blue-400)"></i>
                Marque <span class="required-dot"></span>
              </label>
              <div class="input-icon-wrap">
                <i data-lucide="type"></i>
                <input type="text" id="brand" name="brand"
                       value="{{ old('brand', $car->brand) }}"
                       placeholder="ex : Lamborghini" required />
              </div>
            </div>

            <div class="form-group">
              <label for="model">
                <i data-lucide="car" style="width:14px;height:14px;color:var(--blue-400)"></i>
                Modèle <span class="required-dot"></span>
              </label>
              <div class="input-icon-wrap">
                <i data-lucide="type"></i>
                <input type="text" id="model" name="model"
                       value="{{ old('model', $car->model) }}"
                       placeholder="ex : Aventador" required />
              </div>
            </div>
          </div>

          <!-- Prix + Remise -->
          <div class="form-row">
            <div class="form-group">
              <label for="price">
                <i data-lucide="circle-dollar-sign" style="width:14px;height:14px;color:var(--blue-400)"></i>
                Prix (par jour) <span class="required-dot"></span>
              </label>
              <div class="input-affix-wrap">
                <span class="input-affix">€</span>
                <input type="number" id="price" name="price"
                       value="{{ old('price', $car->price) }}"
                       placeholder="850" min="0" step="0.01" required />
              </div>
            </div>

            <div class="form-group">
              <label for="discount">
                <i data-lucide="percent" style="width:14px;height:14px;color:var(--blue-400)"></i>
                Remise (%) <span class="required-dot"></span>
              </label>
              <div class="input-affix-wrap has-right">
                <input type="number" id="discount" name="discount"
                       value="{{ old('discount', $car->discount) }}"
                       placeholder="15" min="0" max="100" required />
                <span class="input-affix input-affix-right">%</span>
              </div>
            </div>
          </div>

          <!-- Description -->
          <div class="form-group full">
            <label for="description">
              <i data-lucide="align-left" style="width:14px;height:14px;color:var(--blue-400)"></i>
              Description <span class="required-dot"></span>
            </label>
            <textarea id="description" name="description"
              placeholder="Décrivez le véhicule en détail…"
              required>{{ old('description', $car->description) }}</textarea>
          </div>

          <div class="form-divider"></div>

          <!-- Image -->
          <div class="form-group full">
            <label for="image">
              <i data-lucide="image" style="width:14px;height:14px;color:var(--blue-400)"></i>
              Photo du véhicule
            </label>

            {{-- Aperçu image actuelle --}}
            @if($car->image)
            <div class="current-image-block">
              <img class="current-image-thumb"
                   src="{{ asset('Image/' . $car->image) }}"
                   alt="{{ $car->brand }} {{ $car->model }}" />
              <div>
                <p class="current-image-label">Image actuelle</p>
                <p class="current-image-name">{{ $car->brand }} {{ $car->model }}</p>
                <p class="current-image-hint">Choisir un nouveau fichier pour remplacer cette image</p>
              </div>
            </div>
            @else
            <div class="current-image-block">
              <div class="current-image-placeholder">
                <i data-lucide="image-off"></i>
              </div>
              <div>
                <p class="current-image-label">Aucune image</p>
                <p class="current-image-hint">Ce véhicule n'a pas encore de photo</p>
              </div>
            </div>
            @endif

            <div class="file-input-wrapper">
              <input type="file" id="image" name="image" accept="image/*"
                     onchange="displayFileName(this)" />
              <label for="image" class="file-input-label">
                <div class="file-upload-icon">
                  <i data-lucide="upload-cloud"></i>
                </div>
                <div class="file-upload-text">
                  <strong>Cliquer pour choisir une nouvelle image</strong>
                  <p>PNG, JPG, WEBP — max 5 Mo (laisser vide pour conserver l'image actuelle)</p>
                </div>
              </label>
            </div>

            <div class="file-name" id="fileName">
              <i data-lucide="check-circle"></i>
              <span id="fileNameText"></span>
            </div>
          </div>

          <div class="form-divider"></div>

          <!-- Actions -->
          <div class="form-actions">
            <button type="submit" class="btn-update-car">
              <i data-lucide="save"></i>
              Enregistrer les modifications
            </button>
            <button type="button" class="btn-cancel" onclick="history.back()">
              <i data-lucide="x"></i>
              Annuler
            </button>
          </div>

        </form>
      </div>
    </section>

  </div><!-- .page-body -->
</main>

<script>
  lucide.createIcons();

  function displayFileName(input) {
    const fileNameDiv  = document.getElementById('fileName');
    const fileNameText = document.getElementById('fileNameText');
    if (input.files && input.files.length > 0) {
      fileNameText.textContent = input.files[0].name;
      fileNameDiv.classList.add('visible');
    } else {
      fileNameDiv.classList.remove('visible');
    }
    lucide.createIcons();
  }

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
