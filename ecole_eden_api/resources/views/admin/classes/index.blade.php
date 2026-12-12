<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des classes - École Eden</title>

    <!-- Bootstrap 5 (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
            background: #1a2a3a;
            color: #0f172a;
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Arrière-plan brumeux */
        .bg-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: 
                radial-gradient(circle at 20% 30%, rgba(56, 189, 248, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(251, 146, 60, 0.1) 0%, transparent 50%),
                linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            z-index: -1;
        }

        /* ── Navigation flottante ── */
        .eden-nav {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 40px;
            padding: 16px 28px;
            margin: 20px auto;
            max-width: 1200px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            position: sticky;
            top: 20px;
            z-index: 100;
        }

        .eden-nav-left { display: flex; align-items: center; gap: 14px; }

        .eden-nav-logo {
            width: 44px; height: 44px; border-radius: 50%;
            background: rgba(251, 146, 60, 0.15);
            border: 1px solid rgba(251, 146, 60, 0.3);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        .eden-nav-logo svg { width: 24px; height: 24px; fill: #fb923c; }

        .eden-nav-title h1 {
            margin: 0; font-size: 18px; font-weight: 600;
            letter-spacing: -0.3px; color: #ffffff;
        }

        .eden-nav-title p {
            margin: 0; color: #94a3b8; font-size: 12px; font-weight: 400;
        }

        .eden-nav-right { display: flex; align-items: center; gap: 12px; }

        /* Bouton retour */
        .eden-back-btn {
            display: inline-flex; align-items: center; justify-content: center;
            width: 44px; height: 44px; border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #ffffff; text-decoration: none; flex-shrink: 0;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .eden-back-btn svg { width: 22px; height: 22px; stroke: currentColor; }
        .eden-back-btn:hover { background: rgba(255, 255, 255, 0.15); transform: translateX(-2px); color: #ffffff; }

        /* ── Conteneur principal ── */
        .eden-content { max-width: 1200px; margin: 0 auto; padding: 0 20px 40px; }

        /* Section title */
        .eden-section-title { margin-bottom: 24px; }
        .eden-section-title h2 {
            color: #ffffff; font-size: 28px; font-weight: 300;
            letter-spacing: -0.6px; margin: 0 0 6px;
        }
        .eden-section-title p { color: #94a3b8; font-size: 14px; margin: 0; }

        /* Bandeaux */
        .eden-success {
            display: flex; align-items: center; gap: 12px;
            background: rgba(34, 197, 94, 0.1); color: #86efac;
            border: 1px solid rgba(34, 197, 94, 0.2);
            padding: 16px 20px; border-radius: 20px;
            font-size: 14px; margin-bottom: 24px;
        }
        .eden-success svg { width: 22px; height: 22px; stroke: #4ade80; flex-shrink: 0; }

        .eden-error {
            display: flex; gap: 12px; align-items: flex-start;
            background: rgba(248, 113, 113, 0.1); color: #fca5a5;
            border: 1px solid rgba(248, 113, 113, 0.2);
            padding: 16px 20px; border-radius: 20px;
            font-size: 13.5px; margin-bottom: 24px;
        }
        .eden-error svg { width: 22px; height: 22px; stroke: #f87171; flex-shrink: 0; margin-top: 2px; }
        .eden-error strong { display: block; margin-bottom: 6px; color: #fca5a5; font-weight: 600; }
        .eden-error ul { margin: 0; padding-left: 20px; }
        .eden-error li { margin-bottom: 3px; }

        /* Statistiques (fond blanc) */
        .eden-stat {
            background: #ffffff;
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 24px;
            padding: 24px;
            display: flex; align-items: center; gap: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .eden-stat-icon {
            width: 56px; height: 56px; border-radius: 50%;
            background: rgba(251, 146, 60, 0.15);
            border: 1px solid rgba(251, 146, 60, 0.3);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            color: #fb923c;
            font-size: 24px;
        }
        .eden-stat-icon svg { width: 26px; height: 26px; stroke: #fb923c; }

        .eden-stat-label { color: #64748b; font-size: 13px; font-weight: 500; }
        .eden-stat-number {
            margin-top: 4px; font-size: 32px; font-weight: 300;
            letter-spacing: -1px; color: #0f172a;
        }

        /* Panneaux (fond blanc) */
        .eden-panel {
            background: #ffffff;
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 32px;
            padding: 32px;
            margin-bottom: 24px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .eden-panel h2 {
            color: #0f172a;
            font-size: 20px;
            font-weight: 600;
            letter-spacing: -0.3px;
            margin: 0 0 6px;
        }

        .eden-panel p.subtitle {
            color: #64748b;
            font-size: 14px;
            margin: 0 0 24px;
        }

        /* Formulaires */
        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control, .form-select {
            border-radius: 16px;
            padding: 14px 18px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            font-size: 14px;
            color: #0f172a;
            transition: border-color 0.2s ease, background 0.2s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: #fb923c;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(251, 146, 60, 0.1);
            color: #0f172a;
        }

        .form-control::placeholder { color: #94a3b8; }

        /* Bouton orange */
        .btn-orange {
            background: #fb923c;
            color: #0f172a;
            border: none;
            border-radius: 16px;
            padding: 14px 24px;
            font-size: 14px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .btn-orange:hover {
            background: #f97316;
            color: #0f172a;
            transform: translateY(-2px);
        }

        .btn-orange svg { width: 18px; height: 18px; stroke: currentColor; }

        /* Tableau */
        .table-responsive {
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            overflow-x: auto;
        }

        .table { margin-bottom: 0; width: 100%; }

        .table thead th {
            background: #f8fafc;
            color: #64748b;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 1px solid #e2e8f0;
            padding: 18px 20px;
            text-align: left;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 18px 20px;
            font-size: 14px;
            color: #0f172a;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .table tbody tr:last-child td { border-bottom: none; }
        .table tbody tr:hover { background: #f8fafc; }

        .class-name { font-weight: 600; color: #0f172a; }

        /* Badges (ORANGE / BLANC / NOIR uniquement) */
        .level-badge {
            background: rgba(251, 146, 60, 0.15);
            color: #c2410c;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid rgba(251, 146, 60, 0.2);
            display: inline-block;
        }

        .status-active {
            background: #fb923c;
            color: #000000;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid #fb923c;
            display: inline-block;
        }

        .status-inactive {
            background: #f1f5f9;
            color: #64748b;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid #e2e8f0;
            display: inline-block;
        }

        /* Boutons d'action */
        .action-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            border-radius: 12px;
            padding: 8px 14px;
            font-size: 12.5px;
            font-weight: 600;
            color: #334155;
            text-decoration: none;
            transition: background 0.2s ease, border-color 0.2s ease;
        }

        .action-btn:hover { background: #f8fafc; border-color: #cbd5e1; }

        .action-btn.text-danger {
            color: #dc2626;
            border-color: rgba(220, 38, 38, 0.2);
        }

        .action-btn.text-danger:hover {
            background: rgba(220, 38, 38, 0.05);
            border-color: rgba(220, 38, 38, 0.4);
        }

        /* Bouton "Voir la classe" (Orange) */
        .action-btn.btn-view {
            background: #fb923c;
            color: #0f172a;
            border-color: #fb923c;
        }

        .action-btn.btn-view:hover {
            background: #f97316;
            border-color: #f97316;
        }

        .action-btn svg {
            width: 14px;
            height: 14px;
            stroke: currentColor;
        }

        /* Détails / Édition */
        details { margin-top: 12px; }

        details summary {
            cursor: pointer;
            color: #fb923c;
            font-size: 12.5px;
            font-weight: 600;
        }

        details summary:hover { text-decoration: underline; }

        .edit-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 20px;
            margin-top: 12px;
        }

        /* ── Responsive ── */
        @media (max-width: 900px) {
            .eden-nav { flex-direction: column; border-radius: 30px; padding: 16px; top: 10px; }
            .eden-nav-right { width: 100%; justify-content: flex-end; }
        }

        @media (max-width: 600px) {
            .eden-nav { margin: 12px; padding: 14px; }
            .eden-nav-title h1 { font-size: 16px; }
            .eden-nav-title p { font-size: 11px; }
            .eden-nav-logo { width: 38px; height: 38px; }
            .eden-back-btn { width: 38px; height: 38px; }
            .eden-content { padding: 0 12px 30px; }
            .eden-panel { padding: 24px; border-radius: 24px; }
            .eden-stat { padding: 20px; }
            .eden-stat-icon { width: 48px; height: 48px; }
            .eden-stat-number { font-size: 26px; }
        }
    </style>
</head>

<body>
    <!-- Arrière-plan brumeux -->
    <div class="bg-overlay"></div>

    <!-- Navigation flottante -->
    <nav class="eden-nav">
        <div class="eden-nav-left">
            <div class="eden-nav-logo">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/>
                </svg>
            </div>
            <div class="eden-nav-title">
                <h1>Gestion des classes</h1>
                <p>Organisez les classes et les affectations des élèves.</p>
            </div>
        </div>

        <div class="eden-nav-right">
            <a href="{{ route('admin.dashboard') }}" class="eden-back-btn" title="Retour au tableau de bord">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"/>
                    <polyline points="12 19 5 12 12 5"/>
                </svg>
            </a>
        </div>
    </nav>

    <!-- Contenu principal -->
    <main class="eden-content">

        <div class="eden-section-title">
            <h2>Liste des classes</h2>
            <p>Consultez les effectifs et gérez chaque classe.</p>
        </div>

        {{-- Messages de succès --}}
        @if(session('success'))
            <div class="eden-success">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        {{-- Erreurs --}}
        @if($errors->any())
            <div class="eden-error">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <div>
                    <strong>Veuillez corriger les erreurs suivantes :</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- Statistiques --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-xl-3">
                <div class="eden-stat">
                    <div class="eden-stat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="7" height="9"/>
                            <rect x="14" y="3" width="7" height="5"/>
                            <rect x="14" y="12" width="7" height="9"/>
                            <rect x="3" y="16" width="7" height="5"/>
                        </svg>
                    </div>
                    <div>
                        <div class="eden-stat-label">Total des classes</div>
                        <div class="eden-stat-number">{{ $totalClasses }}</div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="eden-stat">
                    <div class="eden-stat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    </div>
                    <div>
                        <div class="eden-stat-label">Classes actives</div>
                        <div class="eden-stat-number">{{ $classesActives }}</div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="eden-stat">
                    <div class="eden-stat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <div>
                        <div class="eden-stat-label">Total des élèves</div>
                        <div class="eden-stat-number">{{ $totalEleves }}</div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="eden-stat">
                    <div class="eden-stat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                    </div>
                    <div>
                        <div class="eden-stat-label">Sans classe</div>
                        <div class="eden-stat-number">{{ $elevesSansClasse }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Formulaire de création --}}
        <section class="eden-panel">
            <h2>Créer une nouvelle classe</h2>
            <p class="subtitle">Renseignez les informations de la classe.</p>

            <form method="POST" action="{{ route('admin.classes.store') }}">
                @csrf

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Nom de la classe</label>
                        <input type="text" name="name" class="form-control"
                               placeholder="Ex : 6e A" value="{{ old('name') }}" required>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Niveau</label>
                        <select name="level" class="form-select" required>
                            <option value="">Choisir</option>
                            @foreach(['6e', '5e', '4e', '3e'] as $level)
                                <option value="{{ $level }}" @selected(old('level') === $level)>
                                    {{ $level }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Année scolaire</label>
                        <input type="text" name="school_year" class="form-control"
                               placeholder="2026-2027"
                               value="{{ old('school_year', date('Y').'-'.(date('Y')+1)) }}"
                               pattern="[0-9]{4}-[0-9]{4}" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Capacité maximale</label>
                        <input type="number" name="capacity" class="form-control"
                               min="1" max="1000" value="{{ old('capacity', 40) }}" required>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn-orange">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="12" y1="5" x2="12" y2="19"/>
                                <line x1="5" y1="12" x2="19" y2="12"/>
                            </svg>
                            Créer la classe
                        </button>
                    </div>
                </div>
            </form>
        </section>

        {{-- Liste des classes --}}
        <section class="eden-panel">
            <h2>Liste des classes</h2>
            <p class="subtitle">Consultez les effectifs et gérez chaque classe.</p>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Classe</th>
                            <th>Niveau</th>
                            <th>Année scolaire</th>
                            <th>Effectif</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($classes as $class)
                            <tr>
                                <td>
                                    <div class="class-name">{{ $class->name }}</div>
                                    <small style="color:#64748b;">Classe #{{ $class->id }}</small>
                                </td>

                                <td><span class="level-badge">{{ $class->level }}</span></td>

                                <td>{{ $class->school_year }}</td>

                                <td>
                                    <strong>{{ $class->students_count }}</strong>
                                    <span style="color:#94a3b8;">/ {{ $class->capacity }}</span>
                                </td>

                                <td>
                                    @if($class->is_active)
                                        <span class="status-active">Active</span>
                                    @else
                                        <span class="status-inactive">Inactive</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex flex-wrap gap-2">
                                        {{-- ✅ Bouton "Voir la classe" --}}
                                        <a href="{{ route('admin.classes.show', $class) }}"
                                           class="action-btn btn-view">
                                            Voir la classe
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <line x1="5" y1="12" x2="19" y2="12"/>
                                                <polyline points="12 5 19 12 12 19"/>
                                            </svg>
                                        </a>

                                        <form method="POST" action="{{ route('admin.classes.toggle', $class) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="action-btn">
                                                {{ $class->is_active ? 'Désactiver' : 'Activer' }}
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('admin.classes.destroy', $class) }}" onsubmit="return confirm('Confirmer la suppression de cette classe ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn text-danger">
                                                Supprimer
                                            </button>
                                        </form>
                                    </div>

                                    <details>
                                        <summary>Modifier la classe</summary>

                                        <div class="edit-box">
                                            <form method="POST" action="{{ route('admin.classes.update', $class) }}">
                                                @csrf
                                                @method('PUT')

                                                <div class="row g-2">
                                                    <div class="col-md-6">
                                                        <label class="form-label">Nom</label>
                                                        <input type="text" name="name" class="form-control" value="{{ $class->name }}" required>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label">Niveau</label>
                                                        <select name="level" class="form-select" required>
                                                            @foreach(['6e', '5e', '4e', '3e'] as $level)
                                                                <option value="{{ $level }}" @selected($class->level === $level)>
                                                                    {{ $level }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label">Année scolaire</label>
                                                        <input type="text" name="school_year" class="form-control" value="{{ $class->school_year }}" pattern="[0-9]{4}-[0-9]{4}" required>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label">Capacité</label>
                                                        <input type="number" name="capacity" class="form-control" value="{{ $class->capacity }}" min="1" max="1000" required>
                                                    </div>

                                                    <div class="col-12">
                                                        <button type="submit" class="btn-orange btn-sm">
                                                            Enregistrer les modifications
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </details>

                                    @if($class->is_active)
                                        <details>
                                            <summary>Affecter un élève</summary>

                                            <div class="edit-box">
                                                @if($students->isNotEmpty())
                                                    <form method="POST" action="{{ route('admin.classes.assign', $class) }}">
                                                        @csrf

                                                        <label class="form-label">Élève sans classe</label>
                                                        <select name="student_id" class="form-select mb-3" required>
                                                            <option value="">Sélectionner un élève</option>
                                                            @foreach($students as $student)
                                                                <option value="{{ $student->id }}">
                                                                    {{ $student->last_name }} {{ $student->first_name }} — {{ $student->matricule }}
                                                                </option>
                                                            @endforeach
                                                        </select>

                                                        <button type="submit" class="btn-orange btn-sm">
                                                            Affecter à cette classe
                                                        </button>
                                                    </form>
                                                @else
                                                    <p class="small mb-0" style="color:#64748b;">
                                                        Aucun élève disponible sans classe.
                                                    </p>
                                                @endif
                                            </div>
                                        </details>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div style="font-size:40px;color:#fb923c;margin-bottom:12px;">▦</div>
                                    <strong style="display:block;margin-bottom:6px;">Aucune classe enregistrée</strong>
                                    <p class="mb-0" style="color:#64748b;">
                                        Créez votre première classe avec le formulaire ci-dessus.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

    </main>
</body>
</html>