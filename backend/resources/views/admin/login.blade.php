<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | AMAHRI Admin</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: #141414;
            color: #f5f1e7;
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            padding: 40px;
            background: #1e1e1e;
            border: 1px solid #3b3428;
            border-radius: 16px;
        }

        .logo {
            color: #c4a46d;
            font-family: Georgia, serif;
            font-size: 36px;
            letter-spacing: 7px;
            text-align: center;
        }

        h2 {
            text-align: center;
            font-size: 22px;
            margin: 30px 0;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 14px;
            margin-bottom: 22px;
            background: #292929;
            color: white;
            border: 1px solid #444;
            border-radius: 8px;
        }

        input:focus {
            outline: 2px solid #c4a46d;
        }

        button {
            width: 100%;
            padding: 15px;
            background: #c4a46d;
            color: #141414;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #dcc08b;
        }

        .error {
            color: #ff9b9b;
            margin-bottom: 20px;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <main class="login-card">

        <div class="logo">AMAHRI</div>

        <h2>Espace administrateur</h2>

        @if ($errors->any())
            <div class="error" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login') }}">

            @csrf

            <label for="email">Adresse e-mail</label>

            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                autocomplete="username"
                required
            >

            <label for="password">Mot de passe</label>

            <input
                type="password"
                id="password"
                name="password"
                autocomplete="current-password"
                required
            >

            <button type="submit">
                Se connecter
            </button>

        </form>

    </main>

</body>
</html>