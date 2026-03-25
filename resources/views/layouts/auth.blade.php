<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Girly's Accessory</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- AOS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    
    <style>
        :root {
            --rose: #ff6b9d;
            --rose-dark: #e55b8c;
            --mauve: #9b6b9d;
            --mauve-dark: #8a5b8c;
            --gold-rose: #f7cac9;
            --cream: #fff5f5;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #fff5f5 0%, #ffe9e9 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }
        
        /* Formes flottantes */
        .floating-shape {
            position: absolute;
            background: linear-gradient(135deg, rgba(255,107,157,0.1), rgba(155,107,157,0.1));
            border-radius: 50%;
            filter: blur(60px);
            z-index: 0;
            animation: float 20s infinite;
        }
        
        .shape-1 {
            width: 300px;
            height: 300px;
            top: -150px;
            left: -150px;
            animation-delay: 0s;
        }
        
        .shape-2 {
            width: 400px;
            height: 400px;
            bottom: -200px;
            right: -200px;
            animation-delay: 5s;
        }
        
        .shape-3 {
            width: 200px;
            height: 200px;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation-delay: 10s;
        }
        
        @keyframes float {
            0% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(5%, 5%) scale(1.1); }
            66% { transform: translate(-5%, -5%) scale(0.9); }
            100% { transform: translate(0, 0) scale(1); }
        }
        
        .auth-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 40px;
            box-shadow: 0 40px 80px rgba(255,107,157,0.2);
            overflow: hidden;
            width: 100%;
            max-width: 480px;
            position: relative;
            z-index: 10;
            border: 1px solid rgba(255,255,255,0.5);
        }
        
        .auth-header {
            background: linear-gradient(135deg, var(--rose), var(--mauve));
            padding: 40px 30px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .auth-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%);
            border-radius: 50%;
            animation: rotate 30s infinite;
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .auth-logo {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 2rem;
            color: white;
            text-decoration: none;
            margin-bottom: 10px;
            display: inline-block;
        }
        
        .auth-logo span {
            color: var(--gold-rose);
        }
        
        .auth-body {
            padding: 40px;
        }
        
        .form-control {
            border: 2px solid #ffe9e9;
            border-radius: 20px;
            padding: 12px 20px;
            font-size: 0.95rem;
            transition: all 0.3s;
            background: white;
        }
        
        .form-control:focus {
            border-color: var(--rose);
            box-shadow: 0 0 0 4px rgba(255,107,157,0.1);
            outline: none;
        }
        
        .form-label {
            font-weight: 500;
            color: #2d2d2d;
            margin-bottom: 8px;
            font-size: 0.95rem;
        }
        
        .input-group-text {
            border: 2px solid #ffe9e9;
            border-radius: 20px 0 0 20px;
            background: white;
            color: var(--rose);
        }
        
        .btn-auth {
            background: linear-gradient(135deg, var(--rose), var(--mauve));
            border: none;
            border-radius: 20px;
            padding: 14px;
            color: white;
            font-weight: 600;
            font-size: 1rem;
            width: 100%;
            transition: all 0.3s;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }
        
        .btn-auth::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-auth:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 40px rgba(255,107,157,0.3);
        }
        
        .btn-auth:hover::before {
            left: 100%;
        }
        
        .auth-link {
            color: var(--rose);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .auth-link:hover {
            color: var(--mauve);
            text-decoration: underline;
        }
        
        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            color: #999;
            font-size: 0.9rem;
            margin: 20px 0;
        }
        
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 2px solid #ffe9e9;
        }
        
        .divider::before {
            margin-right: 15px;
        }
        
        .divider::after {
            margin-left: 15px;
        }
        
        .social-btn {
            width: 100%;
            border: 2px solid #ffe9e9;
            border-radius: 20px;
            padding: 12px;
            background: white;
            color: #2d2d2d;
            font-weight: 500;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .social-btn:hover {
            background: #f8f9fa;
            border-color: var(--rose);
            transform: translateY(-2px);
        }
        
        .alert {
            border-radius: 20px;
            border: none;
            padding: 15px 20px;
        }
        
        .alert-success {
            background: #e3fcef;
            color: #0b4b31;
        }
        
        .alert-danger {
            background: #ffe0e3;
            color: #a12b3a;
        }
        
        .floating-label {
            position: relative;
            margin-bottom: 20px;
        }
        
        .floating-label input {
            height: 60px;
            padding-top: 20px;
        }
        
        .floating-label label {
            position: absolute;
            top: 18px;
            left: 20px;
            color: #999;
            transition: all 0.3s;
            pointer-events: none;
            font-size: 0.95rem;
        }
        
        .floating-label input:focus ~ label,
        .floating-label input:not(:placeholder-shown) ~ label {
            top: 8px;
            font-size: 0.75rem;
            color: var(--rose);
        }
        
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #999;
            z-index: 10;
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Formes flottantes -->
    <div class="floating-shape shape-1"></div>
    <div class="floating-shape shape-2"></div>
    <div class="floating-shape shape-3"></div>
    
    <!-- Contenu principal -->
    <div class="auth-card" data-aos="fade-up">
        <div class="auth-header">
            <a href="{{ route('accueil') }}" class="auth-logo">
                Girly's <span>Accessory</span>
            </a>
            <h2 class="h4 mb-0">@yield('auth-title')</h2>
            <p class="mb-0 small opacity-75">@yield('auth-subtitle')</p>
        </div>
        
        <div class="auth-body">
            @if(session('success'))
                <div class="alert alert-success mb-4">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                </div>
            @endif
            
            @if($errors->any())
                <div class="alert alert-danger mb-4">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    @foreach($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            @endif
            
            @yield('auth-content')
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true
        });
        
        // Toggle password visibility
        document.querySelectorAll('.password-toggle').forEach(toggle => {
            toggle.addEventListener('click', function() {
                const input = this.previousElementSibling;
                const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                input.setAttribute('type', type);
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>