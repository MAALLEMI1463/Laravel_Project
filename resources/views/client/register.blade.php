<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Client</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 16px;
            padding: 40px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.4);
        }

        .card h2 {
            color: #fff;
            text-align: center;
            font-size: 26px;
            margin-bottom: 8px;
        }

        .card p.subtitle {
            color: #aaa;
            text-align: center;
            font-size: 14px;
            margin-bottom: 28px;
        }

        .alert-success {
            background: rgba(39,174,96,0.2);
            border: 1px solid #27ae60;
            color: #2ecc71;
            padding: 10px 14px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .alert-error {
            background: rgba(231,76,60,0.2);
            border: 1px solid #e74c3c;
            color: #e74c3c;
            padding: 10px 14px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            color: #ccc;
            font-size: 13px;
            margin-bottom: 6px;
        }

        input {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 8px;
            color: #fff;
            font-size: 14px;
            outline: none;
            transition: border 0.3s;
        }

        input:focus {
            border-color: #e94560;
        }

        input::placeholder { color: #666; }

        .error-text {
            color: #e74c3c;
            font-size: 12px;
            margin-top: 4px;
        }

        .btn {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #e94560, #c0392b);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 8px;
            transition: opacity 0.3s;
        }

        .btn:hover { opacity: 0.88; }

        .link-row {
            text-align: center;
            margin-top: 20px;
            color: #aaa;
            font-size: 13px;
        }

        .link-row a {
            color: #e94560;
            text-decoration: none;
            font-weight: 600;
        }

        .link-row a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="card">
        <h2>🚗 Créer un compte</h2>
        <p class="subtitle">Rejoignez-nous pour réserver votre voiture</p>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('client.register.submit') }}">
            @csrf

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="Email" placeholder="exemple@email.com"
                       value="{{ old('Email') }}" required>
                @error('Email') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="Password" placeholder="Min. 6 caractères" required>
                @error('Password') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Confirmer le mot de passe</label>
                <input type="password" name="Password_confirmation" placeholder="Répéter le mot de passe" required>
            </div>

            <div class="form-group">
                <label>Téléphone</label>
                <input type="number" name="Telephone" placeholder="0555123456"
                       value="{{ old('Telephone') }}" required>
                @error('Telephone') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Adresse</label>
                <input type="text" name="Addresse" placeholder="Votre adresse complète"
                       value="{{ old('Addresse') }}" required>
                @error('Addresse') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="btn">S'inscrire</button>
        </form>

        <div class="link-row">
            Déjà un compte ? <a href="{{ route('client.login') }}">Se connecter</a>
        </div>
    </div>
</body>
</html>