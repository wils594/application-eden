<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des notes - École Eden</title>

    <!-- Bootstrap 5 (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
            background: #1a2a3a;
            color: #e2e8f0;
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

        /* ── Navigation flottante (Glassmorphism) ── */
        .eden-nav {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 40px;
            padding: 16px 28px;
            margin: 20px auto;
            max-width: 1100px;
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

        /* Bouton retour */
        .eden-back-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #ffffff;
            text-decoration: none;
            flex-shrink: 0;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .eden-back-btn svg { width: 22px; height: 22px; stroke: currentColor; }
        .eden-back-btn:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateX(-2px);
            color: #ffffff;
        }

        /* ── Conteneur principal ── */
        .eden-content {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px 40px;
        }

        /* ── Cartes en verre ── */
        .eden-card {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 32px;
            padding: 32px;
            margin-bottom: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .eden-card h2 {
            margin: 0 0 24px;
            font-size: 22px;
            font-weight: 300;
            letter-spacing: -0.5px;
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .eden-card h2::before {
            content: "";
            width: 4px;
            height: 22px;
            background: #fb923c;
            border-radius: 4px;
        }

        /* ── Inputs avec icône ── */
        .eden-input-wrap { position: relative; }

        .eden-input-wrap > svg.icon-left {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            stroke: #64748b;
            pointer-events: none;
            transition: stroke 0.2s ease;
            z-index: 2;
        }

        .eden-input-wrap:focus-within > svg.icon-left { stroke: #fb923c; }

        .eden-input-wrap .form-control,
        .eden-input-wrap .form-select {
            padding-left: 46px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            font-size: 14px;
            color: #ffffff;
            padding-top: 14px;
            padding-bottom: 14px;
            box-shadow: none;
            transition: border-color 0.2s ease, background 0.2s ease;
        }

        .eden-input-wrap .form-control:focus,
        .eden-input-wrap .form-select:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: #fb923c;
            box-shadow: 0 0 0 4px rgba(251, 146, 60, 0.1);
            color: #ffffff;
        }

        .eden-input-wrap .form-control::placeholder { color: #64748b; }

        /* Select chevron personnalisé */
        .eden-input-wrap .form-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            padding-right: 46px;
            cursor: pointer;
            background-image: none;
        }

        .eden-input-wrap .form-select option {
            background: #1e293b;
            color: #ffffff;
        }

        .eden-input-wrap svg.chevron {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            stroke: #64748b;
            pointer-events: none;
            z-index: 2;
        }

        /* Fichier */
        .eden-input-wrap input[type="file"] {
            padding: 12px 16px 12px 46px;
            font-size: 13px;
            color: #94a3b8;
        }

        .eden-input-wrap input[type="file"]::file-selector-button {
            background: rgba(251, 146, 60, 0.15);
            color: #fb923c;
            border: 1px solid rgba(251, 146, 60, 0.3);
            padding: 6px 14px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 12.5px;
            margin-right: 12px;
            cursor: pointer;
            font-family: inherit;
        }

        /* Labels */
        .eden-card .form-label {
            font-size: 13px;
            font-weight: 500;
            color: #94a3b8;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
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

        /* ── Bouton principal (Orange) ── */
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
            gap: 8px;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .btn-eden:hover {
            background: #f97316;
            color: #0f172a;
            transform: translateY(-2px);
        }

        .btn-eden svg { width: 18px; height: 18px; stroke: currentColor; }

        /* ── Tableau en verre ── */
        .eden-table-wrap {
            overflow-x: auto;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .eden-table-wrap table {
            width: 100%;
            border-collapse: collapse;
        }

        .eden-table-wrap thead th {
            background: rgba(255, 255, 255, 0.04);
            color: #94a3b8;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 16px 18px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            white-space: nowrap;
        }

        .eden-table-wrap tbody td {
            padding: 16px 18px;
            font-size: 13.5px;
            color: #e2e8f0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            vertical-align: middle;
        }

        .eden-table-wrap tbody tr:last-child td { border-bottom: none; }
        .eden-table-wrap tbody tr:hover { background: rgba(255, 255, 255, 0.04); }

        /* Badge statut */
        .badge-eden {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(251, 146, 60, 0.15);
            color: #fb923c;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 600;
            border: 1px solid rgba(251, 146, 60, 0.2);
        }

        .badge-eden::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #fb923c;
        }

        /* Pagination */
        .eden-pagination {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }

        .eden-pagination .pagination {
            --bs-pagination-bg: rgba(255, 255, 255, 0.05);
            --bs-pagination-border-color: rgba(255, 255, 255, 0.1);
            --bs-pagination-color: #e2e8f0;
            --bs-pagination-hover-bg: rgba(255, 255, 255, 0.1);
            --bs-pagination-hover-color: #ffffff;
            --bs-pagination-active-bg: #fb923c;
            --bs-pagination-active-border-color: #fb923c;
            --bs-pagination-active-color: #0f172a;
        }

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
                justify-content: flex-end;
            }
        }

        @media (max-width: 600px) {
            .eden-nav { margin: 12px; padding: 14px; }
            .eden-nav-title h1 { font-size: 16px; }
            .eden-nav-title p { font-size: 11px; }
            .eden-nav-logo { width: 38px; height: 38px; }
            .eden-back-btn { width: 38px; height: 38px; }
            .eden-content { padding: 0 12px 30px; }
            .eden-card { padding: 20px; border-radius: 24px; }
            .eden-card h2 { font-size: 18px; }
            .eden-table-wrap thead th, .eden-table-wrap tbody td { padding: 12px 10px; font-size: 12.5px; }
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
                <h1>Gestion des notes</h1>
                <p>École Eden — Administration</p>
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
                    <strong>Vérifiez les informations :</strong>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- Formulaire --}}
        <div class="eden-card">
            <h2>Enregistrer une note</h2>

            <form method="POST" action="{{ route('admin.notes.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">

                    {{-- Élève --}}
                    <div class="col-md-4">
                        <label for="student_id" class="form-label">Élève</label>
                        <div class="eden-input-wrap">
                            <svg class="icon-left" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                            <select id="student_id" name="student_id" class="form-select @error('student_id') is-invalid @enderror" required>
                                <option value="">Choisir un élève</option>
                                @foreach($students as $student)
                                    <option value="{{ $student->id }}" @selected(old('student_id') == $student->id)>
                                        {{ $student->last_name }} {{ $student->first_name }}
                                    </option>
                                @endforeach
                            </select>
                            <svg class="chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 12 15 18 9"/>
                            </svg>
                        </div>
                        @error('student_id')
                            <div class="text-danger mt-2" style="font-size:12.5px;color:#f87171 !important;">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Matière --}}
                    <div class="col-md-4">
                        <label for="subject" class="form-label">Matière</label>
                        <div class="eden-input-wrap">
                            <svg class="icon-left" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                            </svg>
                            <input id="subject" name="subject" type="text"
                                   value="{{ old('subject') }}"
                                   placeholder="Ex. Mathématiques"
                                   class="form-control @error('subject') is-invalid @enderror"
                                   required>
                        </div>
                        @error('subject')
                            <div class="text-danger mt-2" style="font-size:12.5px;color:#f87171 !important;">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Note --}}
                    <div class="col-md-4">
                        <label for="grade" class="form-label">Note sur 20</label>
                        <div class="eden-input-wrap">
                            <svg class="icon-left" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            <input id="grade" type="number" name="grade"
                                   min="0" max="20" step="0.25"
                                   value="{{ old('grade') }}"
                                   placeholder="0 à 20"
                                   class="form-control @error('grade') is-invalid @enderror"
                                   required>
                        </div>
                        @error('grade')
                            <div class="text-danger mt-2" style="font-size:12.5px;color:#f87171 !important;">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Coefficient --}}
                    <div class="col-md-4">
                        <label for="coefficient" class="form-label">Coefficient</label>
                        <div class="eden-input-wrap">
                            <svg class="icon-left" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="4" y1="9" x2="20" y2="9"/>
                                <line x1="4" y1="15" x2="20" y2="15"/>
                                <line x1="10" y1="3" x2="8" y2="21"/>
                                <line x1="16" y1="3" x2="14" y2="21"/>
                            </svg>
                            <input id="coefficient" type="number" name="coefficient"
                                   min="0.01" max="20" step="0.01"
                                   value="{{ old('coefficient', 1) }}"
                                   class="form-control @error('coefficient') is-invalid @enderror"
                                   required>
                        </div>
                        @error('coefficient')
                            <div class="text-danger mt-2" style="font-size:12.5px;color:#f87171 !important;">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Trimestre --}}
                    <div class="col-md-4">
                        <label for="term" class="form-label">Trimestre</label>
                        <div class="eden-input-wrap">
                            <svg class="icon-left" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2"/>
                                <line x1="16" y1="2" x2="16" y2="6"/>
                                <line x1="8" y1="2" x2="8" y2="6"/>
                                <line x1="3" y1="10" x2="21" y2="10"/>
                            </svg>
                            <select id="term" name="term" class="form-select @error('term') is-invalid @enderror" required>
                                <option value="">Choisir</option>
                                <option value="1er trimestre" @selected(old('term') === '1er trimestre')>1er trimestre</option>
                                <option value="2e trimestre" @selected(old('term') === '2e trimestre')>2e trimestre</option>
                                <option value="3e trimestre" @selected(old('term') === '3e trimestre')>3e trimestre</option>
                            </select>
                            <svg class="chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 12 15 18 9"/>
                            </svg>
                        </div>
                        @error('term')
                            <div class="text-danger mt-2" style="font-size:12.5px;color:#f87171 !important;">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Année scolaire --}}
                    <div class="col-md-4">
                        <label for="school_year" class="form-label">Année scolaire</label>
                        <div class="eden-input-wrap">
                            <svg class="icon-left" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12 6 12 12 16 14"/>
                            </svg>
                            <input id="school_year" name="school_year" type="text"
                                   placeholder="2026-2027"
                                   value="{{ old('school_year', '2026-2027') }}"
                                   class="form-control @error('school_year') is-invalid @enderror"
                                   required>
                        </div>
                        @error('school_year')
                            <div class="text-danger mt-2" style="font-size:12.5px;color:#f87171 !important;">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Scan --}}
                    <div class="col-md-8">
                        <label for="scan" class="form-label">Scan justificatif (PDF ou image)</label>
                        <div class="eden-input-wrap">
                            <svg class="icon-left" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="17 8 12 3 7 8"/>
                                <line x1="12" y1="3" x2="12" y2="15"/>
                            </svg>
                            <input id="scan" type="file" name="scan"
                                   accept=".pdf,.jpg,.jpeg,.png"
                                   class="form-control @error('scan') is-invalid @enderror">
                        </div>
                        @error('scan')
                            <div class="text-danger mt-2" style="font-size:12.5px;color:#f87171 !important;">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Submit --}}
                    <div class="col-12 d-flex justify-content-end">
                        <button type="submit" class="btn-eden">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                            Enregistrer la note
                        </button>
                    </div>

                </div>
            </form>
        </div>

        {{-- Tableau --}}
        <div class="eden-card">
            <h2>Notes enregistrées</h2>

            <div class="eden-table-wrap table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Élève</th>
                            <th>Matière</th>
                            <th>Note / 20</th>
                            <th>Coefficient</th>
                            <th>Trimestre</th>
                            <th>Année scolaire</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($grades as $item)
                            <tr>
                                <td>{{ $item->student->last_name }} {{ $item->student->first_name }}</td>
                                <td>{{ $item->subject }}</td>
                                <td><strong style="color:#fb923c;">{{ $item->grade }}</strong></td>
                                <td>{{ $item->coefficient }}</td>
                                <td>{{ $item->term }}</td>
                                <td>{{ $item->school_year }}</td>
                                <td><span class="badge-eden">{{ $item->status }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5" style="color:#64748b;font-style:italic;">
                                    Aucune note enregistrée pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="eden-pagination">
                {{ $grades->links() }}
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>