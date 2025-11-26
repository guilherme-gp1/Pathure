<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus Runner - Corrida Infinita</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">

    <!-- Bootstrap (optativo, usado só para utilitários) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #0a0a2a, #1a1a4a);
            color: #e0e0ff;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            border-bottom: 1px solid rgba(100, 150, 255, 0.3);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo h1 {
            font-size: 28px;
            background: linear-gradient(90deg, #4a9fff, #8c52ff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #4a9fff, #8c52ff);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 20px;
        }

        .game-area {
            margin: 40px 0;
            position: relative;
        }

        .city-background {
            height: 400px;
            background: linear-gradient(to bottom, #0a0a2a, #1a1a4a);
            border-radius: 10px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 0 30px rgba(74, 159, 255, 0.2);
        }

        .skyline {
            position: absolute;
            bottom: 0;
            width: 100%;
            height: 200px;
            background: linear-gradient(to top, #151538, transparent);
        }

        .building {
            position: absolute;
            bottom: 0;
            width: 40px;
            background: linear-gradient(to top, #1a1a4a, #2a2a6a);
            border: 1px solid #4a4a8a;
        }

        .building:nth-child(1) {
            left: 5%;
            height: 180px;
        }

        .building:nth-child(2) {
            left: 12%;
            height: 220px;
        }

        .building:nth-child(3) {
            left: 20%;
            height: 160px;
        }

        .building:nth-child(4) {
            left: 28%;
            height: 280px;
        }

        .building:nth-child(5) {
            left: 38%;
            height: 200px;
        }

        .building:nth-child(6) {
            left: 48%;
            height: 240px;
        }

        .building:nth-child(7) {
            left: 58%;
            height: 180px;
        }

        .building:nth-child(8) {
            left: 68%;
            height: 260px;
        }

        .building:nth-child(9) {
            left: 78%;
            height: 190px;
        }

        .building:nth-child(10) {
            left: 88%;
            height: 220px;
        }

        .progress-line {
            position: absolute;
            top: 90%;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #4a9fff, #8c52ff);
            transform: translateY(-50%);
            z-index: 10;
        }

        .player {
            position: absolute;
            width: 90px;
            height: 90px;
            top: 68%;
            left: 50px;
            z-index: 30;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: left 0.1s linear, transform 0.3s ease;
            filter: drop-shadow(0 0 10px rgba(74, 159, 255, 0.7));
        }

        .player img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 50%;
        }

        .player.boost {
            animation: boostPulse 0.5s infinite alternate;
            filter: drop-shadow(0 0 15px rgba(255, 74, 74, 0.8));
        }

        .level-indicator {
            position: absolute;
            top: -10px;
            right: -10px;
            background: rgba(0, 0, 0, 0.8);
            color: white;
            border-radius: 50%;
            width: 25px;
            height: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
            border: 2px solid currentColor;
        }

        .game-stats {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            padding: 20px;
            background: rgba(20, 20, 50, 0.7);
            border-radius: 10px;
            border: 1px solid rgba(100, 150, 255, 0.2);
        }

        .stat {
            text-align: center;
        }

        .stat-value {
            font-size: 28px;
            font-weight: bold;
            color: #4a9fff;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 14px;
            color: #a0a0ff;
        }

        .controls {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
        }

        .control-btn {
            background: linear-gradient(90deg, #4a9fff, #8c52ff);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px 25px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .control-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(74, 159, 255, 0.4);
        }

        .control-btn.secondary {
            background: rgba(74, 159, 255, 0.2);
            border: 1px solid rgba(74, 159, 255, 0.5);
        }

        .control-btn.secondary:hover {
            background: rgba(74, 159, 255, 0.3);
        }

        .challenge-modal {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 600px;
            max-width: 90%;
            background: linear-gradient(135deg, #1a1a4a, #2a2a6a);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 0 40px rgba(74, 159, 255, 0.5);
            z-index: 100;
            display: none;
        }

        .challenge-modal.active {
            display: block;
            animation: fadeIn 0.5s;
        }

        .challenge-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(100, 150, 255, 0.3);
        }

        .challenge-header h2 {
            font-size: 22px;
            color: #4a9fff;
        }

        .close-btn {
            background: none;
            border: none;
            color: #a0a0ff;
            font-size: 20px;
            cursor: pointer;
            transition: color 0.3s;
        }

        .close-btn:hover {
            color: #ff4a4a;
        }

        .challenge-content {
            margin-bottom: 25px;
        }

        .challenge-content p {
            margin-bottom: 15px;
            line-height: 1.6;
            font-size: 16px;
        }

        .difficulty-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-left: 10px;
        }

        .easy {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
            border: 1px solid #28a745;
        }

        .medium {
            background: rgba(255, 193, 7, 0.2);
            color: #ffc107;
            border: 1px solid #ffc107;
        }

        .hard {
            background: rgba(220, 53, 69, 0.2);
            color: #dc3545;
            border: 1px solid #dc3545;
        }

        .options {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
            margin-top: 20px;
        }

        .option {
            background: rgba(74, 159, 255, 0.1);
            border: 1px solid rgba(74, 159, 255, 0.3);
            border-radius: 8px;
            padding: 15px;
            cursor: pointer;
            transition: all 0.3s;
            text-align: left;
            font-size: 14px;
        }

        .option:hover {
            background: rgba(74, 159, 255, 0.2);
            border-color: #4a9fff;
            transform: translateY(-2px);
        }

        .option.selected {
            background: rgba(74, 159, 255, 0.3);
            border-color: #4a9fff;
            box-shadow: 0 0 10px rgba(74, 159, 255, 0.5);
        }

        .submit-btn {
            background: linear-gradient(90deg, #4a9fff, #8c52ff);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px 25px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 20px;
            width: 100%;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(74, 159, 255, 0.4);
        }

        .submit-btn:disabled {
            background: rgba(74, 159, 255, 0.3);
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translate(-50%, -40%);
            }

            to {
                opacity: 1;
                transform: translate(-50%, -50%);
            }
        }

        @keyframes boostPulse {
            from {
                transform: scale(1);
                filter: drop-shadow(0 0 15px rgba(255, 74, 74, 0.8));
            }

            to {
                transform: scale(1.1);
                filter: drop-shadow(0 0 25px rgba(255, 74, 74, 1));
            }
        }

        .stars {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .star {
            position: absolute;
            background-color: white;
            border-radius: 50%;
        }

        .star:nth-child(1) {
            top: 10%;
            left: 15%;
            width: 2px;
            height: 2px;
        }

        .star:nth-child(2) {
            top: 25%;
            left: 70%;
            width: 1px;
            height: 1px;
        }

        .star:nth-child(3) {
            top: 40%;
            left: 40%;
            width: 3px;
            height: 3px;
        }

        .star:nth-child(4) {
            top: 60%;
            left: 85%;
            width: 1px;
            height: 1px;
        }

        .star:nth-child(5) {
            top: 75%;
            left: 30%;
            width: 2px;
            height: 2px;
        }

        .moving-light {
            position: absolute;
            width: 100px;
            height: 2px;
            background: linear-gradient(90deg, transparent, #4a9fff, transparent);
            top: 90%;
            left: 0;
            transform: translateY(-50%);
            animation: moveLight 5s linear infinite;
        }

        @keyframes moveLight {
            0% {
                left: -100px;
            }

            100% {
                left: 100%;
            }
        }

        .game-over {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(0, 0, 0, 0.8);
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            z-index: 200;
            display: none;
        }

        .game-over.active {
            display: block;
        }

        .game-over h2 {
            color: #ff4a4a;
            margin-bottom: 20px;
            font-size: 28px;
        }

        .game-over p {
            margin-bottom: 20px;
            font-size: 18px;
        }

        .current-level {
            position: absolute;
            top: 10px;
            left: 10px;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            z-index: 50;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* sidebar */
        nav.menu-lateral {
            width: 80px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
            padding: 22px 10px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.02), rgba(255, 255, 255, 0.01));
            border-right: 1px solid rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(6px);
            z-index: 1000;
            transition: width var(--transition-mid), box-shadow var(--transition-fast);
        }

        nav.menu-lateral.expanded {
            width: 250px;
        }

        /* header area of sidebar */
        .brand {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 6px 8px;
        }

        .brand .logo {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--accent-a), var(--accent-b));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.3);
            flex-shrink: 0;
        }

        .brand .brand-text {
            opacity: 0;
            transform: translateX(-6px);
            transition: opacity var(--transition-fast), transform var(--transition-fast);
            font-weight: 600;
            color: white;
            white-space: nowrap;
        }

        nav.menu-lateral.expanded .brand .brand-text {
            opacity: 1;
            transform: translateX(0);
        }

        .btn-toggle {
            margin-right: ;
            background: transparent;
            border: none;
            color: var(--muted);
            font-size: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 6px;
            cursor: pointer;
        }

        /* menu list */
        .menu-list {
            margin-top: 6px;
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 6px;
            padding: 6px;
        }

        .menu-item {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 12px;
            border-radius: 10px;
            padding: 10px;
            color: var(--muted);
            text-decoration: none;
            transition: background var(--transition-fast), color var(--transition-fast), transform var(--transition-fast);
        }

        .menu-item .ico {
            min-width: 44px;
            min-height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: transparent;
            color: var(--muted);
            font-size: 20px;
        }

        .menu-item .label {
            opacity: 0;
            transform: translateX(-6px);
            transition: opacity var(--transition-fast), transform var(--transition-fast);
            font-weight: 600;
            color: #e6eefc;
        }

        nav.menu-lateral.expanded .menu-item .label {
            opacity: 1;
            transform: translateX(0);
        }

        .menu-item:hover {
            background: linear-gradient(90deg, rgba(0, 229, 255, 0.06), rgba(180, 0, 255, 0.06));
            color: var(--accent-a);
            transform: translateX(2px);
        }

        .menu-item.active {
            background: linear-gradient(90deg, rgba(0, 229, 255, 0.10), rgba(180, 0, 255, 0.06));
            box-shadow: 0 6px 26px rgba(0, 229, 255, 0.04);
            color: var(--accent-a);
        }


    </style>
</head>

<nav class="menu-lateral collapsed-mobile" id="sidebar" aria-label="Barra lateral de navegação">
    <div class="brand" role="banner">
        <div class="logo" aria-hidden="true">
            <button class="btn-toggle" id="btnExpand" aria-expanded="false" title="Expandir menu">
                <i class="bi bi-list"></i>
            </button>
        </div>
        <div class="brand-text">Pathure</div>
    </div>

    <div class="menu-list" role="navigation" aria-label="Menu principal">
        <a href="{{ route('dashboard') }}" class="menu-item active" tabindex="0">
            <span class="ico"><i class="bi bi-house-door-fill"></i></span>
            <span class="label">Home</span>
        </a>
        <a href="{{ route('colocacao') }}" class="menu-item" tabindex="0">
            <span class="ico"><i class="bi bi-trophy-fill"></i></span>
            <span class="label">Colocação</span>
        </a>
        <a href="{{ route('game') }}" class="menu-item" tabindex="0">
            <span class="ico"><i class="bi bi-controller"></i></span>
            <span class="label">Jogo</span>
        </a>

        <a href="{{ route('profile.edit') }}" class="menu-item" tabindex="0">
            <span class="ico"><i class="bi bi-person-circle"></i></span>
            <span class="label">Perfil</span>
        </a>

        <hr style="width:100%;border:none;border-top:1px solid rgba(255,255,255,0.02);margin:10px 0;">
        <a href="#" class="menu-item" tabindex="0">
            <span class="ico"><i class="bi bi-chat-dots-fill"></i></span>
            <span class="label">Suporte</span>
        </a>
    </div>
</nav>



<body>
    <div class="container">
        <div class="game-area">
            <div class="city-background">
                <div class="stars">
                    <div class="star"></div>
                    <div class="star"></div>
                    <div class="star"></div>
                    <div class="star"></div>
                    <div class="star"></div>
                </div>

                <div class="skyline">
                    <div class="building"></div>
                    <div class="building"></div>
                    <div class="building"></div>
                    <div class="building"></div>
                    <div class="building"></div>
                    <div class="building"></div>
                    <div class="building"></div>
                    <div class="building"></div>
                    <div class="building"></div>
                    <div class="building"></div>
                </div>

                <div class="moving-light"></div>
                <div class="progress-line"></div>

                <div id="gameArea">
                    <div class="player" id="player">
                        <img src="Player.png" alt="Personagem"
                            onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iODAiIGhlaWdodD0iODAiIHZpZXdCb3g9IjAgMCA4MCA4MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iNDAiIGN5PSI0MCIgcj0iMzUiIGZpbGw9IiM0YTlmZmYiLz4KPGNpcmNsZSBjeD0iNDAiIGN5PSI0MCIgcj0iMzAiIGZpbGw9IiM4YzUyZmYiLz4KPHN2ZyB4PSIyNSIgeT0iMjUiIHdpZHRoPSIzMCIgaGVpZ2h0PSIzMCIgdmlld0JveD0iMCAwIDI0IDI0IiBmaWxsPSJ3aGl0ZSI+PHBhdGggZD0iTTEyIDJMMTUuMDkgOC4yNkwxMiA0TDEwLjM0IDYuODFMMTIgMk0yIDIyTDE1IDExTDEwIDdMMiAyMk0yMiAyMkwxNCAxMkwxOSA3TDIyIDJaIi8+PC9zdmc+Cjwvc3ZnPgo='">
                        <div class="level-indicator" id="levelIndicator">1</div>
                    </div>
                </div>
                <div class="current-level" id="currentLevel">Setor Neo-Paulista</div>
            </div>
        </div>

        <div class="game-stats">
            <div class="stat">
                <div class="stat-value" id="timeValue">00:00</div>
                <div class="stat-label">Tempo</div>
            </div>
            <div class="stat">
                <div class="stat-value" id="scoreValue">0</div>
                <div class="stat-label">Pontuação</div>
            </div>
            <div class="stat">
                <div class="stat-value" id="livesValue">3</div>
                <div class="stat-label">Vidas</div>
            </div>
            <div class="stat">
                <div class="stat-value" id="questionsValue">0</div>
                <div class="stat-label">Perguntas</div>
            </div>
        </div>

        <div class="controls">
            <button class="control-btn" id="startBtn">Iniciar Corrida</button>
            <button class="control-btn secondary" id="resetBtn">Reiniciar</button>
        </div>
    </div>

    <!-- Modal de Pergunta -->
    <div class="challenge-modal" id="questionModal">
        <div class="challenge-header">
            <h2 id="questionTitle">Pergunta <span id="questionNumber">1</span></h2>
            <span class="difficulty-badge" id="difficultyBadge">Fácil</span>
        </div>
        <div class="challenge-content">
            <p id="questionText"></p>
            <div class="options">
                <div class="option" id="option1"></div>
                <div class="option" id="option2"></div>
                <div class="option" id="option3"></div>
                <div class="option" id="option4"></div>
            </div>
        </div>
        <button class="submit-btn" id="submitAnswer" disabled>Confirmar Resposta</button>
    </div>

    <!-- Tela de Game Over -->
    <div class="game-over" id="gameOverScreen">
        <h2>Fim de Jogo!</h2>
        <p>Suas vidas acabaram.</p>
        <p>Pontuação Final: <span id="finalScore">0</span> pontos</p>
        <p>Perguntas Respondidas: <span id="finalQuestions">0</span></p>
        <button class="control-btn" id="restartBtn">Jogar Novamente</button>
    </div>

    <!-- Bootstrap JS (optativo) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>

    <script src="perguntas.js"></script>

    <script>
        // Sidebar expand/collapse
        (function() {
            const sidebar = document.getElementById('sidebar');
            const btnExpand = document.getElementById('btnExpand');
            const body = document.body;
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const main = document.getElementById('main');

            // initialize expanded state depending on viewport
            const isDesktop = () => window.innerWidth >= 900;
            let expanded = localStorage.getItem('sidebar-expanded') === 'true';

            function applyState() {
                if (isDesktop()) {
                    if (expanded) {
                        sidebar.classList.add('expanded');
                        sidebar.classList.remove('collapsed-mobile');
                        btnExpand.setAttribute('aria-expanded', 'true');
                        body.style.paddingLeft = sidebar.getBoundingClientRect().width + 'px';
                    } else {
                        sidebar.classList.remove('expanded');
                        sidebar.classList.remove('collapsed-mobile');
                        btnExpand.setAttribute('aria-expanded', 'false');
                        body.style.paddingLeft = '80px';
                    }
                } else {
                    // mobile: keep it collapsed (hidden), mobile menu toggles class
                    sidebar.classList.remove('expanded');
                    sidebar.classList.add('collapsed-mobile');
                    btnExpand.setAttribute('aria-expanded', 'false');
                    body.style.paddingLeft = 0;
                }
            }

            // initial apply
            applyState();

            // toggle expand
            btnExpand.addEventListener('click', () => {
                expanded = !expanded;
                localStorage.setItem('sidebar-expanded', expanded);
                applyState();
            });

            // mobile menu open/close
            mobileMenuBtn.addEventListener('click', () => {
                if (sidebar.classList.contains('mobile-open')) {
                    sidebar.classList.remove('mobile-open');
                    sidebar.classList.add('collapsed-mobile');
                } else {
                    sidebar.classList.add('mobile-open');
                    sidebar.classList.remove('collapsed-mobile');
                }
            });

            // close mobile sidebar when clicking outside
            main.addEventListener('click', (e) => {
                if (window.innerWidth < 900 && sidebar.classList.contains('mobile-open')) {
                    sidebar.classList.remove('mobile-open');
                    sidebar.classList.add('collapsed-mobile');
                }
            });

            // update layout on resize
            window.addEventListener('resize', applyState);
        })();

        // Theme toggle
        (function() {
            const toggle = document.getElementById('toggleTheme');
            const root = document.documentElement;
            const saved = localStorage.getItem('site-theme') || 'dark';
            root.setAttribute('data-theme', saved);

            function updateBtn() {
                const icon = toggle.querySelector('i');
                if (root.getAttribute('data-theme') === 'light') {
                    icon.className = 'bi bi-sun-fill';
                    toggle.setAttribute('title', 'Tema claro ativo. Clique para alternar.');
                } else {
                    icon.className = 'bi bi-moon-stars-fill';
                    toggle.setAttribute('title', 'Tema escuro ativo. Clique para alternar.');
                }
            }

            toggle.addEventListener('click', () => {
                const cur = root.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
                root.setAttribute('data-theme', cur);
                localStorage.setItem('site-theme', cur);
                updateBtn();
            });

            updateBtn();
        })();

        // small touches
        document.getElementById('year').textContent = new Date().getFullYear();

        // keyboard accessibility: toggle sidebar with "Ctrl+M"
        window.addEventListener('keydown', (e) => {
            if (e.ctrlKey && e.key.toLowerCase() === 'm') {
                const btn = document.getElementById('btnExpand');
                btn.click();
            }
        });
    </script>
</body>

</html>
