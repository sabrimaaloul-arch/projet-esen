<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amanah TN — Plateforme de dons</title>
    <!-- !! MUST be first — sets theme before any paint to prevent flash !! -->
    <script>
        (function() {
            var t = localStorage.getItem('amanah-theme');
            if (t === 'dark') document.documentElement.setAttribute('data-theme', 'dark');
            else document.documentElement.setAttribute('data-theme', 'light');
        })();
    </script>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* ══════════════════════════════════════════
           LIGHT THEME (default)
        ══════════════════════════════════════════ */
        :root {
            --primary:   #1E2E2D;
            --accent:    #e94560;
            --success:   #10b981;
            --warning:   #f59e0b;
            --info:      #3b82f6;
            --bg:        #f0fff0;
            --card-bg:   #ffffff;
            --text:      #1e293b;
            --muted:     #64748b;
            --border:    #e2e8f0;
            --radius:    14px;
            --shadow:    0 2px 16px rgba(15,52,96,.08);
            --shadow-lg: 0 8px 32px rgba(15,52,96,.14);
            --table-head-bg: #1e293b;
            --table-head-color: #fff;
            --table-hover-bg: #f8fafc;
            --input-bg:  #ffffff;
            --code-bg:   #f1f5f9;
        }

        /* ══════════════════════════════════════════
           DARK THEME
        ══════════════════════════════════════════ */
        [data-theme="dark"] {
            --primary:   #3b82f6;
            --accent:    #f87171;
            --success:   #34d399;
            --warning:   #fbbf24;
            --info:      #60a5fa;
            --bg:        #0f172a;
            --card-bg:   #1e293b;
            --text:      #e2e8f0;
            --muted:     #94a3b8;
            --border:    #334155;
            --shadow:    0 2px 16px rgba(0,0,0,.4);
            --shadow-lg: 0 8px 32px rgba(0,0,0,.5);
            --table-head-bg: #0f172a;
            --table-head-color: #e2e8f0;
            --table-hover-bg: #263148;
            --input-bg:  #1e293b;
            --code-bg:   #0f172a;
        }

        * { box-sizing: border-box; }

        body {
            background-color: var(--bg);
            font-family: 'Inter', 'Segoe UI', sans-serif;
            color: var(--text);
            font-size: 0.95rem;
        }

        /* ── Navbar ── */
        .navbar {
            background: linear-gradient(135deg, #1E2E2D 0%, #1E2E2D 100%) !important;
            box-shadow: 0 2px 20px rgba(0,0,0,.25);
            padding: .75rem 0;
        }
        .navbar-brand {
            font-weight: 800;
            font-size: 1.35rem;
            letter-spacing: .5px;
            color: #fff !important;
        }
        .nav-link {
            font-weight: 500;
            font-size: .9rem;
            padding: .45rem .75rem !important;
            border-radius: 8px;
            transition: background .2s, color .2s;
            color: rgba(255,255,255,.82) !important;
        }
        .nav-link:hover, .nav-link.active {
            background: rgba(255,255,255,.12);
            color: #fff !important;
        }
        .navbar-toggler { border-color: rgba(255,255,255,.3); }
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255,255,255,.8%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        /* Dark mode toggle button */
        #darkModeToggle {
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.2);
            color: #fff;
            border-radius: 8px;
            padding: .35rem .65rem;
            font-size: .85rem;
            cursor: pointer;
            transition: background .2s;
            line-height: 1;
        }
        #darkModeToggle:hover { background: rgba(255,255,255,.22); }

        /* ── Dropdown ── */
        .dropdown-menu {
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-lg);
            padding: .5rem;
            background: var(--card-bg);
        }
        .dropdown-item {
            border-radius: 8px;
            padding: .5rem .85rem;
            font-size: .9rem;
            font-weight: 500;
            transition: background .15s;
            color: var(--text);
        }
        .dropdown-item:hover { background: var(--bg); color: var(--text); }
        .dropdown-divider { border-color: var(--border); }

        /* ── Cards ── */
        .card {
            border: 1px solid var(--border);
            border-radius: var(--radius);
            background: var(--card-bg);
            box-shadow: var(--shadow);
            transition: background .3s, border-color .3s;
        }
        .card-header {
            border-radius: calc(var(--radius) - 1px) calc(var(--radius) - 1px) 0 0 !important;
            border-bottom: 1px solid var(--border);
            font-weight: 600;
            background: var(--card-bg);
            color: var(--text);
        }

        /* ── Stat cards ── */
        .stat-card {
            border-left: 4px solid transparent;
            transition: transform .2s, box-shadow .2s;
        }
        .stat-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-lg); }

        /* ── Buttons ── */
        .btn {
            border-radius: 9px;
            font-weight: 600;
            font-size: .875rem;
            padding: .45rem 1.1rem;
            transition: all .2s;
        }
        .btn-lg { padding: .65rem 1.6rem; font-size: 1rem; }
        .btn-sm { padding: .3rem .75rem; font-size: .8rem; }
        .btn-primary   { background: var(--primary); border-color: var(--primary); color:#fff; }
        .btn-primary:hover { filter: brightness(1.15); color:#fff; }
        .btn-danger    { background: var(--accent); border-color: var(--accent); color:#fff; }
        .btn-danger:hover { filter: brightness(1.1); color:#fff; }
        .btn-success   { background: var(--success); border-color: var(--success); color:#fff; }
        .btn-success:hover { filter: brightness(1.1); color:#fff; }
        .btn-outline-secondary { border-color: var(--border); color: var(--muted); }
        .btn-outline-secondary:hover { background: var(--bg); color: var(--text); border-color: var(--border); }
        .btn-outline-primary { border-color: var(--primary); color: var(--primary); }
        .btn-outline-primary:hover { background: var(--primary); color: #fff; }

        /* ── Badges ── */
        .badge { font-size: .75rem; padding: .35em .7em; border-radius: 6px; font-weight: 600; }

        /* ── Tables ── */
        .table { font-size: .9rem; color: var(--text); }
        .table thead th {
            font-weight: 600;
            font-size: .8rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            padding: .85rem 1rem;
            background: var(--table-head-bg) !important;
            color: var(--table-head-color) !important;
            border-color: var(--border);
        }
        .table tbody td { padding: .75rem 1rem; vertical-align: middle; border-color: var(--border); }
        .table tbody tr { background: var(--card-bg); }
        .table-hover tbody tr:hover { background: var(--table-hover-bg) !important; }
        .table-dark { --bs-table-bg: var(--table-head-bg); }

        /* ── Forms ── */
        .form-control, .form-select {
            border-radius: 9px;
            border-color: var(--border);
            font-size: .9rem;
            padding: .5rem .85rem;
            background: var(--input-bg);
            color: var(--text);
            transition: border-color .2s, box-shadow .2s, background .3s;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(59,130,246,.15);
            background: var(--input-bg);
            color: var(--text);
        }
        .form-control::placeholder { color: var(--muted); }
        .form-label { color: var(--text); }
        .form-text  { color: var(--muted); }
        .input-group-text {
            border-radius: 9px 0 0 9px;
            background: var(--bg);
            border-color: var(--border);
            color: var(--muted);
        }
        .input-group .form-control { border-radius: 0 9px 9px 0; }
        .input-group .btn { border-radius: 0 9px 9px 0; }

        /* ── Alerts ── */
        .alert { border-radius: var(--radius); border: none; font-size: .9rem; }

        /* ── Page header ── */
        .page-header {
            padding: 1.5rem 0 1rem;
            border-bottom: 1px solid var(--border);
            margin-bottom: 1.75rem;
        }
        .page-header h2 { font-weight: 700; font-size: 1.5rem; margin-bottom: .2rem; color: var(--text); }

        /* ── Footer ── */
        footer {
            background: linear-gradient(135deg, #1E2E2D 0%, #1E2E2D 100%);
            color: rgba(255,255,255,.65);
        }
        footer a { color: rgba(255,255,255,.75); text-decoration: none; }
        footer a:hover { color: #fff; }

        /* ── Scrollbar ── */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg); }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }

        /* ── Responsive ── */
        @media (max-width: 767.98px) {
            .page-header h2 { font-size: 1.25rem; }
            .table-responsive { font-size: .82rem; }
            .btn-lg { font-size: .9rem; padding: .55rem 1.2rem; }
            .display-5 { font-size: 1.8rem; }
        }

        /* ── "Comment ça marche" stays light in dark mode ── */
        .how-it-works-card {
            background: linear-gradient(135deg,#f8fafc,#f1f5f9) !important;
            border-color: #e2e8f0 !important;
        }

        /* ── Headings inherit theme color ── */
        h1, h2, h3, h4, h5, h6 { color: var(--text); }

        /* ── Utility ── */
        .text-accent { color: var(--accent) !important; }
        .bg-accent   { background: var(--accent) !important; }
        .fw-600 { font-weight: 600; }
        .fw-700 { font-weight: 700; }
        .fw-800 { font-weight: 800; }
        .rounded-xl { border-radius: var(--radius) !important; }
        .shadow-card { box-shadow: var(--shadow) !important; }
        .shadow-card-lg { box-shadow: var(--shadow-lg) !important; }
        .text-muted { color: var(--muted) !important; }

        /* ── Cause card ── */
        .cause-card { transition: transform .2s, box-shadow .2s; }
        .cause-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-lg); }
        .cause-icon {
            width: 52px; height: 52px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
            margin-bottom: .75rem;
        }

        /* ── Progress bar ── */
        .progress { border-radius: 99px; height: 8px; background: var(--border); }
        .progress-bar { border-radius: 99px; }

        /* ── Toast ── */
        .toast-container { z-index: 1090; }
        .toast {
            background: var(--card-bg);
            border: 1px solid var(--border);
            color: var(--text);
            border-radius: var(--radius);
            box-shadow: var(--shadow-lg);
        }

        /* ── Modal dark mode ── */
        [data-theme="dark"] .modal-content {
            background: var(--card-bg);
            border-color: var(--border);
            color: var(--text);
        }
        [data-theme="dark"] .modal-header { border-color: var(--border); }
        [data-theme="dark"] .modal-footer { border-color: var(--border); }
        [data-theme="dark"] .btn-close { filter: invert(1); }

        /* ── Code ── */
        code {
            background: var(--code-bg);
            color: var(--accent);
            padding: .15em .4em;
            border-radius: 5px;
        }

        /* ── Dark mode bg-light override ── */
        [data-theme="dark"] .bg-light { background: var(--bg) !important; }
        [data-theme="dark"] .table-light { background: var(--card-bg) !important; }
        [data-theme="dark"] .badge.bg-light { background: var(--bg) !important; color: var(--text) !important; }

        /* ── Pagination ── */
        .pagination .page-link {
            border-radius: 8px !important;
            margin: 0 2px;
            border-color: var(--border);
            color: var(--text);
            background: var(--card-bg);
            font-size: .875rem;
            font-weight: 500;
        }
        .pagination .page-link:hover { background: var(--bg); color: var(--primary); }
        .pagination .page-item.active .page-link {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }
        .pagination .page-item.disabled .page-link { color: var(--muted); }
    </style>
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg mb-4">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="assets/logo.png" alt="Amanah TN"
                 style="height:72px;width:auto;margin-top:-10px;margin-bottom:-10px;">
        </a>
        <div class="d-flex align-items-center gap-2 d-lg-none">
            <!-- Dark mode toggle (mobile) -->
            <button id="darkModeToggleMobile" title="Changer le thème" aria-label="Changer le thème">
                <i class="bi bi-moon-stars-fill" id="darkIconMobile"></i>
            </button>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto gap-1 mt-2 mt-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php echo (($_GET['action'] ?? 'home') === 'home') ? 'active' : ''; ?>"
                       href="index.php?action=home">
                        <i class="bi bi-house-fill me-1"></i>Accueil
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (($_GET['action'] ?? '') === 'causes') ? 'active' : ''; ?>"
                       href="index.php?action=causes">
                        <i class="bi bi-hearts me-1"></i>Causes
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (($_GET['action'] ?? '') === 'stats') ? 'active' : ''; ?>"
                       href="index.php?action=stats">
                        <i class="bi bi-bar-chart me-1"></i>Statistiques
                    </a>
                </li>

                <?php if(isset($_SESSION['user_id'])): ?>
                    <?php if($_SESSION['user_role'] === 'donateur'): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo (($_GET['action'] ?? '') === 'user_dashboard') ? 'active' : ''; ?>"
                               href="index.php?action=user_dashboard">
                                <i class="bi bi-speedometer2 me-1"></i>Mes Dons
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo (($_GET['action'] ?? '') === 'make_donation') ? 'active' : ''; ?>"
                               href="index.php?action=make_donation">
                                <i class="bi bi-plus-circle me-1"></i>Faire un don
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if($_SESSION['user_role'] === 'agent'): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo (($_GET['action'] ?? '') === 'agent_dashboard') ? 'active' : ''; ?>"
                               href="index.php?action=agent_dashboard">
                                <i class="bi bi-shield-check me-1"></i>Vérifications
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo (($_GET['action'] ?? '') === 'my_verifications') ? 'active' : ''; ?>"
                               href="index.php?action=my_verifications">
                                <i class="bi bi-clock-history me-1"></i>Historique
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if($_SESSION['user_role'] === 'admin'): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="bi bi-grid me-1"></i>Admin
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="index.php?action=admin_dashboard">
                                    <i class="bi bi-speedometer2 me-2 text-primary"></i>Tableau de bord
                                </a></li>
                                <li><hr class="dropdown-divider my-1"></li>
                                <li><a class="dropdown-item" href="index.php?action=admin_causes">
                                    <i class="bi bi-hearts me-2 text-danger"></i>Gérer les causes
                                </a></li>
                                <li><a class="dropdown-item" href="index.php?action=admin_donations">
                                    <i class="bi bi-cash-stack me-2 text-success"></i>Gérer les dons
                                </a></li>
                                <li><a class="dropdown-item" href="index.php?action=admin_users">
                                    <i class="bi bi-people me-2 text-info"></i>Gérer les utilisateurs
                                </a></li>
                                <li><a class="dropdown-item" href="index.php?action=admin_transactions">
                                    <i class="bi bi-receipt me-2 text-warning"></i>Transactions
                                </a></li>
                            </ul>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>

            <!-- Right side -->
            <ul class="navbar-nav ms-auto mt-2 mt-lg-0 align-items-lg-center gap-1">
                <!-- Dark mode toggle (desktop) -->
                <li class="nav-item d-none d-lg-block">
                    <button id="darkModeToggle" title="Changer le thème" aria-label="Changer le thème">
                        <i class="bi bi-moon-stars-fill" id="darkIcon"></i>
                    </button>
                </li>

                <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-white text-primary fw-700"
                                  style="width:32px;height:32px;font-size:.85rem;flex-shrink:0;">
                                <?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?>
                            </span>
                            <span class="d-none d-lg-inline"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                            <?php
                                $roleLabel = ['admin' => 'Admin', 'agent' => 'Agent', 'donateur' => 'Donateur'];
                                $roleColor = ['admin' => 'danger', 'agent' => 'info', 'donateur' => 'success'];
                                $r = $_SESSION['user_role'];
                            ?>
                            <span class="badge bg-<?php echo $roleColor[$r] ?? 'secondary'; ?> d-none d-lg-inline">
                                <?php echo $roleLabel[$r] ?? $r; ?>
                            </span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li class="px-3 py-2">
                                <div class="fw-600"><?php echo htmlspecialchars($_SESSION['user_name']); ?></div>
                                <div class="text-muted small"><?php echo $roleLabel[$r] ?? $r; ?></div>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <?php if($r === 'donateur'): ?>
                            <li><a class="dropdown-item" href="index.php?action=user_dashboard">
                                <i class="bi bi-speedometer2 me-2"></i>Mon tableau de bord
                            </a></li>
                            <?php endif; ?>
                            <li><a class="dropdown-item text-danger" href="index.php?action=logout">
                                <i class="bi bi-box-arrow-right me-2"></i>Se déconnecter
                            </a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?action=login">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Connexion
                        </a>
                    </li>
                    <li class="nav-item ms-1">
                        <a class="btn btn-sm btn-danger px-3" href="index.php?action=register">
                            <i class="bi bi-person-plus me-1"></i>S'inscrire
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Copy link toast -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="copyToast" class="toast align-items-center" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body fw-600">
                <i class="bi bi-check-circle-fill text-success me-2"></i>Lien copié dans le presse-papiers !
            </div>
            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<!-- Cause image fallback helper (called from onerror on cause card images) -->
<script>
function causeImgFallback(img, color) {
    img.style.display = 'none';
    var parent = img.parentElement;
    // Avoid adding duplicate fallback
    if (parent.querySelector('.cause-img-fallback')) return;
    var fb = document.createElement('div');
    fb.className = 'cause-img-fallback';
    fb.style.cssText = [
        'position:absolute',
        'inset:0',
        'display:flex',
        'flex-direction:column',
        'align-items:center',
        'justify-content:center',
        'background:linear-gradient(135deg,' + color + '18,' + color + '38)',
        'gap:6px'
    ].join(';');
    fb.innerHTML =
        '<i class="bi bi-heart-fill" style="font-size:3.2rem;color:' + color + ';filter:drop-shadow(0 2px 8px ' + color + '66);"></i>';
    parent.appendChild(fb);
}
function causeThumbFallback(img, color) {
    img.style.display = 'none';
    if (img.nextElementSibling && img.nextElementSibling.classList.contains('cause-thumb-fallback')) return;
    var fb = document.createElement('div');
    fb.className = 'cause-thumb-fallback';
    fb.style.cssText = 'width:54px;height:40px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;background:linear-gradient(135deg,' + color + '18,' + color + '38);';
    fb.innerHTML = '<i class="bi bi-heart-fill" style="font-size:1.3rem;color:' + color + ';"></i>';
    img.insertAdjacentElement('afterend', fb);
}
</script>

<!-- Main content container -->
<div class="container mb-5">
