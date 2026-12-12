<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion enseignant - École Eden</title>

    <!-- Bootstrap 5 (CDN) -->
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
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
            color: white;
            background: #1a2a3a;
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

        /* Carte de connexion en verre */
        .login-card {
            width: 100%;
            max-width: 430px;
            padding: 40px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 32px;
            background: rgba(15, 23, 42, 0.68);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        /* Logo feuille orange */
        .logo {
            width: 68px;
            height: 68px;
            display: grid;
            place-items: center;
            margin: 0 auto 24px;
            border-radius: 50%;
            background: rgba(251, 146, 60, 0.15);
            border: 1px solid rgba(251, 146, 60, 0.3);
        }

        .logo svg {
            width: 32px;
            height: 32px;
            fill: var(--orange);
        }

        h1 {
            font-size: 26px;
            font-weight: 600;
            text-align: center;
            color: var(--white);
            letter-spacing: -0.5px;
            margin: 0 0 8px;
        }

        .subtitle {
            color: var(--muted);
            text-align: center;
            font-size: 14px;
            margin-bottom: 32px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .form-control {
            padding: 14px 18px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.05);
            color: white;
            font-size: 14px;
            transition: border-color 0.2s ease, background 0.2s ease;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.08);
            color: white;
            border-color: var(--orange);
            box-shadow: 0 0 0 4px rgba(251, 146, 60, 0.1);
        }

        .form-control::placeholder { color: #64748b; }

        /* Bouton de connexion orange */
        .btn-login {
            width: 100%;
            padding: 14px;
            margin-top: 8px;
            border: none;
            border-radius: 16px;
            background: var(--orange);
            color: var(--navy);
            font-weight: 600;
            font-size: 14px;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .btn-login:hover {
            background: var(--orange-dark);
            color: var(--navy);
            transform: translateY(-2px);
        }

        /* Bandeau d'erreurs */
        .alert-danger {
            background: rgba(248, 113, 113, 0.1);
            border: 1px solid rgba(248, 113, 113, 0.2);
            color: #fca5a5;
            border-radius: 16px;
            font-size: 13.5px;
            padding: 14px 18px;
        }

        /* Pied de page */
        .footer {
            margin-top: 28px;
            text-align: center;
            color: var(--muted);
            font-size: 11px;
            letter-spacing: 1px;
            text-transform: uppercase;
            font-weight: 500;
        }

        /* Responsive */
        @media (max-width: 500px) {
            .login-card { padding: 28px; border-radius: 24px; }
            h1 { font-size: 22px; }
            .logo { width: 60px; height: 60px; }
        }
    </style>
</head>
<body>
    <!-- Arrière-plan brumeux -->
    <div class="bg-overlay"></div>

    <div class="login-card">

        <!-- Logo feuille -->
        <div class="logo">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/>
            </svg>
        </div>

        <h1>Espace enseignant</h1>
        <p class="subtitle">Connectez-vous pour accéder à vos classes.</p>

        {{-- Erreurs --}}
        @if($errors->any())
            <div class="alert alert-danger mb-4">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('teacher.login.submit') }}">
            @csrf

            <div class="mb-4">
                <label class="form-label">Numéro de téléphone</label>
                <input
                    type="tel"
                    name="phone"
                    class="form-control"
                    value="{{ old('phone') }}"
                    placeholder="Votre numéro de téléphone"
                    autocomplete="username"
                    required
                    autofocus
                >
            </div>

            <div class="mb-4">
                <label class="form-label">Code personnel à 6 chiffres</label>
                <input
                    type="password"
                    name="code"
                    class="form-control"
                    placeholder="••••••"
                    inputmode="numeric"
                    pattern="[0-9]{6}"
                    maxlength="6"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit" class="btn-login">
                Se connecter
            </button>
        </form>

        <div class="footer">
            École Eden · Espace enseignant
        </div>

    </div>

</body>
</html>