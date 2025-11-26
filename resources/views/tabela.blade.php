<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jogadores Futuristas</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">

    <!-- Bootstrap (optativo, usado só para utilitários) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css">

    <style>
        :root {
            --bg: #060611;
            --panel: rgba(18, 25, 50, 0.55);
            --muted: #b8c1ec;
            --accent-a: #00e5ff;
            --accent-b: #b400ff;
            --glass-border: rgba(64, 224, 208, 0.12);

            --transition-fast: 220ms;
            --transition-mid: 400ms;
            --radius-lg: 16px;
            --radius-md: 10px;
        }

        /* Light mode variables */
        :root[data-theme="light"] {
            --bg: #f7f8fc;
            --panel: rgba(255, 255, 255, 0.85);
            --muted: #4b5563;
            --accent-a: #0ea5a4;
            --accent-b: #7c3aed;
            --glass-border: rgba(124, 58, 237, 0.12);
        }

        /* base */
        * {
            box-sizing: border-box;
        }

        html,
        body {
            height: 100%;
        }

        body {
            margin: 0;
            font-family: 'Poppins', system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
            background: radial-gradient(1200px 800px at 10% 10%, rgba(0, 229, 255, 0.03), transparent),
                radial-gradient(900px 600px at 90% 90%, rgba(180, 0, 255, 0.02), transparent),
                var(--bg);
            color: var(--muted);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            padding-left: 80px;
            /* room for sidebar */
            transition: background var(--transition-mid), color var(--transition-mid);
            min-height: 100vh;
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

        /* main content */
        main.main-content {
            padding: 40px 32px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .hero {
            display: flex;
            gap: 40px;
            align-items: center;
            justify-content: space-between;
            margin-top: 12px;
            flex-wrap: wrap;
        }

        .hero-content {
            flex: 1 1 420px;
            min-width: 280px;
        }

        .hero-title {
            font-size: clamp(2rem, 4.2vw, 3.4rem);
            line-height: 1.02;
            font-weight: 800;
            margin: 0 0 12px 0;
            background: linear-gradient(90deg, var(--accent-a), var(--accent-b));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .hero-subtitle {
            margin: 0;
            color: var(--muted);
            font-weight: 400;
            line-height: 1.6;
        }

        .hero-actions {
            display: flex;
            gap: 12px;
            margin-top: 22px;
            flex-wrap: wrap;
        }

        .btn-cta {
            padding: 12px 20px;
            border-radius: 12px;
            border: 1px solid transparent;
            font-weight: 600;
            cursor: pointer;
            transition: transform var(--transition-fast), box-shadow var(--transition-fast);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.24);
            background: linear-gradient(90deg, var(--accent-a), var(--accent-b));
            color: white;
        }

        .btn-outline {
            padding: 12px 20px;
            border-radius: 12px;
            border: 1px dashed var(--glass-border);
            background: transparent;
            color: var(--muted);
            font-weight: 600;
            cursor: pointer;
            transition: all var(--transition-fast);
        }

        .visual {
            flex: 1 1 360px;
            min-width: 260px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Hologram */
        .hologram {
            width: 360px;
            height: 360px;
            border-radius: var(--radius-lg);
            background: linear-gradient(135deg, rgba(0, 229, 255, 0.04), rgba(180, 0, 255, 0.03));
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.02);
            box-shadow: 0 8px 38px rgba(0, 0, 0, 0.45), inset 0 0 60px rgba(0, 229, 255, 0.02);
            transition: transform var(--transition-mid);
        }

        .hologram:hover {
            transform: translateY(-8px) rotate(-0.6deg);
        }

        .hologram::before {
            content: "";
            position: absolute;
            inset: -30%;
            background: conic-gradient(from 120deg, rgba(0, 229, 255, 0.04), transparent 20%, rgba(180, 0, 255, 0.04), transparent 60%);
            animation: spin 14s linear infinite;
            filter: blur(18px);
            opacity: 0.9;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .hologram-inner {
            position: relative;
            z-index: 2;
            text-align: center;
            padding: 28px;
            color: var(--muted);
        }

        .hologram-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 6px;
            background: linear-gradient(90deg, var(--accent-a), var(--accent-b));
            -webkit-background-clip: text;
            color: transparent;
        }

        .hologram-sub {
            color: var(--muted);
            font-size: 0.95rem;
        }

        /* Features */
        .section-title {
            font-size: 1.8rem;
            margin: 48px 0 18px 0;
            font-weight: 800;
            background: linear-gradient(90deg, var(--accent-a), var(--accent-b));
            -webkit-background-clip: text;
            color: transparent;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 18px;
        }

        .card {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.01), rgba(255, 255, 255, 0.00));
            border-radius: 12px;
            padding: 18px;
            border: 1px solid var(--glass-border);
            transition: transform var(--transition-fast), box-shadow var(--transition-fast);
            min-height: 120px;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 38px rgba(0, 0, 0, 0.4);
            border-color: rgba(64, 224, 208, 0.18);
        }

        .card .icon {
            width: 56px;
            height: 56px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--accent-a), var(--accent-b));
            color: white;
            font-weight: 700;
            margin-bottom: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35);
        }

        .card h3 {
            margin: 0 0 8px 0;
            font-size: 1.05rem;
            color: var(--accent-a);
        }

        .card p {
            margin: 0;
            color: var(--muted);
            font-size: 0.95rem;
            line-height: 1.5;
        }

        /* footer small */
        footer {
            margin-top: 40px;
            text-align: center;
            font-size: 0.9rem;
            color: var(--muted);
        }

        /* responsive adjustments */
        @media (max-width: 900px) {
            body {
                padding-left: 0;
            }

            nav.menu-lateral {
                transform: translateX(-6px);
            }

            nav.menu-lateral.collapsed-mobile {
                position: fixed;
                left: -320px;
                top: 0;
                transition: left var(--transition-mid);
            }

            nav.menu-lateral.mobile-open {
                left: 0;
                width: 260px;
            }

            main.main-content {
                padding: 20px;
            }

            .hologram {
                width: 320px;
                height: 320px;
            }
        }

        /* small tweaks */
        .topbar {
            display: flex;
            gap: 12px;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .search {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.02);
            border-radius: 12px;
            padding: 8px 12px;
            border: 1px solid rgba(255, 255, 255, 0.02);
            color: var(--muted);
        }

        .theme-toggle {
            padding: 8px;
            border-radius: 10px;
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.03);
            color: var(--muted);
            cursor: pointer;
        }

        /* micro accessibility */
        a.menu-item {
            outline: none;
        }

        a.menu-item:focus {
            box-shadow: 0 0 0 3px rgba(0, 229, 255, 0.12);
            transform: translateX(2px);
        }

        /* Área que mantém tudo centralizado */
        .ranking-wrapper {
            width: 90%;
            max-width: 900px;
            margin: 40px auto;
            text-align: center;
        }

        /* Título com degradê futurista */
        .ranking-title {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 18px;
            background: linear-gradient(90deg, #00e5ff, #b400ff);
            -webkit-background-clip: text;
            color: transparent;
        }

        /* Tabela futurista */
        .ranking-table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(6px);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }

        /* Cabeçalho */
        .ranking-table thead {
            background: rgba(255, 255, 255, 0.06);
        }

        .ranking-table th {
            padding: 16px;
            font-size: 16px;
            color: #00eaff;
            text-transform: uppercase;
            font-weight: 600;
            border-bottom: 1px solid rgba(255, 255, 255, 0.10);
        }

        /* Linhas */
        .ranking-table td {
            padding: 14px;
            color: #e8edff;
            font-size: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            transition: 0.25s ease;
        }

        /* Hover com leve brilho futurista */
        .ranking-table tbody tr:hover {
            background: rgba(0, 234, 255, 0.06);
            transform: scale(1.01);
        }

        /* Última linha sem borda */
        .ranking-table tbody tr:last-child td {
            border-bottom: none;
        }
    </style>
</head>

<body>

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

    <!-- Tabela futurista minimalista -->
    <div class="ranking-wrapper">
        <h2 class="ranking-title">Ranking dos Jogadores</h2>

        <table class="ranking-table">
            <thead>
                <tr>
                    <th>Posição</th>
                    <th>Jogador</th>
                    <th>Pontuação</th>
                    <th>Tempo</th>
                    <th>Acertos</th>
                    <th>Level</th>
                </tr>
            </thead>

            <tbody>
                
                    @foreach ($games as $index => $game)
                    <tr>
                        <td>
                            {{ $index + 1 }}
                        </td>
                        <td>
                            Player
                        </td>
                        <td>
                            {{ $game->score }}
                        </td>
                        <td>
                            {{ $game->time_seconds }}s
                        </td>
                        <td>
                            {{ $game->questions }}
                        </td>
                        <td>
                            {{ $game->level }}
                        </td>
                        <hr>
                         </tr>
                    @endforeach
               
            </tbody>
        </table>
    </div>


    <!-- Rodapé -->
    <footer>
        <p>&copy; seja o melhor de todos | <a href="#">Home</a></p>
        <div class="social-icons">
            <a href="https://www.facebook.com" target="_blank"><i class="fab fa-facebook"></i></a>
            <a href="https://www.instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
            <a href="https://wa.me/5515999999999" target="_blank"><i class="fab fa-whatsapp"></i></a>
        </div>
    </footer>

    <!-- Bootstrap JS (optativo) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>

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
