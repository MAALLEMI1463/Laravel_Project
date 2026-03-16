<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Vérification OTP</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f4f8;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .card {
            background: #fff;
            border-radius: 16px;
            padding: 48px 40px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            text-align: center;
        }

        .icon {
            font-size: 48px;
            margin-bottom: 20px;
        }

        h1 {
            font-size: 22px;
            font-weight: 700;
            color: #1a202c;
            margin-bottom: 8px;
        }

        .subtitle {
            font-size: 14px;
            color: #718096;
            margin-bottom: 32px;
            line-height: 1.6;
        }

        .subtitle strong {
            color: #4f46e5;
        }

        .alert-success {
            background: #f0fff4;
            border: 1px solid #9ae6b4;
            color: #276749;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .alert-error {
            background: #fff5f5;
            border: 1px solid #fed7d7;
            color: #c53030;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .otp-inputs {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-bottom: 24px;
        }

        .otp-inputs input {
            width: 52px;
            height: 60px;
            text-align: center;
            font-size: 24px;
            font-weight: 700;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            outline: none;
            color: #1a202c;
            transition: border-color 0.2s;
        }

        .otp-inputs input:focus {
            border-color: #4f46e5;
        }

        /* Champ hidden qui reçoit le code complet */
        #full-code { display: none; }

        .btn-verify {
            width: 100%;
            padding: 14px;
            background: #4f46e5;
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: background 0.2s;
            margin-bottom: 16px;
        }

        .btn-verify:hover { background: #4338ca; }

        .divider {
            border: none;
            border-top: 1px solid #e2e8f0;
            margin: 20px 0;
        }

        .resend-text {
            font-size: 13px;
            color: #718096;
            margin-bottom: 12px;
        }

        .btn-resend {
            background: none;
            border: 1px solid #4f46e5;
            color: #4f46e5;
            font-size: 13px;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-resend:hover {
            background: #4f46e5;
            color: #fff;
        }
    </style>
</head>
<body>
<div class="card">
    <div class="icon">📬</div>
    <h1>Vérifiez votre e-mail</h1>
    <p class="subtitle">
        Un code OTP à 6 chiffres a été envoyé à<br/>
        <strong>{{ $email }}</strong>
    </p>

    {{-- Messages --}}
    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Formulaire vérification OTP --}}
    <form action="{{ route('client.otp.verify') }}" method="POST" id="otp-form">
        @csrf
        <input type="hidden" name="Email" value="{{ $email }}">
        <input type="hidden" name="code" id="full-code">

        <div class="otp-inputs">
            <input type="text" maxlength="1" class="otp-digit" inputmode="numeric" pattern="[0-9]"/>
            <input type="text" maxlength="1" class="otp-digit" inputmode="numeric" pattern="[0-9]"/>
            <input type="text" maxlength="1" class="otp-digit" inputmode="numeric" pattern="[0-9]"/>
            <input type="text" maxlength="1" class="otp-digit" inputmode="numeric" pattern="[0-9]"/>
            <input type="text" maxlength="1" class="otp-digit" inputmode="numeric" pattern="[0-9]"/>
            <input type="text" maxlength="1" class="otp-digit" inputmode="numeric" pattern="[0-9]"/>
        </div>

        <button type="submit" class="btn-verify">Vérifier le code</button>
    </form>

    <hr class="divider"/>

    <p class="resend-text">Vous n'avez pas reçu le code ?</p>

    {{-- Formulaire renvoi OTP --}}
    <form action="{{ route('client.otp.resend') }}" method="POST">
        @csrf
        <input type="hidden" name="Email" value="{{ $email }}">
        <button type="submit" class="btn-resend">Renvoyer le code</button>
    </form>
</div>

<script>
    const digits = document.querySelectorAll('.otp-digit');
    const fullCode = document.getElementById('full-code');
    const form = document.getElementById('otp-form');

    digits.forEach((input, index) => {
        input.addEventListener('input', () => {
            // Accepter uniquement les chiffres
            input.value = input.value.replace(/[^0-9]/g, '');

            // Passer au champ suivant automatiquement
            if (input.value && index < digits.length - 1) {
                digits[index + 1].focus();
            }

            // Mettre à jour le champ caché
            fullCode.value = Array.from(digits).map(d => d.value).join('');
        });

        input.addEventListener('keydown', (e) => {
            // Retour arrière : revenir au champ précédent
            if (e.key === 'Backspace' && !input.value && index > 0) {
                digits[index - 1].focus();
            }
        });
    });

    // Vérifier que tous les champs sont remplis avant de soumettre
    form.addEventListener('submit', (e) => {
        fullCode.value = Array.from(digits).map(d => d.value).join('');
        if (fullCode.value.length < 6) {
            e.preventDefault();
            alert('Veuillez entrer les 6 chiffres du code OTP.');
        }
    });
</script>
</body>
</html>