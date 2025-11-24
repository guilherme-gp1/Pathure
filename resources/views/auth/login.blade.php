<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PATHURE - Acesso</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #0a0a1a;
            color: #e0e0ff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            overflow: hidden;
            position: relative;
        }

        /* Efeito de fundo com partículas */
        .background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: 
                radial-gradient(circle at 20% 50%, rgba(65, 10, 120, 0.2) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(10, 30, 80, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 40% 80%, rgba(40, 10, 100, 0.2) 0%, transparent 50%);
        }

        .particle {
            position: absolute;
            background-color: rgba(100, 60, 200, 0.5);
            border-radius: 50%;
            animation: float 15s infinite linear;
        }

        @keyframes float {
            0% {
                transform: translateY(0) translateX(0);
                opacity: 0;
            }
            10% {
                opacity: 0.7;
            }
            90% {
                opacity: 0.7;
            }
            100% {
                transform: translateY(-100vh) translateX(100px);
                opacity: 0;
            }
        }

        .container {
            width: 100%;
            max-width: 420px;
            padding: 30px;
            background: rgba(10, 15, 35, 0.7);
            border-radius: 12px;
            box-shadow: 0 0 30px rgba(80, 20, 180, 0.4);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(100, 60, 200, 0.3);
            position: relative;
            overflow: hidden;
        }

        .container::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                45deg,
                transparent,
                rgba(138, 43, 226, 0.1),
                transparent
            );
            transform: rotate(45deg);
            animation: shine 8s infinite linear;
        }

        @keyframes shine {
            0% {
                transform: rotate(45deg) translateX(-100%);
            }
            100% {
                transform: rotate(45deg) translateX(100%);
            }
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo h1 {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(90deg, #6a11cb, #2575fc);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-shadow: 0 0 10px rgba(106, 17, 203, 0.5);
            letter-spacing: 2px;
        }

        .logo p {
            font-size: 0.9rem;
            color: #a0a0ff;
            margin-top: 5px;
            letter-spacing: 1px;
        }

        .input-group {
            margin-bottom: 20px;
            position: relative;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.9rem;
            color: #b0b0ff;
        }

        .input-group input {
            width: 100%;
            padding: 12px 15px;
            background: rgba(15, 20, 45, 0.7);
            border: 1px solid rgba(100, 60, 200, 0.5);
            border-radius: 6px;
            color: #e0e0ff;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .input-group input:focus {
            outline: none;
            border-color: #6a11cb;
            box-shadow: 0 0 10px rgba(106, 17, 203, 0.5);
        }

        .input-group input::placeholder {
            color: #6060a0;
        }

        .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            font-size: 0.9rem;
        }

        .remember {
            display: flex;
            align-items: center;
        }

        .remember input {
            margin-right: 8px;
        }

        .forgot {
            color: #6a11cb;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .forgot:hover {
            color: #2575fc;
            text-shadow: 0 0 5px rgba(37, 117, 252, 0.5);
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(90deg, #6a11cb, #2575fc);
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .login-btn:hover {
            background: linear-gradient(90deg, #5a0db5, #1c65e0);
            box-shadow: 0 0 15px rgba(106, 17, 203, 0.7);
            transform: translateY(-2px);
        }

        .login-btn:active {
            transform: translateY(0);
        }

        .register {
            text-align: center;
            margin-top: 25px;
            font-size: 0.9rem;
        }

        .register a {
            color: #6a11cb;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .register a:hover {
            color: #2575fc;
            text-shadow: 0 0 5px rgba(37, 117, 252, 0.5);
        }

        .scan-line {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, #6a11cb, transparent);
            animation: scan 3s infinite linear;
        }

        @keyframes scan {
            0% {
                top: 0;
            }
            100% {
                top: 100%;
            }
        }

        .terminal-code {
            position: absolute;
            bottom: 10px;
            right: 10px;
            font-family: 'Courier New', monospace;
            font-size: 0.7rem;
            color: rgba(100, 60, 200, 0.7);
        }

        @media (max-width: 480px) {
            .container {
                margin: 20px;
                padding: 20px;
            }
            
            .logo h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
        <form method="POST" action="{{ route('login') }}">
        @csrf
    <div class="background" id="particles"></div>
    
    <div class="container">
        <div class="scan-line"></div>
        
        <div class="logo">
            <h1>PROTOCOLO PATHURE</h1>
            <p>TERMINAL DE ACESSO v2.4.7</p>
        </div>
        
        <form id="loginForm">
            <div class="input-group">
                <label for="username">IDENTIFICAÇÃO</label>
                <input type="email" id="email" name="email" placeholder="Digite seu ID" required>
            </div>
            
            <div class="input-group">
                <label for="password">CÓDIGO DE ACESSO</label>
                <input type="password" id="password" name="password" placeholder="Digite seu código" required>
            </div>
            
            <div class="options">
                <div class="remember">
                    <input type="checkbox" id="remember">
                    <label for="remember">Lembrar-me</label>
                </div>
                <a href="#" class="forgot">Código esquecido?</a>
            </div>
            
            <button type="submit" class="login-btn">ACESSAR PATHURE</button>
            
            <div class="register">
                <p>Novo no Nexus? <a href="#">Registrar identidade</a></p>
            </div>
        </form>
    
    </div>
    </form>
</body>
</html>