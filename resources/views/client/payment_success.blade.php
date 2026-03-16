<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Paiement réussi</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #1a1a2e, #0f3460);
            display: flex; align-items: center;
            justify-content: center; color: #fff;
        }
        .card {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(39,174,96,0.4);
            border-radius: 16px; padding: 50px 40px;
            text-align: center; max-width: 420px;
        }
        h1 { font-size: 32px; margin-bottom: 12px; }
        p  { color: #aaa; margin-bottom: 28px; }
        .icon { font-size: 60px; margin-bottom: 16px; }
        a {
            padding: 12px 32px;
            background: linear-gradient(135deg, #27ae60, #1e8449);
            color: #fff; border-radius: 8px;
            text-decoration: none; font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon">✅</div>
        <h1>Paiement en cours</h1>
        <p>Votre paiement est en cours de traitement. Vous recevrez une confirmation sous peu.</p>
        <a href="{{ route('client.home') }}">Retour à l'accueil</a>
    </div>
</body>
</html>