<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des enseignants | École Eden</title>

    <!-- Bootstrap 5 (CDN) -->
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

        /* Bouton principal (Orange) */
        .btn-eden {
            display: inline-flex; align-items: center; gap: 8px;
            background: #fb923c; color: #0f172a;
            border: none; border-radius: 16px;
            padding: 12px 20px; font-size: 14px;
            font-weight: 600; text-decoration: none;
            transition: background 0.2s ease, transform 0.2s ease;
            cursor: pointer;
        }

        .btn-eden:hover { background: #f97316; color: #0f172a; transform: translateY(-2px); }
        .btn-eden svg { width: 18px; height: 18px; stroke: currentColor; }

        /* Conteneur principal */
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

        /* Bandeau code enseignant */
        .eden-code-alert {
            background: #ffffff;
            border-left: 4px solid #fb923c;
            border-radius: 24px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .eden-code-alert h5 { color: #0f172a; font-weight: 600; margin-bottom: 12px; }
        .eden-code-alert p { color: #334155; font-size: 14px; margin-bottom: 8px; }
        .eden-code-alert .code {
            display: inline-block;
            font-size: 28px; font-weight: 800; letter-spacing: 6px;
            color: #fb923c; background: rgba(251, 146, 60, 0.1);
            border: 1px solid rgba(251, 146, 60, 0.3);
            padding: 12px 20px; border-radius: 16px;
            margin: 8px 0;
        }

        /* Statistiques */
        .eden-stat {
            background: #ffffff;
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 24px;
            padding: 24px;
            height: 100%;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .eden-stat-label {
            color: #64748b; font-size: 12px;
            font-weight: 600; text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .eden-stat-number {
            margin: 8px 0 0;
            font-size: 32px; font-weight: 300;
            letter-spacing: -1px; color: #0f172a;
        }

        /* Panneau principal */
        .eden-panel {
            background: #ffffff;
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 32px;
            padding: 32px;
            margin-bottom: 24px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .eden-panel h4 {
            color: #0f172a; font-size: 20px;
            font-weight: 600; margin: 0 0 6px;
        }

        .eden-panel p.subtitle {
            color: #64748b; font-size: 14px; margin: 0 0 24px;
        }

        /* Champ de recherche */
        .eden-search {
            padding: 12px 18px;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            background: #f8fafc;
            font-size: 14px;
            color: #0f172a;
            max-width: 280px;
            width: 100%;
            outline: none;
            transition: border-color 0.2s ease, background 0.2s ease;
        }

        .eden-search:focus {
            border-color: #fb923c;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(251, 146, 60, 0.1);
        }

        /* Tableau */
        .table-responsive {
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            overflow-x: auto;
        }

        .table { margin-bottom: 0; width: 100%; vertical-align: middle; }

        .table thead th {
            background: #f8fafc;
            color: #64748b;
            font-size: 11px; font-weight: 600;
            text-transform: uppercase; letter-spacing: 1px;
            border-bottom: 1px solid #e2e8f0;
            padding: 18px 20px;
            text-align: left; white-space: nowrap;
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

        /* Avatar enseignant */
        .teacher-avatar {
            width: 40px; height: 40px; border-radius: 50%;
            background: rgba(251, 146, 60, 0.15);
            border: 1px solid rgba(251, 146, 60, 0.3);
            color: #c2410c;
            display: inline-flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 14px;
            margin-right: 12px;
            flex-shrink: 0;
        }

        /* Tags classes */
        .class-tag {
            display: inline-block;
            margin: 3px;
            padding: 6px 12px;
            border-radius: 20px;
            background: rgba(251, 146, 60, 0.15);
            color: #c2410c;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid rgba(251, 146, 60, 0.2);
        }

        /* Formulaire */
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

        /* Modal */
        .modal-content {
            border: none;
            border-radius: 32px;
            overflow: hidden;
            background: #ffffff;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .modal-header {
            padding: 24px 28px;
            border-bottom: 1px solid #f1f5f9;
        }

        .modal-title { color: #0f172a; font-weight: 600; }
        .modal-header small { color: #64748b; }

        .modal-body { padding: 28px; }

        .modal-footer {
            padding: 20px 28px;
            border-top: 1px solid #f1f5f9;
        }

        .btn-close { filter: none; opacity: 0.6; }
        .btn-close:hover { opacity: 1; }

        /* Sélection des classes */
        .class-selection {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 12px;
        }

        .class-option {
            padding: 14px;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            cursor: pointer;
            background: #f8fafc;
            transition: border-color 0.2s ease, background 0.2s ease;
        }

        .class-option:has(input:checked) {
            border-color: #fb923c;
            background: rgba(251, 146, 60, 0.1);
        }

        .class-option strong {
            display: block;
            color: #0f172a;
            font-size: 14px;
        }

        .class-option small {
            color: #64748b;
            font-size: 12px;
        }

        /* Bouton annuler modal */
        .btn-modal-cancel {
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 12px 20px;
            font-weight: 500;
            text-decoration: none;
        }

        .btn-modal-cancel:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        /* Responsive */
        @media (max-width: 900px) {
            .eden-nav { flex-direction: column; border-radius: 30px; padding: 16px; top: 10px; }
            .eden-nav-right { width: 100%; justify-content: space-between; flex-wrap: wrap; }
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
                <h1>Gestion des enseignants</h1>
                <p>Administration — École Eden</p>
            </div>
        </div>

        <div class="eden-nav-right">
            <a href="{{ url('/admin') }}" class="eden-back-btn" title="Retour au tableau de bord">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"/>
                    <polyline points="12 19 5 12 12 5"/>
                </svg>
            </a>

            <button type="button" class="btn-eden" data-bs-toggle="modal" data-bs-target="#teacherModal">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"/>
                    <line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                Ajouter un enseignant
            </button>
        </div>
    </nav>

    <!-- Contenu principal -->
    <main class="eden-content">

        <div class="eden-section-title">
            <h2>Liste des enseignants</h2>
            <p>Gérez les comptes et les classes attribuées.</p>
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

        {{-- Code enseignant créé --}}
        @if(session('created_teacher_code'))
            <div class="eden-code-alert">
                <h5>Compte enseignant créé</h5>
                <p>Enseignant : <strong>{{ session('created_teacher_name') }}</strong></p>
                <p>Téléphone : <strong>{{ session('created_teacher_phone') }}</strong></p>
                <p>Code personnel :</p>
                <div class="code">{{ session('created_teacher_code') }}</div>
                <p style="color:#64748b;font-size:13px;margin:0;">
                    Communique ce code à l'enseignant. Il ne sera plus affiché après cette page.
                </p>
            </div>
        @endif

        {{-- Statistiques --}}
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="eden-stat">
                    <div class="eden-stat-label">Total enseignants</div>
                    <div class="eden-stat-number">{{ $teachers->count() }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="eden-stat">
                    <div class="eden-stat-label">Classes disponibles</div>
                    <div class="eden-stat-number">{{ $classes->count() }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="eden-stat">
                    <div class="eden-stat-label">Enseignants affectés</div>
                    <div class="eden-stat-number">{{ $teachers->filter(fn($teacher) => $teacher->schoolClasses->isNotEmpty())->count() }}</div>
                </div>
            </div>
        </div>

        {{-- Panneau liste --}}
        <section class="eden-panel">
            <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap mb-4">
                <div>
                    <h4>Liste des enseignants</h4>
                    <p class="subtitle">Gérez les comptes et les classes attribuées.</p>
                </div>

                <input type="search" id="teacherSearch" class="eden-search" placeholder="Rechercher un enseignant...">
            </div>

            <div class="table-responsive">
                <table class="table" id="teachersTable">
                    <thead>
                        <tr>
                            <th>Enseignant</th>
                            <th>Téléphone</th>
                            <th>Email</th>
                            <th>Classes attribuées</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($teachers as $teacher)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="teacher-avatar">
                                            {{ strtoupper(substr($teacher->name, 0, 1)) }}
                                        </span>
                                        <strong>{{ $teacher->name }}</strong>
                                    </div>
                                </td>

                                <td>{{ $teacher->phone }}</td>
                                <td>{{ $teacher->email ?: 'Non renseigné' }}</td>

                                <td>
                                    @forelse($teacher->schoolClasses as $class)
                                        <span class="class-tag">{{ $class->name }}</span>
                                    @empty
                                        <span style="color:#94a3b8;font-size:13px;">Aucune classe</span>
                                    @endforelse
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <div style="font-size:40px;color:#fb923c;margin-bottom:12px;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                            <circle cx="9" cy="7" r="4"/>
                                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                        </svg>
                                    </div>
                                    <strong style="display:block;margin-bottom:6px;color:#0f172a;">Aucun enseignant enregistré</strong>
                                    <p style="color:#64748b;margin:0;">Ajoutez votre premier enseignant avec le bouton ci-dessus.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <!-- Modal Ajout Enseignant -->
    <div class="modal fade" id="teacherModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <div>
                        <h5 class="modal-title">Créer un compte enseignant</h5>
                        <small>Les informations de connexion seront générées automatiquement.</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form method="POST" action="{{ route('admin.teachers.store') }}">
                    @csrf

                    <div class="modal-body">
                        <div class="mb-4">
                            <label class="form-label">Nom complet *</label>
                            <input type="text" name="name" class="form-control"
                                   value="{{ old('name') }}" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Téléphone *</label>
                                <input type="tel" name="phone" class="form-control"
                                       value="{{ old('phone') }}" required>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label">Adresse email (facultative)</label>
                                <input type="email" name="email" class="form-control"
                                       value="{{ old('email') }}">
                            </div>
                        </div>

                        <hr class="my-4">

                        <label class="form-label mb-3">Attribuer les classes *</label>

                        @if($classes->isEmpty())
                            <div class="alert alert-warning" style="border-radius:16px;">
                                Aucune classe active n'est disponible. Crée ou active une classe avant de continuer.
                            </div>
                        @else
                            <div class="class-selection">
                                @foreach($classes as $class)
                                    <label class="class-option">
                                        <input type="checkbox"
                                               name="school_classes[]"
                                               value="{{ $class->id }}"
                                               class="form-check-input me-2"
                                               {{ in_array($class->id, old('school_classes', [])) ? 'checked' : '' }}>
                                        <strong>{{ $class->name }}</strong>
                                        <small>{{ $class->level }}</small>
                                    </label>
                                @endforeach
                            </div>
                            <small style="color:#64748b;font-size:13px;display:block;margin-top:12px;">
                                Tu peux sélectionner plusieurs classes pour un même enseignant.
                            </small>
                        @endif
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">
                            Annuler
                        </button>

                        <button type="submit" class="btn-eden" {{ $classes->isEmpty() ? 'disabled' : '' }}>
                            Créer le compte
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.getElementById('teacherSearch').addEventListener('input', function () {
            const search = this.value.toLowerCase();

            document.querySelectorAll('#teachersTable tbody tr').forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(search) ? '' : 'none';
            });
        });

        @if($errors->any())
            new bootstrap.Modal(document.getElementById('teacherModal')).show();
        @endif
    </script>
</body>
</html>