<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des élèves - École Eden</title>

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

        /* ── Navigation flottante (Glassmorphism) ── */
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

        .eden-nav-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .eden-nav-logo {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: rgba(251, 146, 60, 0.15);
            border: 1px solid rgba(251, 146, 60, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .eden-nav-logo svg { width: 24px; height: 24px; fill: #fb923c; }

        .eden-nav-title {
            display: flex;
            flex-direction: column;
        }

        .eden-nav-title h1 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
            letter-spacing: -0.3px;
            color: #ffffff;
        }

        .eden-nav-title p {
            margin: 0;
            color: #94a3b8;
            font-size: 12px;
            font-weight: 400;
        }

        .eden-nav-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* Compteur d'élèves */
        .eden-count {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
            color: #e2e8f0;
        }

        .eden-count svg { width: 16px; height: 16px; stroke: #fb923c; }

        /* Bouton Ajouter (Orange) */
        .btn-eden {
            background: #fb923c;
            border: none;
            color: #0f172a;
            border-radius: 16px;
            padding: 12px 20px;
            font-size: 14px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .btn-eden:hover {
            background: #f97316;
            color: #0f172a;
            transform: translateY(-2px);
        }

        .btn-eden svg { width: 18px; height: 18px; stroke: currentColor; }

        /* Bouton secondaire (Glass) */
        .btn-eden-outline {
            background: rgba(255, 255, 255, 0.06);
            color: #e2e8f0;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 16px;
            padding: 12px 20px;
            font-size: 14px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: background 0.2s ease;
        }

        .btn-eden-outline:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
        }

        .btn-eden-outline svg { width: 18px; height: 18px; stroke: currentColor; }

        /* ── Contenu principal ── */
        .eden-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px 40px;
        }

        /* Bandeau de succès */
        .eden-success {
            background: rgba(34, 197, 94, 0.1);
            color: #86efac;
            border: 1px solid rgba(34, 197, 94, 0.2);
            padding: 16px 20px;
            border-radius: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
        }

        .eden-success svg { width: 22px; height: 22px; stroke: #4ade80; flex-shrink: 0; }

        /* Titre de section */
        .eden-section-title {
            margin-bottom: 24px;
        }

        .eden-section-title h2 {
            color: #ffffff;
            font-size: 28px;
            font-weight: 300;
            letter-spacing: -0.6px;
            margin: 0 0 6px;
        }

        .eden-section-title p {
            color: #94a3b8;
            font-size: 14px;
            margin: 0;
        }

        /* ── Barre de recherche + retour ── */
        .eden-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        .eden-search {
            position: relative;
            flex: 1;
            max-width: 420px;
        }

        .eden-search > svg {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            stroke: #64748b;
            pointer-events: none;
            z-index: 2;
        }

        .eden-search input {
            width: 100%;
            padding: 14px 46px 14px 46px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            font-size: 14px;
            background: rgba(255, 255, 255, 0.05);
            color: #ffffff;
            outline: none;
            transition: border-color 0.2s ease, background 0.2s ease;
        }

        .eden-search input:focus {
            border-color: #fb923c;
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 0 4px rgba(251, 146, 60, 0.1);
        }

        .eden-search input::placeholder { color: #64748b; }

        /* Bouton reset */
        .eden-search-reset {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            width: 30px;
            height: 30px;
            border-radius: 10px;
            background: transparent;
            border: none;
            padding: 0;
            cursor: pointer;
            display: none;
            align-items: center;
            justify-content: center;
            color: #64748b;
            z-index: 3;
        }

        .eden-search-reset:hover { background: rgba(255, 255, 255, 0.1); color: #ffffff; }
        .eden-search-reset.visible { display: flex; }
        .eden-search-reset svg { width: 16px; height: 16px; stroke: currentColor; }

        /* ── Tableau en verre ── */
        .eden-table-wrap {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 32px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .eden-table {
            width: 100%;
            border-collapse: collapse;
        }

        .eden-table thead th {
            background: rgba(255, 255, 255, 0.04);
            color: #94a3b8;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 18px 20px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .eden-table tbody td {
            padding: 18px 20px;
            font-size: 14px;
            color: #e2e8f0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            vertical-align: middle;
        }

        .eden-table tbody tr:last-child td { border-bottom: none; }

        .eden-table tbody tr:hover {
            background: rgba(255, 255, 255, 0.04);
        }

        /* Boutons d'action */
        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.04);
            color: #94a3b8;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
            padding: 0;
        }

        .action-btn svg { width: 16px; height: 16px; stroke: currentColor; }

        .action-btn:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.2);
        }

        .action-btn.edit:hover { color: #fb923c; border-color: rgba(251, 146, 60, 0.4); }
        .action-btn.delete:hover { color: #f87171; border-color: rgba(248, 113, 113, 0.4); }

        /* État vide */
        .empty-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: rgba(251, 146, 60, 0.1);
            border: 1px solid rgba(251, 146, 60, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .empty-icon svg { width: 38px; height: 38px; stroke: #fb923c; }

        /* ── Responsive ── */
        @media (max-width: 900px) {
            .eden-nav {
                flex-direction: column;
                border-radius: 30px;
                padding: 16px;
                top: 10px;
            }
            .eden-nav-right {
                width: 100%;
                justify-content: space-between;
                flex-wrap: wrap;
            }
            .eden-section-title h2 { font-size: 24px; }
        }

        @media (max-width: 600px) {
            .eden-nav { margin: 12px; padding: 14px; }
            .eden-nav-title h1 { font-size: 16px; }
            .eden-nav-title p { font-size: 11px; }
            .eden-nav-logo { width: 38px; height: 38px; }
            .eden-count { font-size: 12px; padding: 6px 12px; }
            .btn-eden, .btn-eden-outline { padding: 10px 16px; font-size: 13px; }
            .eden-content { padding: 0 12px 30px; }
            .eden-search { max-width: 100%; }
            .eden-table-wrap { border-radius: 24px; }
            .eden-table thead th, .eden-table tbody td { padding: 14px 12px; font-size: 13px; }
        }
    </style>
</head>

<body>
    <!-- Arrière-plan sombre avec effet brumeux -->
    <div class="bg-overlay"></div>

    <!-- ═══════════════════════════════════════════
         NAVIGATION FLOTTANTE (Glassmorphism)
         ═══════════════════════════════════════════ -->
    <nav class="eden-nav">
        <div class="eden-nav-left">
            <div class="eden-nav-logo">
                <!-- Icône feuille orange (style WoodNest) -->
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/>
                </svg>
            </div>
            <div class="eden-nav-title">
                <h1>École Eden</h1>
                <p>Administration — Gestion des élèves</p>
            </div>
        </div>

        <div class="eden-nav-right">
            <!-- Compteur d'élèves -->
            <div class="eden-count">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
                {{ $eleves->count() }} élève(s)
            </div>

            <!-- Bouton Ajouter (Orange) -->
            <a href="{{ url('/admin/eleves/ajouter') }}" class="btn-eden">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"/>
                    <line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                Ajouter un élève
            </a>
        </div>
    </nav>

    <!-- ═══════════════════════════════════════════
         CONTENU PRINCIPAL
         ═══════════════════════════════════════════ -->
    <main class="eden-content">

        {{-- Bandeau de succès --}}
        @if (session('success'))
            <div class="eden-success">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
                <span class="fw-semibold">{{ session('success') }}</span>
            </div>
        @endif

        {{-- Titre de section --}}
        <div class="eden-section-title">
            <h2>Liste des élèves</h2>
            <p>Consulte et recherche les élèves de l'établissement.</p>
        </div>

        {{-- Barre de recherche + retour --}}
        <div class="eden-toolbar">
            <div class="eden-search">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input
                    type="search"
                    id="recherche"
                    placeholder="Rechercher un élève..."
                    oninput="filtrerEleves()"
                />
                <button type="button" class="eden-search-reset" id="resetRecherche" onclick="resetRecherche()" title="Effacer">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>

            <a href="/admin" class="btn-eden-outline">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"/>
                    <polyline points="12 19 5 12 12 5"/>
                </svg>
                Retour au tableau de bord
            </a>
        </div>

        {{-- Tableau --}}
        <div class="eden-table-wrap">
            <div class="table-responsive">
                <table class="eden-table">
                    <thead>
                        <tr>
                            <th>Matricule</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Classe</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody id="listeEleves">
                        @forelse ($eleves as $eleve)
                            <tr>
                                <td>{{ $eleve->matricule }}</td>
                                <td>{{ $eleve->last_name }}</td>
                                <td>{{ $eleve->first_name }}</td>
                                <td>{{ $eleve->class_name }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ url('/admin/eleves/' . $eleve->id . '/modifier') }}"
                                           class="action-btn edit"
                                           title="Modifier">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M12 20h9"/>
                                                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>
                                            </svg>
                                        </a>

                                        <form action="{{ url('/admin/eleves/' . $eleve->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Supprimer cet élève ?');"
                                              class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="action-btn delete"
                                                    title="Supprimer">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="3 6 5 6 21 6"/>
                                                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                                    <path d="M10 11v6"/>
                                                    <path d="M14 11v6"/>
                                                    <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="d-flex flex-column align-items-center gap-3">
                                        <div class="empty-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                                <circle cx="9" cy="7" r="4"/>
                                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                            </svg>
                                        </div>
                                        <p class="fw-semibold mb-0" style="color:#ffffff;">Aucun élève enregistré pour le moment.</p>
                                        <p class="mb-0" style="font-size:13px;color:#94a3b8;max-width:320px;">
                                            Les élèves ajoutés apparaîtront ici automatiquement.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Bootstrap JS (CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function filtrerEleves() {
            const recherche = document
                .getElementById('recherche')
                .value
                .toLowerCase();

            let visible = 0;

            document.querySelectorAll('#listeEleves tr').forEach(ligne => {
                const match = ligne.textContent.toLowerCase().includes(recherche);
                ligne.style.display = match ? '' : 'none';
                if (match) visible++;
            });

            // Affiche / masque le bouton reset
            const resetBtn = document.getElementById('resetRecherche');
            resetBtn.classList.toggle('visible', recherche.length > 0);

            // Gestion du message "aucun résultat"
            const tbody = document.getElementById('listeEleves');
            const emptyRow = document.getElementById('emptySearchRow');

            if (visible === 0 && recherche !== '' && !emptyRow) {
                const tr = document.createElement('tr');
                tr.id = 'emptySearchRow';
                tr.innerHTML = `
                    <td colspan="5" class="text-center py-5">
                        <div class="d-flex flex-column align-items-center gap-3">
                            <div class="empty-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8"/>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                                </svg>
                            </div>
                            <p class="fw-semibold mb-0" style="color:#ffffff;">Aucun élève ne correspond à votre recherche.</p>
                            <p class="mb-0" style="font-size:13px;color:#94a3b8;">Essayez avec un autre mot-clé.</p>
                        </div>
                    </td>
                `;
                tbody.appendChild(tr);
            } else if ((visible > 0 || recherche === '') && emptyRow) {
                emptyRow.remove();
            }
        }

        function resetRecherche() {
            document.getElementById('recherche').value = '';
            filtrerEleves();
            document.getElementById('recherche').focus();
        }
    </script>
</body>
</html>