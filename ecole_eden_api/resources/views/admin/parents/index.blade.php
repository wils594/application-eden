<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des parents - École Eden</title>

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

        /* Bouton principal (Orange) */
        .btn-eden {
            background: #fb923c; border: none; color: #0f172a;
            border-radius: 16px; padding: 12px 20px;
            font-size: 14px; font-weight: 600;
            display: inline-flex; align-items: center; gap: 8px;
            text-decoration: none;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .btn-eden:hover { background: #f97316; color: #0f172a; transform: translateY(-2px); }
        .btn-eden svg { width: 18px; height: 18px; stroke: currentColor; }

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

        .eden-code-alert {
            background: #ffffff; border-radius: 32px;
            padding: 28px; margin-bottom: 24px;
            border-left: 4px solid #fb923c;
        }
        .eden-code-alert h5 { color: #0f172a; font-weight: 600; margin-bottom: 12px; }
        .eden-code-alert p { color: #334155; font-size: 14px; }

        .code-display {
            font-size: 28px; font-weight: 800; letter-spacing: 6px;
            color: #fb923c; background: rgba(251, 146, 60, 0.1);
            border: 1px solid rgba(251, 146, 60, 0.3);
            padding: 14px 20px; border-radius: 16px; display: inline-block;
        }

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
        }
        .eden-stat-icon svg { width: 26px; height: 26px; stroke: #fb923c; }

        .eden-stat-label { color: #64748b; font-size: 13px; font-weight: 500; }
        .eden-stat-number {
            margin-top: 4px; font-size: 32px; font-weight: 300;
            letter-spacing: -1px; color: #0f172a;
        }

        /* Tableau (fond blanc) */
        .eden-card {
            background: #ffffff;
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 32px;
            padding: 8px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow-x: auto;
        }

        .eden-search { padding: 16px; }
        .eden-search input {
            width: 100%; max-width: 430px;
            padding: 14px 18px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            font-size: 14px; color: #0f172a;
            outline: none;
            transition: border-color 0.2s ease, background 0.2s ease;
        }
        .eden-search input:focus {
            border-color: #fb923c;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(251, 146, 60, 0.1);
        }
        .eden-search input::placeholder { color: #94a3b8; }

        .eden-table table { margin-bottom: 0; min-width: 650px; width: 100%; }
        .eden-table thead th {
            background: #f8fafc;
            color: #64748b;
            font-size: 11px; font-weight: 600;
            text-transform: uppercase; letter-spacing: 1px;
            padding: 18px 20px; text-align: left;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }
        .eden-table tbody td {
            padding: 18px 20px;
            font-size: 14px;
            color: #0f172a; /* Noir */
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }
        .eden-table tbody tr:last-child td { border-bottom: none; }
        .eden-table tbody tr:hover { background: #f8fafc; }

        .badge-eden-warning, .badge-eden-success {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 5px 12px; border-radius: 20px;
            font-size: 12px; font-weight: 600;
            border: 1px solid transparent;
        }
        .badge-eden-warning {
            background: rgba(251, 146, 60, 0.15);
            color: #c2410c;
            border-color: rgba(251, 146, 60, 0.2);
        }
        .badge-eden-success {
            background: rgba(74, 222, 128, 0.15);
            color: #15803d;
            border-color: rgba(74, 222, 128, 0.2);
        }

        /* Modal en verre sombre */
        .modal-content {
            background: #ffffff;
            border: none;
            border-radius: 32px;
            color: #0f172a;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        .modal-header {
            border-bottom: 1px solid #f1f5f9;
            padding: 24px 28px;
        }
        .modal-title { color: #0f172a; font-weight: 600; }
        .modal-header small { color: #64748b; }
        .modal-body { padding: 24px 28px; }
        .modal-footer {
            border-top: 1px solid #f1f5f9;
            padding: 20px 28px;
        }
        .modal-body .form-label {
            font-size: 13px; font-weight: 500; color: #64748b;
            margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;
        }
        .modal-body .form-control {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            font-size: 14px; color: #0f172a;
            padding: 14px 18px;
            transition: border-color 0.2s ease, background 0.2s ease;
        }
        .modal-body .form-control:focus {
            background: #ffffff;
            border-color: #fb923c;
            box-shadow: 0 0 0 4px rgba(251, 146, 60, 0.1);
            color: #0f172a;
        }
        .modal-body .form-control::placeholder { color: #94a3b8; }
        .modal-body .alert-light {
            background: rgba(251, 146, 60, 0.1) !important;
            border: 1px solid rgba(251, 146, 60, 0.2) !important;
            color: #c2410c !important;
            border-radius: 16px;
        }
        .btn-close { filter: none; opacity: 0.6; }
        .btn-close:hover { opacity: 1; }

        .btn-modal-cancel {
            background: #f1f5f9; color: #334155;
            border: 1px solid #e2e8f0; border-radius: 16px;
            padding: 12px 20px; font-weight: 500;
        }
        .btn-modal-cancel:hover { background: #e2e8f0; color: #0f172a; }

        .btn-modal-submit {
            background: #fb923c; color: #0f172a;
            border: none; border-radius: 16px;
            padding: 12px 20px; font-weight: 600;
        }
        .btn-modal-submit:hover { background: #f97316; color: #0f172a; }

        /* ── Responsive ── */
        @media (max-width: 900px) {
            .eden-nav { flex-direction: column; border-radius: 30px; padding: 16px; top: 10px; }
            .eden-nav-right { width: 100%; justify-content: space-between; flex-wrap: wrap; }
        }
        @media (max-width: 700px) {
            .eden-nav { margin: 12px; padding: 14px; }
            .eden-nav-title h1 { font-size: 16px; }
            .eden-nav-title p { font-size: 11px; }
            .eden-nav-logo { width: 38px; height: 38px; }
            .eden-back-btn { width: 38px; height: 38px; }
            .eden-content { padding: 0 12px 30px; }
            .eden-card { border-radius: 24px; }
            .modal-content { border-radius: 24px; }
        }
    </style>
</head>

<body>
    <!-- Arrière-plan brumeux -->
    <div class="bg-overlay"></div>

    <!-- ═══════════════════════════════════════════
         NAVIGATION FLOTTANTE
         ═══════════════════════════════════════════ -->
    <nav class="eden-nav">
        <div class="eden-nav-left">
            <div class="eden-nav-logo">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/>
                </svg>
            </div>
            <div class="eden-nav-title">
                <h1>Gestion des parents</h1>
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

            <button type="button" class="btn-eden" data-bs-toggle="modal" data-bs-target="#modalAjouterParent">
                <span style="font-size:20px;line-height:1;">+</span>
                Ajouter un parent
            </button>
        </div>
    </nav>

    <!-- ═══════════════════════════════════════════
         CONTENU PRINCIPAL
         ═══════════════════════════════════════════ -->
    <main class="eden-content">

        <div class="eden-section-title">
            <h2>Liste des parents</h2>
            <p>Gérez les comptes et les associations avec les élèves.</p>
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

        {{-- Code personnel créé --}}
        @if(session('created_parent_code'))
            <div class="eden-code-alert">
                <h5>Compte parent créé avec succès !</h5>
                <p class="mb-1">Nom : <strong style="color:#0f172a;">{{ session('created_parent_name') }}</strong></p>
                <p class="mb-3">Téléphone : <strong style="color:#0f172a;">{{ session('created_parent_phone') }}</strong></p>
                <p class="mb-2">Code personnel à communiquer au parent :</p>
                <div class="d-flex align-items-center flex-wrap gap-3 mb-3">
                    <span class="code-display" id="codeParent">{{ session('created_parent_code') }}</span>
                    <button type="button" class="btn-eden" onclick="copierCode()">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"/>
                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                        </svg>
                        Copier le code
                    </button>
                </div>
                <p style="color:#dc2626;font-size:13px;margin:0;">
                    Attention : ce code ne sera affiché qu'une seule fois.
                    Conservez-le et communiquez-le uniquement au parent concerné.
                </p>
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
            <div class="col-md-4 col-12">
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
                        <div class="eden-stat-label">Comptes parents</div>
                        <div class="eden-stat-number">{{ $parents->count() }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tableau --}}
        <div class="eden-card">

            <div class="eden-search">
                <input type="search" id="recherche" placeholder="Rechercher par nom, téléphone ou e-mail..." oninput="filtrerParents()">
            </div>

            <div class="eden-table table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Téléphone</th>
                            <th>E-mail</th>
                            <th>Association</th>
                        </tr>
                    </thead>
                    <tbody id="listeParents">
                        @forelse($parents as $parent)
                            <tr>
                                <td class="fw-semibold" style="color:#0f172a;">{{ $parent->name }}</td>
                                <td style="color:#334155;">{{ $parent->phone }}</td>
                                <td style="color:#334155;">{{ $parent->email ?: 'Non renseigné' }}</td>
                                <td>
                                    @if($parent->students_count > 0)
                                        <span class="badge-eden-success">
                                            {{ $parent->students_count }} élève(s) associé(s)
                                        </span>
                                    @else
                                        <span class="badge-eden-warning">À associer</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <p class="fw-semibold mb-1" style="color:#0f172a;">Aucun compte parent trouvé.</p>
                                    <p class="mb-0" style="color:#64748b;">Cliquez sur « Ajouter un parent » pour commencer.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- ═══════════════════════════════════════════
         MODAL : Ajouter un parent
         ═══════════════════════════════════════════ -->
    <div class="modal fade" id="modalAjouterParent" tabindex="-1" aria-labelledby="titreModalParent" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <div>
                        <h5 class="modal-title" id="titreModalParent">Ajouter un parent</h5>
                        <small>Créer un accès à l'application École Eden.</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>

                <form method="POST" action="{{ route('admin.parents.store') }}">
                    @csrf

                    <div class="modal-body">

                        <div class="mb-4">
                            <label class="form-label">Nom complet du parent *</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Ex : Kossi Mensah" maxlength="255" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Numéro de téléphone *</label>
                            <input type="tel" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="Ex : 90123456" maxlength="30" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Adresse e-mail (facultatif)</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="parent@exemple.com" maxlength="255">
                        </div>

                        <div class="alert alert-light border small mb-0" style="background:rgba(251,146,60,0.1);border-color:rgba(251,146,60,0.2);color:#c2410c;">
                            Un code personnel à 6 chiffres sera généré automatiquement. Il sera affiché après la création du compte.
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn-modal-submit">Créer le compte parent</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- Bootstrap JS (CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function filtrerParents() {
            const recherche = document.getElementById('recherche').value.toLowerCase().trim();
            document.querySelectorAll('#listeParents tr').forEach(ligne => {
                ligne.style.display = ligne.textContent.toLowerCase().includes(recherche) ? '' : 'none';
            });
        }

        function copierCode() {
            const code = document.getElementById('codeParent').textContent.trim();
            navigator.clipboard.writeText(code).then(() => {
                alert('Code personnel copié.');
            }).catch(() => {
                alert('Impossible de copier automatiquement. Sélectionnez le code.');
            });
        }

        @if($errors->any())
            document.addEventListener('DOMContentLoaded', function () {
                const modal = new bootstrap.Modal(document.getElementById('modalAjouterParent'));
                modal.show();
            });
        @endif
    </script>

</body>
</html>