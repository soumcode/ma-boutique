<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background-color: white;
            padding: 30px;
            border-radius: 8px;
        }

        .button {
            display: inline-block;
            padding: 12px 20px;
            background-color: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Bonjour {{ $user->name }} 👋</h1>

        <p>
            Bienvenue sur notre plateforme !
        </p>

        <p>
            Votre compte a été créé avec succès.
        </p>

        <p>
            Votre adresse email :
            <strong>{{ $user->email }}</strong>
        </p>

        <p>
            <a href="{{ url('/profil') }}" class="button">
                Accéder à mon profil
            </a>
        </p>

        <p>
            À bientôt !
        </p>

    </div>

</body>
</html>
