<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration | École Eden</title>

    <!-- Bootstrap 5 (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
            background: #1a2a3a; /* Bleu nuit profond */
            color: #e2e8f0;
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Arrière-plan avec effet brumeux et dégradé sombre */
        .bg-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: 
                radial-gradient(circle at 20% 30%, rgba(56, 189, 248, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(251, 146, 60, 0.1) 0%, transparent 50%),
                linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            z-index: -1;
        }

        .layout { 
            display: flex; 
            min-height: 100vh;
            padding: 20px;
            gap: 20px;
        }

        /* ── Panneau de verre (Glassmorphism) ── */
        .glass-panel {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 40px;
            padding: 30px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        /* ── Sidebar ── */
        .sidebar {
            width: 280px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 8px;
            padding-left: 10px;
        }

        .brand-logo {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .brand-logo svg { width: 32px; height: 32px; fill: #fb923c; }

        .brand {
            font-size: 18px;
            font-weight: 600;
            letter-spacing: -0.3px;
            color: #ffffff;
        }

        .subtitle {
            color: #94a3b8;
            font-size: 11px;
            margin-left: 58px;
            margin-bottom: 40px;
            font-weight: 400;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .menu-title {
            color: #64748b;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            margin: 24px 10px 10px;
            font-weight: 600;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 4px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 16px;
            font-size: 14px;
            font-weight: 400;
            transition: all 0.2s ease;
        }

        .menu a svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
            flex-shrink: 0;
            opacity: 0.7;
        }

        .menu a.active,
        .menu a:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
        }

        .menu a.active svg,
        .menu a:hover svg { opacity: 1; }

        /* Bouton déconnexion */
        .logout-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-top: auto;
            color: #f87171;
            text-decoration: none;
            border-radius: 16px;
            font-size: 14px;
            font-weight: 500;
            background: rgba(248, 113, 113, 0.1);
            border: 1px solid rgba(248, 113, 113, 0.2);
            transition: all 0.2s ease;
            cursor: pointer;
            width: 100%;
        }

        .logout-btn:hover {
            background: rgba(248, 113, 113, 0.2);
            color: #fca5a5;
        }

        .logout-btn svg { width: 18px; height: 18px; stroke: currentColor; flex-shrink: 0; }

        /* ── Main Content ── */
        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0 30px;
        }

        .topbar h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 300;
            letter-spacing: -0.5px;
            color: #ffffff;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .bell-btn {
            position: relative;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .bell-btn:hover { background: rgba(255, 255, 255, 0.15); }

        .bell-btn svg { width: 20px; height: 20px; stroke: #ffffff; }

        .bell-dot {
            position: absolute;
            top: 11px;
            right: 12px;
            width: 8px;
            height: 8px;
            background: #fb923c;
            border-radius: 50%;
            border: 2px solid #1e293b;
        }

        .admin-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: linear-gradient(135deg, #fb923c, #f97316);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        /* ── Zone d'accueil (Hero) ── */
        .welcome {
            padding: 50px 40px;
            border-radius: 40px;
            color: #ffffff;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 30px;
            position: relative;
            overflow: hidden;
        }

        .welcome::before {
            content: "";
            position: absolute;
            top: -50%;
            left: -20%;
            width: 70%;
            height: 200%;
            background: radial-gradient(circle, rgba(251, 146, 60, 0.08) 0%, transparent 70%);
            pointer-events: none;
        }

        .welcome-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: rgba(251, 146, 60, 0.15);
            border: 1px solid rgba(251, 146, 60, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .welcome-icon svg { width: 40px; height: 40px; stroke: #fb923c; }

        .welcome-text h2 {
            margin: 0 0 10px;
            font-size: 32px;
            font-weight: 300;
            letter-spacing: -0.8px;
            line-height: 1.1;
        }

        .welcome-text p {
            margin: 0;
            line-height: 1.6;
            color: #94a3b8;
            font-size: 15px;
            max-width: 600px;
        }

        .section-title {
            margin: 0 0 20px;
            font-size: 20px;
            font-weight: 400;
            letter-spacing: -0.3px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #ffffff;
        }

        .section-title::before {
            content: "";
            width: 4px;
            height: 22px;
            background: #fb923c;
            border-radius: 4px;
        }

        /* ── Cards ── */
        .cards {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 24px;
            padding: 24px;
            transition: transform 0.2s ease, border-color 0.2s ease;
        }

        .card:hover {
            transform: translateY(-4px);
            border-color: rgba(251, 146, 60, 0.3);
        }

        .card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .card-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .card-icon svg { width: 24px; height: 24px; stroke: #fb923c; }

        .card-label {
            color: #94a3b8;
            font-size: 13px;
            font-weight: 400;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .card-number {
            font-size: 38px;
            font-weight: 300;
            margin: 0 0 10px;
            letter-spacing: -1px;
            color: #ffffff;
        }

        .card-note {
            color: #64748b;
            font-size: 12px;
            line-height: 1.5;
            margin-bottom: 12px;
        }

        .card-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #fb923c;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            transition: gap 0.2s ease;
        }

        .card-link svg { width: 14px; height: 14px; stroke: currentColor; }
        .card-link:hover { gap: 10px; }

        /* ── Actions rapides (Boutons noirs de l'image) ── */
        .quick-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .action {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 22px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 16px;
            text-decoration: none;
            color: #ffffff;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .action svg { width: 18px; height: 18px; stroke: #fb923c; }

        .action .arrow {
            width: 14px;
            height: 14px;
            opacity: 0.5;
            transition: transform 0.2s ease;
        }

        .action:hover {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(251, 146, 60, 0.4);
        }

        .action:hover .arrow { transform: translateX(4px); opacity: 1; }

        /* ── Responsive ── */
        @media (max-width: 1200px) {
            .cards { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 900px) {
            .layout { flex-direction: column; padding: 15px; }
            .sidebar { width: 100%; }
            .welcome { flex-direction: column; text-align: center; padding: 30px 20px; }
            .welcome-text h2 { font-size: 26px; }
        }

        @media (max-width: 600px) {
            .cards { grid-template-columns: 1fr; }
            .sidebar { padding: 20px; }
            .menu { display: flex; flex-wrap: wrap; gap: 6px; }
            .menu-title { display: none; }
            .menu a { padding: 8px 12px; font-size: 12px; }
            .menu a svg { width: 14px; height: 14px; }
            .logout-btn { margin-top: 15px; width: auto; }
            .topbar h1 { font-size: 20px; }
            .welcome-text h2 { font-size: 22px; }
            .card-number { font-size: 30px; }
        }
    </style>
</head>
<body>
    <!-- Arrière-plan sombre avec effet brumeux -->
    <div class="bg-overlay"></div>

    <div class="layout">
        <!-- Sidebar en verre -->
        <aside class="sidebar glass-panel">
            <div class="brand-wrap">
                <div class="brand-logo">
                    <!-- Icône feuille orange (style WoodNest) -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/>
                    </svg>
                </div>
                <div class="brand">École Eden</div>
            </div>
            <div class="subtitle">Espace d'administration</div>

            <nav class="menu">
                <div class="menu-title">Principal</div>
                <a href="/admin" class="active">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="9"/>
                        <rect x="14" y="3" width="7" height="5"/>
                        <rect x="14" y="12" width="7" height="9"/>
                        <rect x="3" y="16" width="7" height="5"/>
                    </svg>
                    Tableau de bord
                </a>
                <a href="/admin/eleves">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                    Gestion des élèves
                </a>

                <div class="menu-title">Scolarité</div>
                <a href="/admin/classes">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                        <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                    </svg>
                    Gestion des classes
                </a>

                <a href="/admin/notes">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    Gestion des notes
                </a>

                <a href="/admin/bulletins">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="16" y1="13" x2="8" y2="13"/>
                        <line x1="16" y1="17" x2="8" y2="17"/>
                    </svg>
                    Bulletins scolaires
                </a>

                <a href="/admin/annonces">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m3 11 18-5v12L3 14v-3z"/>
                        <path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>
                    </svg>
                    Annonces
                </a>

                <div class="menu-title">Familles</div>
                <a href="/admin/parents">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                    Gestion des parents
                </a>
                <a href="/admin/parents/associer">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/>
                        <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>
                    </svg>
                    Associer parents ↔ élèves
                </a>

                <div class="menu-title">Communication</div>
                <a href="/admin/messages">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                    </svg>
                    Messagerie
                </a>

                <!-- Bouton déconnexion -->
                <a href="/admin/logout" class="logout-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    Se déconnecter
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main glass-panel">
            <header class="topbar">
                <h1>Tableau de bord</h1>
                <div class="topbar-right">
                    <div class="bell-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
                            <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
                        </svg>
                        <span class="bell-dot"></span>
                    </div>
                    <div class="admin-avatar">AD</div>
                </div>
            </header>

            <div class="content">
                <section class="welcome">
                    <div class="welcome-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                        </svg>
                    </div>
                    <div class="welcome-text">
                        <h2>Bienvenue dans votre espace d'administration</h2>
                        <p>
                            Gérez les élèves, les classes, les bulletins et les
                            informations destinées aux parents depuis cet espace.
                        </p>
                    </div>
                </section>

                <h2 class="section-title">Vue d'ensemble</h2>

                <section class="cards">
                    <div class="card">
                        <div class="card-top">
                            <div class="card-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                    <circle cx="9" cy="7" r="4"/>
                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                </svg>
                            </div>
                        </div>
                        <div class="card-label">Élèves inscrits</div>
                        <div class="card-number">{{ $totalEleves }}</div>
                        <div class="card-note">Élèves enregistrés dans la base de données.</div>
                    </div>

                    <div class="card">
                        <div class="card-top">
                            <div class="card-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                                    <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                                </svg>
                            </div>
                        </div>
                        <div class="card-label">Classes</div>
                        <div class="card-number">—</div>
                        <div class="card-note">Données à charger depuis la base de données.</div>
                    </div>

                    <div class="card">
                        <div class="card-top">
                            <div class="card-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                    <circle cx="12" cy="7" r="4"/>
                                </svg>
                            </div>
                        </div>
                        <div class="card-label">Parents enregistrés</div>
                        <div class="card-number">{{ $totalParents }}</div>
                        <div class="card-note">Parents enregistrés dans la base de données.</div>
                        <a href="/admin/parents/associer" class="card-link">
                            Associer aux élèves
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"/>
                                <polyline points="12 5 19 12 12 19"/>
                            </svg>
                        </a>
                    </div>

                    <div class="card">
                        <div class="card-top">
                            <div class="card-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="card-label">Notes enregistrées</div>
                        <div class="card-number">{{ $totalNotes ?? '—' }}</div>
                        <div class="card-note">Notes saisies dans la base de données.</div>
                        <a href="/admin/notes" class="card-link">
                            Gérer les notes
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"/>
                                <polyline points="12 5 19 12 12 19"/>
                            </svg>
                        </a>
                    </div>
                </section>

                <h2 class="section-title">Actions rapides</h2>

                <div class="quick-actions">
                    <a class="action" href="/admin/eleves">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                        Gérer les élèves
                        <svg class="arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </a>

                    <a class="action" href="/admin/parents">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                        Gérer les parents
                        <svg class="arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </a>

                    <a class="action" href="/admin/parents/associer">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/>
                            <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>
                        </svg>
                        Associer parents ↔ élèves
                        <svg class="arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </a>

                    <a class="action" href="/admin/notes">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                        Gérer les notes
                        <svg class="arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </a>

                    <a class="action" href="/admin/bulletins">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14 2 14 8 20 8"/>
                            <line x1="16" y1="13" x2="8" y2="13"/>
                            <line x1="16" y1="17" x2="8" y2="17"/>
                        </svg>
                        Gérer les bulletins
                        <svg class="arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </a>

                    <a class="action" href="/admin/annonces">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m3 11 18-5v12L3 14v-3z"/>
                            <path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>
                        </svg>
                        Publier une annonce
                        <svg class="arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </a>
                </div>
            </div>
        </main>
    </div>

    <!-- Bootstrap JS (CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>