<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PATHURE- Registro</title>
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
            max-width: 480px;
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
            margin-bottom: 25px;
        }

        .logo h1 {
            font-size: 2.3rem;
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

        .progress-bar {
            width: 100%;
            height: 4px;
            background: rgba(100, 60, 200, 0.2);
            border-radius: 2px;
            margin-bottom: 25px;
            overflow: hidden;
        }

        .progress {
            height: 100%;
            background: linear-gradient(90deg, #6a11cb, #2575fc);
            width: 33%;
            border-radius: 2px;
            transition: width 0.5s ease;
        }

        .form-step {
            display: none;
            animation: fadeIn 0.5s ease;
        }

        .form-step.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .input-group {
            margin-bottom: 18px;
            position: relative;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.9rem;
            color: #b0b0ff;
        }

        .input-group input, .input-group select {
            width: 100%;
            padding: 12px 15px;
            background: rgba(15, 20, 45, 0.7);
            border: 1px solid rgba(100, 60, 200, 0.5);
            border-radius: 6px;
            color: #e0e0ff;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .input-group input:focus, .input-group select:focus {
            outline: none;
            border-color: #6a11cb;
            box-shadow: 0 0 10px rgba(106, 17, 203, 0.5);
        }

        .input-group input::placeholder {
            color: #6060a0;
        }

        .checkbox-group {
            display: flex;
            align-items: flex-start;
            margin-bottom: 20px;
        }

        .checkbox-group input {
            margin-right: 10px;
            margin-top: 3px;
        }

        .checkbox-group label {
            font-size: 0.85rem;
            color: #b0b0ff;
            line-height: 1.4;
        }

        .checkbox-group a {
            color: #6a11cb;
            text-decoration: none;
        }

        .checkbox-group a:hover {
            color: #2575fc;
            text-shadow: 0 0 5px rgba(37, 117, 252, 0.5);
        }

        .form-navigation {
            display: flex;
            justify-content: space-between;
            margin-top: 25px;
        }

        .btn {
            padding: 12px 25px;
            background: rgba(15, 20, 45, 0.7);
            border: 1px solid rgba(100, 60, 200, 0.5);
            border-radius: 6px;
            color: #e0e0ff;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn:hover {
            background: rgba(25, 30, 65, 0.8);
            border-color: #6a11cb;
        }

        .btn-primary {
            background: linear-gradient(90deg, #6a11cb, #2575fc);
            border: none;
        }

        .btn-primary:hover {
            background: linear-gradient(90deg, #5a0db5, #1c65e0);
            box-shadow: 0 0 15px rgba(106, 17, 203, 0.7);
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 0.9rem;
        }

        .login-link a {
            color: #6a11cb;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .login-link a:hover {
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

        .faction-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 10px;
        }

        .faction-option {
            border: 1px solid rgba(100, 60, 200, 0.3);
            border-radius: 6px;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .faction-option:hover {
            border-color: #6a11cb;
            background: rgba(106, 17, 203, 0.1);
        }

        .faction-option.selected {
            border-color: #2575fc;
            background: rgba(37, 117, 252, 0.1);
            box-shadow: 0 0 10px rgba(37, 117, 252, 0.3);
        }

        .faction-icon {
            font-size: 2rem;
            margin-bottom: 8px;
        }

        .faction-name {
            font-weight: 600;
            margin-bottom: 5px;
        }

        .faction-desc {
            font-size: 0.8rem;
            color: #a0a0ff;
        }

        @media (max-width: 480px) {
            .container {
                margin: 20px;
                padding: 20px;
            }
            
            .logo h1 {
                font-size: 2rem;
            }
            
            .faction-options {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    
    <form method="POST" action="{{ route('register') }}">
        @csrf
    <div class="background" id="particles"></div>
    <div class="container">
        <div class="scan-line"></div>
        
        <div class="logo">
            <h1>PATHURE</h1>
            <p>REGISTRO DE IDENTIDADE v2.4.7</p>
        </div>
        
        <div class="progress-bar">
            <div class="progress" id="progress"></div>
        </div>
        
        <form id="registerForm">
            <div class="form-step active" id="step1">
                <div class="input-group">
                    <label for="username">NOME DE USUÁRIO</label>
                    <input type="text" id="name" name="name" placeholder="Escolha um identificador" required>
                </div>
                
                <div class="input-group">
                    <label for="email">CÓDIGO DE CONTATO</label>
                    <input type="email" id="email" name="email" placeholder="seu.contato@nexus.com" required>
                </div>
                
                <div class="input-group">
                    <label for="password">SENHA DE ACESSO</label>
                    <input type="password" id="password" name="password" placeholder="Crie uma senha segura" required>
                </div>
                
                <div class="input-group">
                    <label for="confirmPassword">CONFIRMAR SENHA</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Repita a senha" required>
                </div>
                
                
                <div class="form-navigation">
                    <button type="submit" class="btn btn-primary">COMPLETAR CADASTRO</button>
                </div>
            </div>
        </form>
        
        <div class="login-link">
            <p>Já tem uma identidade? <a href="#">Acessar o Pathure</a></p>
        </div>
    
    </div>
    </form>
</body>
</html>