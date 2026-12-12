<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration | École Eden</title>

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
            color: #e2e8f0;
            background: #1a2a3a;
            overflow-x: hidden;
        }

        .bg-overlay {
            position: fixed;
            inset: 0;
            z-index: -1;
            background:
                radial-gradient(circle at 15% 20%, rgba(56, 189, 248, 0.13), transparent 40%),
                radial-gradient(circle at 85% 75%, rgba(251, 146, 60, 0.13), transparent 40%),
                linear-gradient(135deg, #0f172a, #1e293b);
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .glass-panel {
            background: rgba(15, 23, 42, 0.68);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.09);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.4);
        }

        /* ═══════════════════════════════════════════
           MENU LATÉRAL FIXE
           ═══════════════════════════════════════════ */
        .sidebar {
            width: 280px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            padding: 25px 20px;
            z-index: 1000;
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 0 30px 30px 0;
            overflow: hidden;
        }

        /* Scrollbar personnalisée pour la sidebar */
        .sidebar-body {
            flex: 1;
            overflow-y: auto;
            padding-right: 4px;
        }

        .sidebar-body::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-body::-webkit-scrollbar-thumb {
            background: rgba(251, 146, 60, 0.3);
            border-radius: 4px;
        }

        .sidebar-body::-webkit-scrollbar-thumb:hover {
            background: rgba(251, 146, 60, 0.5);
        }

        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 8px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            flex-shrink: 0;
        }

        .brand-logo {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            background: rgba(251, 146, 60, 0.14);
            border: 1px solid rgba(251, 146, 60, 0.25);
            border-radius: 50%;
            flex-shrink: 0;
        }

        .brand-logo svg { width: 25px; fill: var(--orange); }

        .brand {
            color: white;
            font-size: 19px;
            font-weight: 600;
            letter-spacing: -0.3px;
        }

        .subtitle {
            margin: 12px 0 8px 10px;
            color: var(--muted);
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }

        .menu-title {
            margin: 22px 10px 9px;
            color: #64748b;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.3px;
            text-transform: uppercase;
        }

        .menu-title:first-child {
            margin-top: 8px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 13px;
            margin-bottom: 4px;
            border-radius: 13px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: 0.2s ease;
        }

        .menu a svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            stroke: currentColor;
            opacity: 0.8;
        }

        .menu a:hover,
        .menu a.active {
            color: white;
            background: rgba(251, 146, 60, 0.13);
            border: 1px solid rgba(251, 146, 60, 0.16);
        }

        .menu a:hover svg,
        .menu a.active svg {
            color: var(--orange);
            opacity: 1;
        }

        /* Bouton déconnexion — Orange/Blanc uniquement */
        .logout-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            margin-top: 20px;
            padding: 12px 14px;
            border-radius: 13px;
            color: var(--orange);
            background: rgba(251, 146, 60, 0.1);
            border: 1px solid rgba(251, 146, 60, 0.2);
            text-align: left;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s ease;
            cursor: pointer;
            flex-shrink: 0;
        }

        .logout-btn svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
        }

        .logout-btn:hover {
            background: rgba(251, 146, 60, 0.2);
        }

        /* ═══════════════════════════════════════════
           CONTENU PRINCIPAL
           ═══════════════════════════════════════════ */
        .main {
            flex: 1;
            min-width: 0;
            margin-left: 280px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 28px;
        }

        .topbar h1 {
            margin: 0;
            color: white;
            font-size: 23px;
            font-weight: 450;
        }

        .topbar p {
            margin: 5px 0 0;
            color: var(--muted);
            font-size: 12px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .admin-avatar {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            color: white;
            background: linear-gradient(135deg, var(--orange), var(--orange-dark));
            font-weight: 800;
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        /* ACCUEIL */
        .welcome {
            position: relative;
            display: flex;
            align-items: center;
            gap: 25px;
            padding: 35px;
            margin-bottom: 32px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 26px;
            background:
                radial-gradient(circle at 85% 20%, rgba(251, 146, 60, 0.13), transparent 38%),
                rgba(255, 255, 255, 0.045);
        }

        .welcome-icon {
            width: 68px;
            height: 68px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 20px;
            color: var(--orange);
            background: rgba(251, 146, 60, 0.13);
            border: 1px solid rgba(251, 146, 60, 0.25);
        }

        .welcome-icon svg {
            width: 35px;
            height: 35px;
            stroke: currentColor;
        }

        .welcome-text h2 {
            margin: 0 0 9px;
            color: white;
            font-size: 26px;
            font-weight: 450;
        }

        .welcome-text p {
            max-width: 650px;
            margin: 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 11px;
            margin: 0 0 18px;
            color: white;
            font-size: 17px;
            font-weight: 550;
        }

        .section-title::before {
            content: "";
            width: 4px;
            height: 21px;
            border-radius: 5px;
            background: var(--orange);
        }

        /* STATISTIQUES */
        .cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 32px;
        }

        .card {
            min-width: 0;
            padding: 21px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 21px;
            color: white;
            background: rgba(15, 23, 42, 0.72);
            transition: 0.2s ease;
        }

        .card:hover {
            transform: translateY(-3px);
            border-color: rgba(251, 146, 60, 0.35);
            background: rgba(15, 23, 42, 0.9);
        }

        .card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 17px;
        }

        .card-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: rgba(251, 146, 60, 0.1);
            border: 1px solid rgba(251, 146, 60, 0.18);
        }

        .card-icon svg {
            width: 22px;
            height: 22px;
            stroke: var(--orange);
        }

        .card-label {
            color: var(--muted);
            font-size: 11px;
            font-weight: 650;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .card-number {
            margin: 8px 0;
            color: white;
            font-size: 35px;
            font-weight: 350;
        }

        .card-note {
            min-height: 34px;
            margin-bottom: 12px;
            color: #8492a8;
            font-size: 11px;
            line-height: 1.6;
        }

        .card-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--orange);
            font-size: 12px;
            text-decoration: none;
            font-weight: 650;
        }

        .card-link svg {
            width: 15px;
            height: 15px;
            stroke: currentColor;
        }

        .card-link:hover { color: #fdba74; }

        .class-badge {
            display: inline-block;
            margin: 2px 3px 2px 0;
            padding: 4px 8px;
            border: 1px solid rgba(251, 146, 60, 0.2);
            border-radius: 20px;
            color: var(--orange);
            background: rgba(251, 146, 60, 0.1);
            font-size: 10px;
        }

        /* ACTIONS RAPIDES */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .action {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
            padding: 16px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            color: white;
            background: rgba(255, 255, 255, 0.045);
            text-decoration: none;
            font-size: 12px;
            transition: 0.2s ease;
        }

        .action > svg:first-child {
            width: 19px;
            height: 19px;
            flex-shrink: 0;
            stroke: var(--orange);
        }

        .action .arrow {
            width: 14px;
            height: 14px;
            margin-left: auto;
            flex-shrink: 0;
            stroke: var(--orange);
        }

        .action:hover {
            color: white;
            background: rgba(251, 146, 60, 0.1);
            border-color: rgba(251, 146, 60, 0.3);
        }

        /* ═══════════════════════════════════════════
           RESPONSIVE
           ═══════════════════════════════════════════ */
        @media (max-width: 1100px) {
            .cards { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .quick-actions { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 900px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                border-radius: 0 0 30px 30px;
                border-right: none;
                border-bottom: 1px solid rgba(255, 255, 255, 0.08);
                padding: 20px;
            }

            .sidebar-body {
                max-height: none;
                overflow-y: visible;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .menu {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
            }

            .menu-title { width: 100%; margin-top: 14px; }
            .menu a { padding: 9px 11px; font-size: 12px; }
            .logout-btn { width: auto; margin-top: 12px; }
        }

        @media (max-width: 550px) {
            .cards, .quick-actions { grid-template-columns: 1fr; }
            .main { padding: 16px; }
            .welcome { flex-direction: column; align-items: flex-start; padding: 23px; }
            .welcome-text h2 { font-size: 21px; }
            .topbar h1 { font-size: 19px; }
            .card-number { font-size: 30px; }
        }
    </style>
</head>

<body>
<div class="bg-overlay"></div>

@php
    $totalEnseignants = \App\Models\User::where('role', 'teacher')->count();
@endphp

<div class="layout">

    <!-- ═══════════════════════════════════════════
         MENU LATÉRAL FIXE
         ═══════════════════════════════════════════ -->
    <aside class="sidebar">

        <!-- En-tête fixe -->
        <div class="brand-wrap">
            <div class="brand-logo">
                <svg viewBox="0 0 24 24">
                    <path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/>
                </svg>
            </div>
            <div class="brand">École Eden</div>
        </div>

        <div class="subtitle">Espace d'administration</div>

        <!-- Corps scrollable -->
        <div class="sidebar-body">

            <nav class="menu">

                <div class="menu-title">Principal</div>

                <a href="/admin" class="active">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="9"/>
                        <rect x="14" y="3" width="7" height="5"/>
                        <rect x="14" y="12" width="7" height="9"/>
                        <rect x="3" y="16" width="7" height="5"/>
                    </svg>
                    Tableau de bord
                </a>

                <a href="/admin/eleves">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                    Gestion des élèves
                </a>

                <div class="menu-title">Scolarité</div>

                <a href="/admin/classes">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                        <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                    </svg>
                    Gestion des classes
                </a>

                <a href="{{ route('admin.teachers.index') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="10" cy="7" r="4"/>
                        <path d="M20 8v6M23 11h-6"/>
                    </svg>
                    Gestion des enseignants
                </a>

                <a href="/admin/notes">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    Gestion des notes
                </a>

                <a href="/admin/bulletins">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="16" y1="13" x2="8" y2="13"/>
                        <line x1="16" y1="17" x2="8" y2="17"/>
                    </svg>
                    Bulletins scolaires
                </a>

                <a href="/admin/annonces">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="m3 11 18-5v12L3 14v-3z"/>
                        <path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>
                    </svg>
                    Annonces
                </a>

                <div class="menu-title">Familles</div>

                <a href="/admin/parents">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                    Gestion des parents
                </a>

                <a href="/admin/parents/associer">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/>
                        <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>
                    </svg>
                    Associer parents ↔ élèves
                </a>

                <div class="menu-title">Communication</div>

                <a href="/admin/messages">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                    </svg>
                    Messagerie
                </a>

            </nav>

        </div>

        <!-- Bouton déconnexion (toujours visible en bas) -->
        <form method="POST" action="/admin/logout">
            @csrf
            <button type="submit" class="logout-btn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                Se déconnecter
            </button>
        </form>

    </aside>

    <!-- ═══════════════════════════════════════════
         CONTENU PRINCIPAL
         ═══════════════════════════════════════════ -->
    <main class="main">

        <header class="topbar">
            <div>
                <h1>Tableau de bord</h1>
                <p>Vue générale de votre établissement</p>
            </div>

            <div class="topbar-right">
                <div class="admin-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'AD', 0, 2)) }}
                </div>
            </div>
        </header>

        <!-- ACCUEIL -->
        <section class="welcome">

            <div class="welcome-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                    <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                </svg>
            </div>

            <div class="welcome-text">
                <h2>Bienvenue dans votre espace d'administration</h2>
                <p>
                    Gérez les élèves, les enseignants, les classes, les notes,
                    les bulletins et les informations destinées aux familles
                    depuis un seul espace.
                </p>
            </div>

        </section>

        <h2 class="section-title">Vue d'ensemble</h2>

        <!-- CARTES STATISTIQUES -->
        <section class="cards">

            <!-- ÉLÈVES -->
            <div class="card">
                <div class="card-top">
                    <div class="card-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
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
                <a href="/admin/eleves" class="card-link">
                    Voir les élèves
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="5" y1="12" x2="19" y2="12"/>
                        <polyline points="12 5 19 12 12 19"/>
                    </svg>
                </a>
            </div>

            <!-- CLASSES -->
            <div class="card">
                <div class="card-top">
                    <div class="card-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                        </svg>
                    </div>
                </div>
                <div class="card-label">Classes enregistrées</div>
                <div class="card-number">{{ $totalClasses }}</div>
                <div class="card-note">
                    @forelse($classes as $classe)
                        <span class="class-badge">{{ $classe->name }}</span>
                    @empty
                        Aucune classe enregistrée.
                    @endforelse
                </div>
                <a href="{{ route('admin.classes.index') }}" class="card-link">
                    Voir les classes
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="5" y1="12" x2="19" y2="12"/>
                        <polyline points="12 5 19 12 12 19"/>
                    </svg>
                </a>
            </div>

            <!-- ENSEIGNANTS -->
            <div class="card">
                <div class="card-top">
                    <div class="card-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="10" cy="7" r="4"/>
                            <path d="M20 8v6M23 11h-6"/>
                        </svg>
                    </div>
                </div>
                <div class="card-label">Enseignants enregistrés</div>
                <div class="card-number">{{ $totalEnseignants }}</div>
                <div class="card-note">Comptes enseignants créés dans l'établissement.</div>
                <a href="{{ route('admin.teachers.index') }}" class="card-link">
                    Gérer les enseignants
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="5" y1="12" x2="19" y2="12"/>
                        <polyline points="12 5 19 12 12 19"/>
                    </svg>
                </a>
            </div>

            <!-- PARENTS -->
            <div class="card">
                <div class="card-top">
                    <div class="card-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                    </div>
                </div>
                <div class="card-label">Parents enregistrés</div>
                <div class="card-number">{{ $totalParents }}</div>
                <div class="card-note">Parents enregistrés dans la base de données.</div>
                <a href="/admin/parents" class="card-link">
                    Gérer les parents
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="5" y1="12" x2="19" y2="12"/>
                        <polyline points="12 5 19 12 12 19"/>
                    </svg>
                </a>
            </div>

            <!-- NOTES -->
            <div class="card">
                <div class="card-top">
                    <div class="card-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                    </div>
                </div>
                <div class="card-label">Notes enregistrées</div>
                <div class="card-number">{{ $totalNotes }}</div>
                <div class="card-note">Nombre réel de notes présentes dans la base.</div>
                <a href="/admin/notes" class="card-link">
                    Gérer les notes
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="5" y1="12" x2="19" y2="12"/>
                        <polyline points="12 5 19 12 12 19"/>
                    </svg>
                </a>
            </div>

        </section>

        <!-- ACTIONS RAPIDES -->
        <h2 class="section-title">Actions rapides</h2>

        <section class="quick-actions">

            <a class="action" href="/admin/eleves">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                </svg>
                Gérer les élèves
                <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>

            <a class="action" href="/admin/classes">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                </svg>
                Gérer les classes
                <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>

            <a class="action" href="{{ route('admin.teachers.index') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="10" cy="7" r="4"/>
                    <path d="M20 8v6M23 11h-6"/>
                </svg>
                Gérer les enseignants
                <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>

            <a class="action" href="/admin/parents">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
                Gérer les parents
                <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>

            <a class="action" href="/admin/parents/associer">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07"/>
                    <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07"/>
                </svg>
                Associer parents et élèves
                <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>

            <a class="action" href="/admin/notes">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
                Gérer les notes
                <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>

            <a class="action" href="/admin/bulletins">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <path d="M14 2v6h6"/>
                </svg>
                Gérer les bulletins
                <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>

            <a class="action" href="/admin/annonces">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="m3 11 18-5v12L3 14v-3z"/>
                    <path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>
                </svg>
                Publier une annonce
                <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>

            <a class="action" href="/admin/messages">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                </svg>
                Ouvrir la messagerie
                <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>

        </section>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>