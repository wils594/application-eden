<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $schoolClass->name }} - École Eden</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
            background: #1a2a3a;
            color: #0f172a;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Arrière-plan brumeux */
        .bg-overlay {
            position: fixed;
            inset: 0;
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
            margin: 0; color: #94a3b8; font-size: 12px;
        }

        .eden-back-btn {
            display: inline-flex; align-items: center; justify-content: center;
            width: 44px; height: 44px; border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #ffffff; text-decoration: none;
            transition: 0.2s;
        }

        .eden-back-btn svg { width: 22px; height: 22px; stroke: currentColor; }

        .eden-back-btn:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateX(-2px);
        }

        /* ── Contenu principal ── */
        .eden-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px 40px;
        }

        .eden-section-title { margin-bottom: 24px; }

        .eden-section-title h2 {
            color: #ffffff; font-size: 28px;
            font-weight: 300; margin: 0 0 6px;
            letter-spacing: -0.6px;
        }

        .eden-section-title p {
            color: #94a3b8; font-size: 14px; margin: 0;
        }

        /* ── Panneaux blancs ── */
        .eden-panel {
            background: #ffffff;
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 32px;
            padding: 32px;
            margin-bottom: 24px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .eden-panel h2 {
            color: #0f172a; font-size: 20px;
            font-weight: 600; margin: 0 0 6px;
        }

        .eden-panel .subtitle {
            color: #64748b; font-size: 14px;
            margin-bottom: 24px;
        }

        /* ── Stat cards ── */
        .eden-stat {
            background: #ffffff;
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 24px;
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 18px;
            height: 100%;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .eden-stat-icon {
            width: 54px; height: 54px; border-radius: 50%;
            background: rgba(251, 146, 60, 0.15);
            border: 1px solid rgba(251, 146, 60, 0.3);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        .eden-stat-icon svg {
            width: 26px; height: 26px; stroke: #fb923c;
        }

        .eden-stat-label {
            color: #64748b; font-size: 13px; font-weight: 500;
            text-transform: uppercase; letter-spacing: 0.5px;
        }

        .eden-stat-number {
            margin-top: 4px; font-size: 32px;
            font-weight: 300; letter-spacing: -1px;
            color: #0f172a;
        }

        /* ── Info items ── */
        .info-item {
            padding: 18px;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            height: 100%;
            background: #f8fafc;
        }

        .info-label {
            color: #64748b; font-size: 12px;
            text-transform: uppercase; letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .info-value {
            color: #0f172a; font-size: 16px; font-weight: 600;
        }

        /* ── Badges (ORANGE / BLANC / NOIR uniquement) ── */
        .level-badge {
            background: rgba(251, 146, 60, 0.15);
            color: #c2410c;
            padding: 7px 14px; border-radius: 20px;
            font-size: 12px; font-weight: 600;
            border: 1px solid rgba(251, 146, 60, 0.2);
            display: inline-block;
        }

        .status-active {
            background: #fb923c;
            color: #000000;
            padding: 7px 14px; border-radius: 20px;
            font-size: 12px; font-weight: 600;
            border: 1px solid #fb923c;
            display: inline-block;
        }

        .status-inactive {
            background: #f1f5f9;
            color: #64748b;
            padding: 7px 14px; border-radius: 20px;
            font-size: 12px; font-weight: 600;
            border: 1px solid #e2e8f0;
            display: inline-block;
        }

        /* ── Tableau ── */
        .table-responsive {
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            overflow-x: auto;
        }

        .table { margin-bottom: 0; width: 100%; }

        .table thead th {
            background: #f8fafc;
            color: #64748b;
            font-size: 11px; font-weight: 600;
            text-transform: uppercase; letter-spacing: 1px;
            border-bottom: 1px solid #e2e8f0;
            padding: 18px 20px; white-space: nowrap;
            text-align: left;
        }

        .table tbody td {
            padding: 18px 20px;
            font-size: 13.5px;
            color: #0f172a;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .table tbody tr:last-child td { border-bottom: none; }
        .table tbody tr:hover { background: #f8fafc; }

        .student-avatar {
            width: 40px; height: 40px; border-radius: 50%;
            background: rgba(251, 146, 60, 0.15);
            border: 1px solid rgba(251, 146, 60, 0.3);
            color: #c2410c;
            display: inline-flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 14px;
            margin-right: 12px; flex-shrink: 0;
        }

        /* ── État vide ── */
        .empty-state {
            text-align: center;
            padding: 45px 15px;
            color: #64748b;
        }

        .empty-state .empty-icon {
            width: 80px; height: 80px; border-radius: 50%;
            background: rgba(251, 146, 60, 0.15);
            border: 1px solid rgba(251, 146, 60, 0.3);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px;
        }

        .empty-state .empty-icon svg {
            width: 36px; height: 36px; stroke: #fb923c;
        }

        .empty-state strong {
            display: block; color: #0f172a;
            margin-bottom: 7px; font-size: 16px;
        }

        /* ── Barre de capacité ── */
        .capacity-track {
            height: 9px;
            background: #e2e8f0;
            border-radius: 20px;
            overflow: hidden;
            margin-top: 12px;
        }

        .capacity-progress {
            height: 100%;
            background: #fb923c;
            border-radius: 20px;
        }

        /* ── Responsive ── */
        @media (max-width: 900px) {
            .eden-nav { margin: 12px; border-radius: 28px; }
        }

        @media (max-width: 600px) {
            .eden-nav { padding: 14px; top: 10px; }
            .eden-nav-title h1 { font-size: 16px; }
            .eden-content { padding: 0 12px 30px; }
            .eden-panel { padding: 24px; border-radius: 24px; }
            .eden-stat { padding: 18px; gap: 14px; }
            .eden-stat-icon { width: 46px; height: 46px; }
            .eden-stat-number { font-size: 26px; }
            .eden-section-title h2 { font-size: 24px; }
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
                <h1>École Eden</h1>
                <p>Fiche détaillée de la classe</p>
            </div>
        </div>

        <a href="{{ route('admin.classes.index') }}" class="eden-back-btn" title="Retour aux classes">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"/>
                <polyline points="12 19 5 12 12 5"/>
            </svg>
        </a>
    </nav>

    <main class="eden-content">

        <!-- Titre -->
        <div class="eden-section-title">
            <h2>{{ $schoolClass->name }}</h2>
            <p>Consultez les informations et les élèves de cette classe.</p>
        </div>

        <!-- Informations générales -->
        <section class="eden-panel">
            <h2>Informations générales</h2>
            <p class="subtitle">Données enregistrées pour cette classe.</p>

            <div class="row g-3">

                <div class="col-md-4">
                    <div class="info-item">
                        <div class="info-label">Nom de la classe</div>
                        <div class="info-value">{{ $schoolClass->name }}</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-item">
                        <div class="info-label">Niveau scolaire</div>
                        <div class="info-value">
                            <span class="level-badge">{{ strtoupper($schoolClass->level) }}</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-item">
                        <div class="info-label">Année scolaire</div>
                        <div class="info-value">{{ $schoolClass->school_year }}</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-item">
                        <div class="info-label">Statut</div>
                        <div class="info-value">
                            @if($schoolClass->is_active)
                                <span class="status-active">Active</span>
                            @else
                                <span class="status-inactive">Inactive</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-item">
                        <div class="info-label">Identifiant de la classe</div>
                        <div class="info-value">#{{ $schoolClass->id }}</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-item">
                        <div class="info-label">Capacité maximale</div>
                        <div class="info-value">{{ $schoolClass->capacity }} élèves</div>
                    </div>
                </div>

            </div>
        </section>

        <!-- Statistiques -->
        <div class="row g-3 mb-4">

            <div class="col-6 col-xl-4">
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
                        <div class="eden-stat-label">Élèves inscrits</div>
                        <div class="eden-stat-number">{{ $schoolClass->students_count }}</div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-xl-4">
                <div class="eden-stat">
                    <div class="eden-stat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2"/>
                            <path d="M3 9h18"/>
                            <path d="M9 21V9"/>
                        </svg>
                    </div>
                    <div>
                        <div class="eden-stat-label">Places disponibles</div>
                        <div class="eden-stat-number">{{ $placesDisponibles }}</div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-4">
                <div class="eden-stat">
                    <div class="eden-stat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                    </div>
                    <div class="w-100">
                        <div class="eden-stat-label">Occupation de la classe</div>

                        <div class="eden-stat-number">
                            {{ $schoolClass->capacity > 0
                                ? round(($schoolClass->students_count / $schoolClass->capacity) * 100)
                                : 0 }}%
                        </div>

                        <div class="capacity-track">
                            <div class="capacity-progress"
                                 style="width: {{ $schoolClass->capacity > 0
                                    ? min(100, ($schoolClass->students_count / $schoolClass->capacity) * 100)
                                    : 0 }}%">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Liste des élèves -->
        <section class="eden-panel">
            <h2>Élèves de la classe</h2>
            <p class="subtitle">Liste des élèves actuellement affectés à {{ $schoolClass->name }}.</p>

            @if($schoolClass->students->isNotEmpty())

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Élève</th>
                                <th>Matricule</th>
                                <th>Sexe</th>
                                <th>Date de naissance</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($schoolClass->students as $student)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="student-avatar">
                                                {{ strtoupper(substr($student->first_name, 0, 1)) }}
                                            </span>
                                            <strong>{{ $student->first_name }} {{ $student->last_name }}</strong>
                                        </div>
                                    </td>
                                    <td>{{ $student->matricule ?: 'Non renseigné' }}</td>
                                    <td>{{ $student->gender ?: 'Non renseigné' }}</td>
                                    <td>
                                        @if($student->date_of_birth)
                                            {{ $student->date_of_birth->format('d/m/Y') }}
                                        @else
                                            Non renseignée
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @else

                <div class="empty-state">
                    <div class="empty-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <strong>Aucun élève dans cette classe</strong>
                    <p class="mb-0">Aucun élève n'est actuellement affecté à cette classe.</p>
                </div>

            @endif
        </section>

    </main>

</body>
</html>