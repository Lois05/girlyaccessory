<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion - Ma Boutique</title>
    <link rel="stylesheet" href="{{ asset('admin-assets/assets/css/dashlite.css?ver=3.2.3') }}">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Nunito', sans-serif;
            margin: 0;
            padding: 20px;
        }
        .auth-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            width: 100%;
            max-width: 450px;
        }
        .auth-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 30px;
            text-align: center;
            color: white;
        }
        .auth-header h2 {
            margin-bottom: 5px;
            font-weight: 600;
        }
        .auth-header p {
            opacity: 0.9;
            margin-bottom: 0;
            font-size: 14px;
        }
        .auth-body {
            padding: 40px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-label {
            font-weight: 500;
            color: #1e2b4f;
            margin-bottom: 8px;
            display: block;
        }
        .form-control {
            border: 1px solid #e9ecef;
            border-radius: 10px;
            padding: 12px 15px;
            width: 100%;
            transition: all 0.3s;
            font-size: 14px;
        }
        .form-control:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .btn-auth {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 12px;
            color: white;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s;
            cursor: pointer;
            font-size: 16px;
        }
        .btn-auth:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        .auth-link {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        .auth-link:hover {
            text-decoration: underline;
        }
        .invalid-feedback {
            color: #dc3545;
            font-size: 13px;
            margin-top: 5px;
        }
        .custom-control {
            display: flex;
            align-items: center;
        }
        .custom-control-input {
            margin-right: 8px;
        }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="auth-header">
            <h2 class="mb-0">Connexion</h2>
            <p class="opacity-75 mb-0">Accédez à votre espace d'administration</p>
        </div>

        <div class="auth-body">
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label">Adresse email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}" required autofocus>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Mot de passe</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="custom-control">
                        <input type="checkbox" class="custom-control-input" id="remember" name="remember">
                        <label class="custom-control-label" for="remember">Se souvenir de moi</label>
                    </div>
                    @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="auth-link small">Mot de passe oublié ?</a>
                    @endif
                </div>

                <button type="submit" class="btn-auth mb-3">
                    <em class="icon ni ni-signin me-2"></em> Se connecter
                </button>

                <p class="text-center mb-0">
                    Pas encore de compte ?
                    @if(Route::has('register'))
                        <a href="{{ route('register') }}" class="auth-link">Inscrivez-vous</a>
                    @endif
                </p>
            </form>
        </div>
    </div>
</body>
</html>