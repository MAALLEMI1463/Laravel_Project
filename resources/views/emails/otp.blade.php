<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Vérification Email</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f4f8;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            background: #ffffff;
            border-radius: 16px;
            padding: 48px 40px;
            max-width: 480px;
            width: 100%;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
            text-align: center;
        }

        .icon {
            width: 64px;
            height: 64px;
            background: #eef2ff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            font-size: 28px;
        }

        h1 {
            font-size: 22px;
            font-weight: 700;
            color: #1a202c;
            margin-bottom: 10px;
        }

        p.subtitle {
            font-size: 14px;
            color: #718096;
            margin-bottom: 32px;
            line-height: 1.6;
        }

        .otp-box {
            background: #f7f9fc;
            border: 2px dashed #c3dafe;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 28px;
        }

        .otp-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #a0aec0;
            margin-bottom: 10px;
        }

        .otp-code {
            font-size: 42px;
            font-weight: 800;
            letter-spacing: 12px;
            color: #4f46e5;
        }

        .expiry {
            font-size: 13px;
            color: #e53e3e;
            margin-bottom: 28px;
        }

        .expiry span {
            font-weight: 600;
        }

        .divider {
            border: none;
            border-top: 1px solid #e2e8f0;
            margin-bottom: 20px;
        }

        .footer {
            font-size: 12px;
            color: #a0aec0;
            line-height: 1.6;
        }

        .footer strong {
            color: #718096;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="icon">✉️</div>

        <h1>Vérifiez votre adresse e-mail</h1>
        <p class="subtitle">
            Utilisez le code ci-dessous pour confirmer votre inscription.<br/>
            Ne partagez ce code avec personne.
        </p>

        <div class="otp-box">
            <div class="otp-label">Votre code OTP</div>
            <div class="otp-code">{{ $code }}</div>
        </div>

        <p class="expiry">⏱ Ce code expire dans <span>10 minutes</span>.</p>

        <hr class="divider"/>

        <p class="footer">
            Si vous n'avez pas créé de compte, ignorez simplement cet e-mail.<br/>
            <strong>L'équipe support</strong>
        </p>
    </div>
</body>
</html>