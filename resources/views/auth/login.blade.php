<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sistema De Gestão de horários</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            background-image: url("{{ asset('principal.jpg') }}");
            background-size: cover;
            background-position: center;
            overflow: hidden;
        }

        .overlay {
            width: 100%;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: rgba(0, 0, 0, 0.4);
        }

        .login-container {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            width: 100%;
            max-width: 400px;
            padding: 50px 40px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

      .avatar {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #c68c3c;
    padding: 3px;

    display: block;
    margin: 0 auto 15px auto;
}

        h1 {
            font-size: 22px;
            color: #222;
            margin-bottom: 5px;
            font-weight: 600;
        }

        h2 {
            font-size: 15px;
            font-weight: 300;
            margin-bottom: 30px;
            color: #666;
        }

        .input-group {
            width: 100%;
            margin-bottom: 20px;
        }

        input[type="email"],
        input[type="password"],
        input[type="text"] {
            width: 100%;
            padding: 14px;
            box-sizing: border-box;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 14px;
            background-color: #f9f9f9;
            transition: all 0.3s ease;
            outline: none;
        }

        input:focus {
            border-color: #c68c3c;
            background-color: #fff;
            box-shadow: 0 0 8px rgba(198, 140, 60, 0.2);
        }

        input.input-error {
            border-color: #e74c3c;
        }

        .error-msg {
            color: #e74c3c;
            font-size: 12px;
            text-align: left;
            margin-top: 5px;
        }

        button {
            width: 100%;
            padding: 14px;
            background-color: #c68c3c;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, background 0.3s;
            box-shadow: 0 4px 15px rgba(198, 140, 60, 0.3);
        }

        button:hover {
            background-color: #a9742f;
            transform: translateY(-2px);
        }

        button:active {
            transform: translateY(0);
        }

        .forgot-link {
            display: block;
            margin-top: 15px;
            color: #c68c3c;
            font-size: 13px;
            text-decoration: none;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        small {
            display: block;
            margin-top: 20px;
            color: #888;
            font-size: 12px;
            letter-spacing: 0.5px;
        }

       

    </style>
</head>
<body>

<div class="overlay">
    <div class="login-container">

        <img src="{{ asset('images (1).jpg') }}" alt="Usuário" class="avatar">

        <h1>INSTITUTO SUPERIOR POLITÉCNICO ALVORECER DA JUVENTUDE</h1>
        <h1>Seja bem-vindo</h1>
        <h2>Acesse sua conta de estudante</h2>

        {{-- Status de sessão (ex: reset de password) --}}
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form action="{{ route('login') }}" method="POST">
            @csrf

            {{-- Email --}}
            <div class="input-group">
                <input
                    type="email"
                    name="email"
                    placeholder="Email / Matrícula"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    class="{{ $errors->has('email') ? 'input-error' : '' }}"
                >
                @error('email')
                    <p class="error-msg">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div class="input-group">
                <input
                    type="password"
                    name="password"
                    placeholder="Senha"
                    required
                    autocomplete="current-password"
                    class="{{ $errors->has('password') ? 'input-error' : '' }}"
                >
                @error('password')
                    <p class="error-msg">{{ $message }}</p>
                @enderror
            </div>

            {{-- Remember Me --}}
            <div style="text-align:left; margin-bottom: 15px;">
                <label style="font-size:13px; color:#666; cursor:pointer;">
                    <input type="checkbox" name="remember">
                    Lembrar-me
                </label>
            </div>

            <button type="submit">Entrar no Sistema</button>

            {{-- Esqueceu a password --}}
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="forgot-link">
                    Esqueceu a senha?
                </a>
            @endif

        </form>

        <small>Emerson & Ricardo &copy; 2030</small>

    </div>
</div>

</body>
</html>