<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace enseignant - École Eden</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        :root {
            --orange: #fb923c;
            --orange-dark: #f97316;
            --navy: #0f172a;
            --muted: #94a3b8;
            --white: #ffffff;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
            background: #1a2a3a;
            color: #e2e8f0;
            overflow-x: hidden;
        }

        /* Arrière-plan brumeux */
        .bg-overlay {
            position: fixed;
            inset: 0;
            z-index: -1;
            background:
                radial-gradient(circle at 15% 20%, rgba(56, 189, 248, 0.13), transparent 40%),
                radial-gradient(circle at 85% 75%, rgba(251, 146, 60, 0.13), transparent 40%),
                linear-gradient(135deg, #0f172a, #1e293b);
        }

        .eden-layout {
            min-height: 100vh;
        }

        /* ═══════════════════════════════════════════
           BARRE LATÉRALE (refaite)
           ═══════════════════════════════════════════ */
        .eden-sidebar {
            width: 280px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            flex-direction: column;
            z-index: 1000;
            overflow: hidden;
        }

        /* En-tête de la sidebar */
        .sidebar-header {
            padding: 24px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            flex-shrink: 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: rgba(251, 146, 60, 0.15);
            border: 1px solid rgba(251, 146, 60, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .brand-logo svg { width: 24px; height: 24px; fill: var(--orange); }

        .brand h2 {
            font-size: 17px;
            font-weight: 600;
            margin: 0;
            color: var(--white);
            letter-spacing: -0.3px;
        }

        .brand p {
            color: var(--muted);
            font-size: 11px;
            margin: 3px 0 0;
        }

        /* Corps de la sidebar (scrollable) */
        .sidebar-body {
            flex: 1;
            overflow-y: auto;
            padding: 18px 16px;
        }

        /* Scrollbar personnalisée */
        .sidebar-body::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-body::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
        }

        .sidebar-body::-webkit-scrollbar-thumb:hover {
            background: rgba(251, 146, 60, 0.3);
        }

        /* Titre de section */
        .menu-label {
            color: #64748b;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            margin: 20px 10px 10px;
        }

        .menu-label:first-child {
            margin-top: 0;
        }

        /* Liens de navigation */
        .nav-link-eden {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            margin-bottom: 3px;
            border-radius: 14px;
            color: #cbd5e1;
            font-size: 13.5px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s ease;
            position: relative;
        }

        .nav-link-eden svg {
            width: 19px;
            height: 19px;
            flex-shrink: 0;
            stroke: currentColor;
            opacity: 0.75;
            transition: opacity 0.2s ease;
        }

        .nav-link-eden:hover {
            background: rgba(251, 146, 60, 0.1);
            color: var(--orange);
        }

        .nav-link-eden:hover svg { opacity: 1; }

        .nav-link-eden.active {
            background: var(--orange);
            color: var(--navy);
            font-weight: 600;
        }

        .nav-link-eden.active svg {
            opacity: 1;
            stroke: var(--navy);
        }

        /* Lien désactivé (bientôt) */
        .nav-link-eden.disabled {
            color: #475569;
            cursor: not-allowed;
            opacity: 0.6;
        }

        .nav-link-eden.disabled:hover {
            background: transparent;
            color: #475569;
        }

        .coming-soon {
            margin-left: auto;
            font-size: 9px;
            color: var(--orange);
            font-weight: 600;
            background: rgba(251, 146, 60, 0.1);
            padding: 2px 8px;
            border-radius: 20px;
            border: 1px solid rgba(251, 146, 60, 0.2);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .nav-link-eden.disabled .coming-soon {
            color: #475569;
            background: rgba(255, 255, 255, 0.03);
            border-color: rgba(255, 255, 255, 0.05);
        }

        /* Pied de la sidebar (profil + déconnexion) */
        .sidebar-footer {
            flex-shrink: 0;
            padding: 18px 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(15, 23, 42, 0.5);
        }

        .teacher-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px;
            border-radius: 14px;
            margin-bottom: 10px;
        }

        .profile-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--orange), var(--orange-dark));
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 15px;
            flex-shrink: 0;
        }

        .profile-name {
            font-size: 13px;
            font-weight: 600;
            margin: 0;
            color: var(--white);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 150px;
        }

        .profile-role {
            color: var(--muted);
            font-size: 11px;
            margin: 2px 0 0;
        }

        .logout-btn {
            width: 100%;
            padding: 11px 14px;
            background: rgba(251, 146, 60, 0.1);
            color: var(--orange);
            border: 1px solid rgba(251, 146, 60, 0.2);
            border-radius: 14px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background 0.2s ease;
        }

        .logout-btn:hover {
            background: rgba(251, 146, 60, 0.2);
        }

        .logout-btn svg {
            width: 16px;
            height: 16px;
            stroke: currentColor;
        }

        /* ═══════════════════════════════════════════
           CONTENU PRINCIPAL
           ═══════════════════════════════════════════ */
        .eden-main {
            margin-left: 280px;
            padding: 35px;
            min-height: 100vh;
        }

        .welcome { margin-bottom: 30px; }

        .welcome h1 {
            font-size: 28px;
            font-weight: 300;
            letter-spacing: -0.6px;
            margin-bottom: 7px;
            color: var(--white);
        }

        .welcome p {
            color: var(--muted);
            font-size: 14px;
            margin: 0;
        }

        .section-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 18px;
            color: var(--white);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-title::before {
            content: "";
            width: 4px;
            height: 22px;
            background: var(--orange);
            border-radius: 4px;
        }

        /* Statistiques */
        .stat-card {
            background: var(--white);
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 24px;
            padding: 24px;
            height: 100%;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .stat-label {
            color: #64748b;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-number {
            font-size: 38px;
            font-weight: 300;
            letter-spacing: -1px;
            margin: 8px 0 10px;
            color: var(--navy);
        }

        .stat-note {
            color: #94a3b8;
            font-size: 12px;
        }

        /* Cartes des classes */
        .class-card {
            background: var(--white);
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 24px;
            padding: 24px;
            height: 100%;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease, border-color 0.2s ease;
        }

        .class-card:hover {
            border-color: rgba(251, 146, 60, 0.3);
            transform: translateY(-4px);
        }

        .class-icon {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: rgba(251, 146, 60, 0.15);
            border: 1px solid rgba(251, 146, 60, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }

        .class-icon svg {
            width: 26px;
            height: 26px;
            stroke: var(--orange);
        }

        .class-card h5 {
            font-size: 17px;
            font-weight: 600;
            color: var(--navy);
            margin: 0 0 8px;
        }

        .class-card .level {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .class-card .students {
            color: var(--navy);
            font-size: 14px;
            margin-bottom: 12px;
        }

        .class-card .students strong { font-weight: 700; }

        .class-badge {
            display: inline-block;
            background: rgba(251, 146, 60, 0.1);
            color: #c2410c;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 600;
            border: 1px solid rgba(251, 146, 60, 0.2);
        }

        /* État vide */
        .eden-empty {
            background: var(--white);
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 24px;
            padding: 40px 20px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .eden-empty-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: rgba(251, 146, 60, 0.1);
            border: 1px solid rgba(251, 146, 60, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }

        .eden-empty-icon svg {
            width: 36px;
            height: 36px;
            stroke: var(--orange);
        }

        .eden-empty strong {
            display: block;
            margin-bottom: 8px;
            color: var(--navy);
            font-size: 16px;
        }

        .eden-empty p {
            color: #64748b;
            font-size: 13px;
            margin: 0;
        }

        footer {
            color: var(--muted);
            font-size: 11px;
            padding: 30px 0 10px;
            text-align: center;
        }

        /* ═══════════════════════════════════════════
           RESPONSIVE
           ═══════════════════════════════════════════ */
        @media (max-width: 900px) {
            .eden-sidebar {
                position: relative;
                width: 100%;
                height: auto;
                border-right: none;
                border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            }

            .sidebar-header {
                padding: 18px 16px;
            }

            .sidebar-body {
                padding: 12px 16px;
                max-height: none;
            }

            .sidebar-body::-webkit-scrollbar { display: none; }

            .nav-link-eden {
                padding: 10px 12px;
                font-size: 12.5px;
            }

            .sidebar-footer {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 14px 16px;
            }

            .teacher-profile {
                margin: 0;
                flex: 1;
            }

            .logout-btn {
                width: auto;
                padding: 10px 16px;
            }

            .eden-main {
                margin-left: 0;
                padding: 25px 16px;
            }
        }

        @media (max-width: 500px) {
            .welcome h1 { font-size: 22px; }
            .stat-number { font-size: 28px; }
            .coming-soon { display: none; }
        }
    </style>
</head>

<body>
    <!-- Arrière-plan brumeux -->
    <div class="bg-overlay"></div>

    <div class="eden-layout">

        <!-- ═══════════════════════════════════════════
             BARRE LATÉRALE (refaite)
             ═══════════════════════════════════════════ -->
        <aside class="eden-sidebar">

            <!-- En-tête : logo + nom -->
            <div class="sidebar-header">
                <div class="brand">
                    <div class="brand-logo">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/>
                        </svg>
                    </div>
                    <div>
                        <h2>École Eden</h2>
                        <p>Espace enseignant</p>
                    </div>
                </div>
            </div>

            <!-- Corps scrollable -->
            <div class="sidebar-body">

                <div class="menu-label">Menu principal</div>

                <a href="{{ route('teacher.dashboard') }}" class="nav-link-eden active">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="9"/>
                        <rect x="14" y="3" width="7" height="5"/>
                        <rect x="14" y="12" width="7" height="9"/>
                        <rect x="3" y="16" width="7" height="5"/>
                    </svg>
                    Tableau de bord
                </a>

                <a href="#classes" class="nav-link-eden">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                        <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                    </svg>
                    Mes classes
                </a>

                <span class="nav-link-eden disabled">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                    Mes élèves
                    <span class="coming-soon">Bientôt</span>
                </span>

                <a href="{{ route('teacher.notes.index') }}" class="nav-link-eden">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    Gestion des notes
                </a>

                <span class="nav-link-eden disabled">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                    </svg>
                    Résultats
                    <span class="coming-soon">Bientôt</span>
                </span>

                <span class="nav-link-eden disabled">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="16" y1="13" x2="8" y2="13"/>
                        <line x1="16" y1="17" x2="8" y2="17"/>
                    </svg>
                    Bulletins
                    <span class="coming-soon">Bientôt</span>
                </span>

                <span class="nav-link-eden disabled">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    Emploi du temps
                    <span class="coming-soon">Bientôt</span>
                </span>

                <span class="nav-link-eden disabled">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m3 11 18-5v12L3 14v-3z"/>
                        <path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>
                    </svg>
                    Annonces
                    <span class="coming-soon">Bientôt</span>
                </span>

                <span class="nav-link-eden disabled">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                    </svg>
                    Messagerie
                    <span class="coming-soon">Bientôt</span>
                </span>

                <div class="menu-label">Mon compte</div>

                <span class="nav-link-eden disabled">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="3"/>
                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                    </svg>
                    Mon profil
                    <span class="coming-soon">Bientôt</span>
                </span>

            </div>

            <!-- Pied : profil + déconnexion -->
            <div class="sidebar-footer">

                <div class="teacher-profile">
                    <div class="profile-avatar">
                        {{ strtoupper(substr($teacher->name, 0, 1)) }}
                    </div>

                    <div>
                        <p class="profile-name">{{ $teacher->name }}</p>
                        <p class="profile-role">Enseignant</p>
                    </div>
                </div>

                <form action="{{ route('teacher.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                            <polyline points="16 17 21 12 16 7"/>
                            <line x1="21" y1="12" x2="9" y2="12"/>
                        </svg>
                        Déconnexion
                    </button>
                </form>

            </div>

        </aside>

        <!-- ═══════════════════════════════════════════
             CONTENU PRINCIPAL
             ═══════════════════════════════════════════ -->
        <main class="eden-main">

            <section class="welcome">
                <h1>Bonjour, {{ $teacher->name }}</h1>
                <p>Bienvenue dans votre espace enseignant.</p>
            </section>

            <!-- Statistiques -->
            <section class="row g-3 mb-5">

                <div class="col-md-6">
                    <div class="stat-card">
                        <div class="stat-label">Mes classes</div>
                        <div class="stat-number">{{ $classes->count() }}</div>
                        <div class="stat-note">Classes qui vous sont attribuées</div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="stat-card">
                        <div class="stat-label">Mes élèves</div>
                        <div class="stat-number">{{ $classes->sum('students_count') }}</div>
                        <div class="stat-note">Élèves inscrits dans vos classes</div>
                    </div>
                </div>

            </section>

            <!-- Mes classes -->
            <section class="mb-5" id="classes">

                <h4 class="section-title">Mes classes</h4>

                @if($classes->isEmpty())

                    <div class="eden-empty">
                        <div class="eden-empty-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                                <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                            </svg>
                        </div>
                        <strong>Aucune classe attribuée</strong>
                        <p>Aucune classe ne vous a encore été attribuée. Contactez l'administration.</p>
                    </div>

                @else

                    <div class="row g-3">

                        @foreach($classes as $class)

                            <div class="col-md-6 col-lg-4">
                                <div class="class-card">

                                    <div class="class-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                                            <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                                        </svg>
                                    </div>

                                    <h5>{{ $class->name }}</h5>

                                    <p class="level">Niveau : {{ $class->level }}</p>

                                    <p class="students">
                                        <strong>{{ $class->students_count }}</strong> élèves
                                    </p>

                                    <span class="class-badge">
                                        Année scolaire : {{ $class->school_year }}
                                    </span>

                                </div>
                            </div>

                        @endforeach

                    </div>

                @endif

            </section>

            <footer>
                © {{ date('Y') }} École Eden — Espace sécurisé des enseignants.
            </footer>

        </main>

    </div>

</body>
</html>