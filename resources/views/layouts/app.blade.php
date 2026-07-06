<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>SIGSAR — @yield('title', 'Tableau de bord')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"/>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>

    <style>
       :root {
    --sidebar-width: 250px;
    --primary:       #1e88e5;
    --primary-dark:  #1a237e;
    --primary-light: #e3f2fd;
    --primary-mid:   #42a5f5;
    --success:       #22c55e;
    --warning:       #f59e0b;
    --danger:        #ef4444;
    --glass-bg:      rgba(255, 255, 255, 0.70);
    --glass-border:  rgba(255, 255, 255, 0.92);
    --glass-shadow:  0 8px 32px rgba(30, 136, 229, 0.12);
    --body-bg:       #e8f1fb;
    --text-main:     #1a237e;
    --text-muted:    #546e7a;
    --sidebar-bg:    rgba(255, 255, 255, 0.82);
}
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
    font-family: 'Inter', sans-serif;
    background: var(--body-bg);
    background-image:
    radial-gradient(ellipse 80% 50% at 0% 0%,    rgba(30,136,229,0.15) 0%, transparent 60%),
    radial-gradient(ellipse 60% 50% at 100% 100%, rgba(26,35,126,0.10) 0%, transparent 55%),
    radial-gradient(ellipse 50% 40% at 50% 100%,  rgba(66,165,245,0.08) 0%, transparent 50%);
    min-height: 100vh;
    color: var(--text-main);
}

        /* ── Sidebar ── */
.sidebar {
    position: fixed;
    top: 0; left: 0;
    width: var(--sidebar-width);
    height: 100vh;
    background: linear-gradient(180deg, #1a237e 0%, #1565c0 60%, #1e88e5 100%);
    border-right: none;
    box-shadow: 4px 0 24px rgba(26,35,126,0.25);
    display: flex;
    flex-direction: column;
    padding: 0;
    z-index: 100;
    overflow-y: auto;
}

.sidebar-logo {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 22px 20px;
    border-bottom: 1px solid rgba(255,255,255,0.12);
    background: rgba(0,0,0,0.15);
}
.sidebar-logo .logo-icon {
    width: 38px; height: 38px;
    background: white;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.20);
}
.sidebar-logo .logo-text {
    font-weight: 700;
    font-size: 16px;
    color: white;
    line-height: 1.2;
}
.sidebar-logo .logo-sub {
    font-size: 10px;
    color: rgba(255,255,255,0.65);
    font-weight: 400;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.nav-section {
    padding: 16px 12px 4px;
}
.nav-section-label {
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: rgba(255,255,255,0.50);
    font-weight: 600;
    padding: 0 8px;
    margin-bottom: 4px;
}

.nav-link-custom {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px 12px;
    border-radius: 10px;
    color: rgba(255,255,255,0.75);
    font-size: 13.5px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s ease;
    margin-bottom: 2px;
    border: 1px solid transparent;
}
.nav-link-custom:hover {
    background: rgba(255,255,255,0.12);
    color: white;
    border-color: rgba(255,255,255,0.15);
}
.nav-link-custom.active {
    background: rgba(255,255,255,0.20);
    color: white;
    border-color: rgba(255,255,255,0.25);
    font-weight: 600;
}
.nav-link-custom .nav-icon {
    font-size: 16px;
    width: 20px;
    text-align: center;
}
.nav-badge {
    margin-left: auto;
    background: #ef4444;
    color: white;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    padding: 2px 7px;
}

.sidebar-footer {
    margin-top: auto;
    padding: 16px 12px;
    border-top: 1px solid rgba(255,255,255,0.12);
}
.user-card {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 10px;
    background: rgba(255,255,255,0.10);
    border: 1px solid rgba(255,255,255,0.15);
    cursor: pointer;
    transition: all 0.2s;
}
.user-card:hover {
    background: rgba(255,255,255,0.18);
}
.user-avatar {
    width: 34px; height: 34px; border-radius: 50%;
    background: white;
    display: flex; align-items: center; justify-content: center;
    color: #1a237e;
    font-size: 13px; font-weight: 700;
    flex-shrink: 0;
}
.user-name  {
    font-size: 12.5px;
    font-weight: 600;
    color: white;
}
.user-role  {
    font-size: 10.5px;
    color: rgba(255,255,255,0.60);
}

        /* ── Main ── */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            padding: 28px 32px;
        }

        /* ── Topbar ── */
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
        }
        .page-title {
            font-size: 22px;
            font-weight: 700;
            color: var(--text-main);
        }
        .page-subtitle {
            font-size: 13px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* ── Glass Cards ── */
        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--glass-border);
            border-radius: 16px;
            box-shadow: var(--glass-shadow);
            padding: 22px;
        }

        /* ── KPI Cards ── */
        .kpi-card {
            background: var(--glass-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--glass-border);
            border-radius: 16px;
            box-shadow: var(--glass-shadow);
            padding: 20px;
            transition: transform 0.2s, box-shadow 0.2s;
            border-top: 3px solid var(--kpi-color, #1e88e5);
            position: relative;
            overflow: hidden;
        }
        .kpi-card:hover {
    box-shadow: 0 12px 40px rgba(30,136,229,0.15);
}
        .kpi-card::after {
            content: '';
            position: absolute;
            top: -20px; right: -20px;
            width: 80px; height: 80px;
            border-radius: 50%;
            background: var(--kpi-color, #1e88e5);
            opacity: 0.06;
        }
        .kpi-label { font-size: 12px; color: var(--text-muted); font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em; }
        .kpi-value { font-size: 32px; font-weight: 700; color: var(--text-main); line-height: 1.1; margin: 8px 0 4px; }
        .kpi-trend { font-size: 12px; color: var(--text-muted); }
        .kpi-icon  { font-size: 22px; }

        /* ── Buttons ── */
        .btn-glass {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(10px);
            color: var(--text-main);
            border-radius: 10px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-glass:hover {
            background: rgba(14,165,233,0.1);
            border-color: rgba(14,165,233,0.3);
            color: var(--primary);
        }
        .btn-primary-glass {
    background: linear-gradient(135deg, #1a237e, #1e88e5);
    box-shadow: 0 4px 14px rgba(30,136,229,0.35);
}
.btn-primary-glass:hover {
    box-shadow: 0 6px 20px rgba(30,136,229,0.50);
    color: white;

        }

        /* ── Tables ── */
        .glass-table {
            width: 100%;
            border-collapse: collapse;
        }
        .glass-table thead th {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: var(--text-muted);
            font-weight: 600;
            padding: 0 12px 12px 0;
            border-bottom: 1px solid rgba(14,165,233,0.15);
        }
        .glass-table tbody td {
            padding: 12px 12px 12px 0;
            font-size: 13.5px;
            border-bottom: 1px solid rgba(14,165,233,0.07);
            vertical-align: middle;
        }
        .glass-table tbody tr:last-child td { border-bottom: none; }
        .glass-table tbody tr:hover td { background: rgba(14,165,233,0.03); }

        /* ── Badges ── */
        .badge-disponible { background: #dcfce7; color: #16a34a; }
        .badge-affecte    { background: #e3f2fd; color: #1565c0; }
        .badge-en_panne   { background: #fef3c7; color: #d97706; }
        .badge-au_rebut   { background: #fee2e2; color: #dc2626; }
        .badge-en_cours   { background: #e3f2fd; color: #1565c0; }
        .badge-restitue   { background: #dcfce7; color: #16a34a; }
        /* ── Alerts ── */
        .alert-glass {
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 13.5px;
            border: 1px solid;
            backdrop-filter: blur(10px);
        }
        .alert-glass.success { background: rgba(34,197,94,0.1);  border-color: rgba(34,197,94,0.3);  color: #15803d; }
        .alert-glass.danger  { background: rgba(239,68,68,0.1);  border-color: rgba(239,68,68,0.3);  color: #b91c1c; }
        .alert-glass.warning { background: rgba(245,158,11,0.1); border-color: rgba(245,158,11,0.3); color: #92400e; }

        /* ── Forms ── */
        .form-control-glass {
            background: rgba(255,255,255,0.7);
            border: 1px solid rgba(14,165,233,0.2);
            border-radius: 10px;
            padding: 9px 14px;
            font-size: 13.5px;
            color: var(--text-main);
            transition: all 0.2s;
            width: 100%;
        }
        .form-control-glass:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(30,136,229,0.12);

        }
        .form-label-glass {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 6px;
            display: block;
        }

        /* ── Scrollbar ── */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(14,165,233,0.2); border-radius: 3px; }
    </style>

    @stack('styles')
</head>
<body>

    <!-- Sidebar -->
    @include('components.sidebar')

    <!-- Main Content -->
    <div class="main-content">

        <!-- Topbar -->
        <div class="topbar">
            <div>
                <div class="page-title">@yield('page-title', 'Tableau de bord')</div>
                <div class="page-subtitle">@yield('page-subtitle', '')</div>
            </div>
            <div class="d-flex gap-2 align-items-center">
                @yield('topbar-actions')
            </div>
        </div>

        <!-- Flash messages -->
        @if(session('success'))
            <div class="alert-glass success mb-4">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert-glass danger mb-4">
                <i class="bi bi-x-circle me-2"></i>{{ session('error') }}
            </div>
        @endif

        <!-- Page content -->
        @yield('content')

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>