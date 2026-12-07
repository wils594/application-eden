<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Associer un élève à un parent - École Eden</title>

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
            max-width: 850px;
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
        .eden-content { max-width: 850px; margin: 0 auto; padding: 0 20px 40px; }

        /* ── Panneau de formulaire (BLANC) ── */
        .eden-panel {
            background: #ffffff;
            padding: 32px;
            border-radius: 32px;
            border: 1px solid rgba(0, 0, 0, 0.06);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        /* Labels */
        .eden-panel .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Inputs avec icône */
        .eden-input-wrap { position: relative; }

        .eden-input-wrap > svg.icon-left {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            stroke: #94a3b8;
            pointer-events: none;
            transition: stroke 0.2s ease;
            z-index: 2;
        }

        .eden-input-wrap:focus-within > svg.icon-left { stroke: #fb923c; }

        .eden-input-wrap .form-control,
        .eden-input-wrap .form-select {
            padding-left: 46px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            font-size: 14px;
            color: #0f172a;
            padding-top: 14px;
            padding-bottom: 14px;
            box-shadow: none;
            transition: border-color 0.2s ease, background 0.2s ease;
        }

        .eden-input-wrap .form-control:focus,
        .eden-input-wrap .form-select:focus {
            background: #ffffff;
            border-color: #fb923c;
            box-shadow: 0 0 0 4px rgba(251, 146, 60, 0.1);
            color: #0f172a;
        }

        .eden-input-wrap .form-control::placeholder { color: #94a3b8; }

        .eden-input-wrap .form-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            padding-right: 46px;
            cursor: pointer;
            background-image: none;
        }

        .eden-input-wrap svg.chevron {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            stroke: #94a3b8;
            pointer-events: none;
            z-index: 2;
        }

        /* ── Liste des élèves (BLANC) ── */
        .eden-student-list {
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            margin-top: 10px;
            max-height: 340px;
            overflow-y: auto;
            background: #f8fafc;
        }

        .eden-student {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 18px;
            margin: 0;
            border-bottom: 1px solid #e2e8f0;
            font-weight: normal;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .eden-student:last-child { border-bottom: none; }
        .eden-student:hover { background: #f1f5f9; }

        .eden-student input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #fb923c;
            cursor: pointer;
            flex-shrink: 0;
            margin: 0;
        }

        .eden-student-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .eden-student-info strong {
            font-size: 14px;
            color: #0f172a; /* Noir */
            font-weight: 600;
        }

        .eden-student-info small {
            color: #64748b;
            font-size: 12px;
            font-weight: 500;
        }

        /* ── Bandeaux ── */
        .eden-success {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(34, 197, 94, 0.1);
            color: #86efac;
            border: 1px solid rgba(34, 197, 94, 0.2);
            padding: 16px 20px;
            border-radius: 20px;
            font-size: 14px;
            margin-bottom: 24px;
        }

        .eden-success svg { width: 22px; height: 22px; stroke: #4ade80; flex-shrink: 0; }

        .eden-error {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            background: rgba(248, 113, 113, 0.1);
            color: #fca5a5;
            border: 1px solid rgba(248, 113, 113, 0.2);
            padding: 16px 20px;
            border-radius: 20px;
            font-size: 13.5px;
            margin-bottom: 24px;
        }

        .eden-error svg { width: 22px; height: 22px; stroke: #f87171; flex-shrink: 0; margin-top: 2px; }
        .eden-error strong { display: block; margin-bottom: 6px; color: #fca5a5; font-weight: 600; }
        .eden-error ul { margin: 0; padding-left: 20px; }
        .eden-error li { margin-bottom: 3px; }

        /* ── Boutons ── */
        .btn-eden {
            background: #fb923c;
            border: none;
            color: #0f172a;
            border-radius: 16px;
            padding: 14px 24px;
            font-size: 14px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .btn-eden:hover {
            background: #f97316;
            color: #0f172a;
            transform: translateY(-2px);
        }

        .btn-eden svg { width: 18px; height: 18px; stroke: currentColor; }

        .btn-eden-outline {
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 14px 24px;
            font-size: 14px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-eden-outline:hover {
            background: #e2e8f0;
            color: #0f172a;
            transform: translateY(-2px);
        }

        .btn-eden-outline svg { width: 18px; height: 18px; stroke: currentColor; }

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
                <h1>Associer un élève à un parent</h1>
                <p>Sélectionnez le parent, puis cochez les élèves.</p>
            </div>
        </div>

        <div class="eden-nav-right">
            <a href="{{ url('/admin') }}" class="eden-back-btn" title="Retour au tableau de bord">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"/>
                    <polyline points="12 19 5 12 12 5"/>
                </svg>
            </a>
        </div>
    </nav>

    <!-- ═══════════════════════════════════════════
         CONTENU PRINCIPAL
         ═══════════════════════════════════════════ -->
    <div class="eden-content">

        {{-- Succès --}}
        @if (session('success'))
            <div class="eden-success">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        {{-- Erreurs --}}
        @if ($errors->any())
            <div class="eden-error">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <div>
                    <strong>Vérifiez les informations :</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- Formulaire --}}
        <form method="POST" action="{{ route('admin.parents.associer.store') }}">
            @csrf

            <div class="eden-panel">

                {{-- Choisir un parent --}}
                <div class="mb-4">
                    <label class="form-label" for="parent_id">Choisir un parent</label>
                    <div class="eden-input-wrap">
                        <svg class="icon-left" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                        <select id="parent_id" name="parent_id" class="form-select @error('parent_id') is-invalid @enderror" required>
                            <option value="">-- Sélectionner un parent --</option>
                            @foreach ($parents as $parent)
                                <option value="{{ $parent->id }}" @selected(old('parent_id') == $parent->id)>
                                    {{ $parent->name }} — {{ $parent->email }}
                                </option>
                            @endforeach
                        </select>
                        <svg class="chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </div>
                    @error('parent_id')
                        <div class="text-danger mt-2" style="font-size:12.5px;color:#f87171 !important;">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Rechercher un élève --}}
                <div class="mb-4">
                    <label class="form-label" for="student_search">Rechercher un élève</label>
                    <div class="eden-input-wrap">
                        <svg class="icon-left" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"/>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                        <input id="student_search" type="search" placeholder="Nom, prénom ou matricule..." class="form-control">
                    </div>
                </div>

                {{-- Liste des élèves --}}
                <div class="mb-4">
                    <label class="form-label">Élèves à associer</label>
                    <p class="mb-3" style="font-size:13px;color:#64748b;">Vous pouvez sélectionner plusieurs élèves.</p>

                    <div class="eden-student-list" id="student_list">
                        @forelse ($eleves as $eleve)
                            <label class="eden-student" data-search="{{ strtolower($eleve->first_name.' '.$eleve->last_name.' '.$eleve->matricule) }}">
                                <input type="checkbox" name="student_ids[]" value="{{ $eleve->id }}" @checked(in_array($eleve->id, old('student_ids', [])))>
                                <span class="eden-student-info">
                                    <strong>{{ $eleve->last_name }} {{ $eleve->first_name }}</strong>
                                    <small>Matricule : {{ $eleve->matricule }} — Classe : {{ $eleve->class_name }}</small>
                                </span>
                            </label>
                        @empty
                            <p class="p-4 mb-0" style="color:#64748b;">Aucun élève enregistré.</p>
                        @endforelse
                    </div>
                </div>

                {{-- Actions --}}
                <div class="d-flex gap-3 mt-4 flex-wrap">
                    <button type="submit" class="btn-eden">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        Enregistrer les associations
                    </button>

                    <a href="{{ url('/admin') }}" class="btn-eden-outline">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="19" y1="12" x2="5" y2="12"/>
                            <polyline points="12 19 5 12 12 5"/>
                        </svg>
                        Retour au tableau de bord
                    </a>
                </div>

            </div>
        </form>
    </div>

    <!-- Bootstrap JS (CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const search = document.getElementById('student_search');
        const students = document.querySelectorAll('#student_list .eden-student');

        search.addEventListener('input', function () {
            const query = this.value.toLowerCase().trim();
            students.forEach(function (student) {
                student.style.display = student.dataset.search.includes(query) ? 'flex' : 'none';
            });
        });
    </script>
</body>
</html>