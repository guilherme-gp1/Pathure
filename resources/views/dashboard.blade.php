<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Nexus — Pathure</title>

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

        .footer-pixel {
            background: #000;
            /* FUNDO PRETO */
            padding: 60px 90px;
            text-align: center;
            position: relative;
            border-top: 3px solid #111;
            overflow: hidden;
        }

        /* Borda neon animada */
        .footer-pixel::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, #00eaff, #ff00ff, #ff6ec7);
            background-size: 300%;
            animation: neonMove 5s linear infinite;
        }

        @keyframes neonMove {
            0% {
                background-position: 0%;
            }

            100% {
                background-position: 300%;
            }
        }

        /* Logo no footer *

        /* Divisor neon */
        .divider {
            width: 720px;
            height: 4px;
            background: linear-gradient(90deg, #ff00ff, #00eaff, #ff6ec7);
            margin: 25px auto;
            border-radius: 10px;
            filter: drop-shadow(0 0 10px #00eaff);
        }

        /* Navegação */
        .footer-nav {
            display: flex;
            justify-content: center;
            gap: 45px;
            flex-wrap: wrap;
        }

        .footer-nav a {
            font-family: "VT323";
            font-size: 28px;
            color: #fff;
            text-decoration: none;
            transition: 0.2s;
        }

        /* Hover individual por cor */
        .hover-blue:hover {
            color: #00eaff;
            text-shadow: 0 0 10px #00eaff, 0 0 20px #00eaff, 0 0 30px #00eaff;
        }

        .hover-purple:hover {
            color: #ff00ff;
            text-shadow: 0 0 10px #b700ff, 0 0 20px #b700ff, 0 0 30px #b700ff;
        }

        .hover-pink:hover {
            color: #ff6ec7;
            text-shadow: 0 0 10px #ff6ec7, 0 0 20px #ff6ec7, 0 0 30px #ff6ec7;
        }

        /* Ícones estilo pixel redes sociais */
        .pixel-icons {
            margin-top: 35px;
            display: flex;
            justify-content: center;
            gap: 20px;
        }

        .pixel-icons .icon-link i {
            font-size: 30px;
            color: #fff;
            transition: 0.2s;
            filter: drop-shadow(0 0 8px #00eaff);
        }

        .pixel-icons .icon-link:hover i {
            color: #ff6ec7;
            transform: scale(1.15);
            filter: drop-shadow(0 0 12px #ff00ff);
        }

        /* Copy */
        .copy {
            margin-top: 40px;
            font-size: 22px;
            color: #bdbdbd;
        }

        /* Glow decorativo atrás */
        .footer-glow {
            position: absolute;
            top: -50px;
            left: 50%;
            width: 350px;
            height: 350px;
            transform: translateX(-50%);
            background: radial-gradient(circle, rgba(255, 0, 255, 0.25), transparent 70%);
            filter: blur(80px);
            pointer-events: none;

            background: #0b0f19;
gap: 25px;
}
.sidebar a {
width: 45px;
height: 45px;
background: linear-gradient(135deg, #2cd4ff, #9b3dff);
border-radius: 12px;
display: flex;
justify-content: center;
align-items: center;
color: #fff;
text-decoration: none;
font-size: 20px;
}
.hero {
margin-left: 110px;
padding: 120px 60px;
display: flex;
justify-content: space-between;
align-items: center;
}
.hero-text {
max-width: 650px;
}
.hero-buttons .btn-primary {
background: linear-gradient(90deg, #2cd4ff, #9b3dff);
border: none;
padding: 10px 25px;
font-size: 18px;
border-radius: 10px;
}
.hero-buttons .btn-outline-light {
border-radius: 10px;
padding: 10px 25px;
font-size: 18px;
}
.card-custom {
background: #0f1424;
border-radius: 18px;
padding: 25px;
transition: 0.25s;
}
.card-custom:hover {
transform: translateY(-5px);
background: #131a2d;
}
.icon-box {
width: 60px;
height: 60px;
border-radius: 15px;
background: linear-gradient(135deg, #2cd4ff, #9b3dff);
display: flex;
justify-content: center;
align-items: center;
font-size: 26px;
color: #fff;
        }
            
    </style>
</head>

<body>



<div class="sidebar">
<a href="#">🏠</a>
<a href="#">🎮</a>
<a href="#">🏆</a>
<a href="#">👤</a>
<a href="#">💬</a>
</div>


<section class="hero">
<div class="hero-text">
<h1 class="gradient-title display-4 fw-bold">Explore o Futuro da Tecnologia</h1>
<p class="mt-3 lead">Bem-vindo ao seu novo mundo digital. Inovação, design moderno e tecnologia se encontram aqui.
Descubra ferramentas avançadas que levam suas ideias para o próximo nível.</p>
<div class="hero-buttons mt-4">
<a class="btn btn-primary" href="#">Começar Agora</a>
<a class="btn btn-outline-light ms-2" href="#">Saiba Mais</a>
</div>
</div>


<div class="hero-image card-custom text-center" style="width: 380px; height: 300px; display: flex; align-items:center; justify-content:center;">
<h3 class="gradient-title">Seu Projeto</h3>
<p class="text-light">Uma visão moderna para sua ideia</p>
</div>
</section>


<section class="mt-5" style="margin-left: 110px; padding: 20px 60px;">
<h2 class="gradient-title fw-bold mb-4">Nossas Soluções</h2>


<div class="row g-4">
<div class="col-md-4">
<div class="card-custom">
<div class="icon-box mb-3">📘</div>
<h4 class="fw-bold">Aprenda Jogando</h4>
<p>Ensine e aprenda probabilidades e estratégia com diversão e simplicidade.</p>
</div>
</div>
<div class="col-md-4">
<div class="card-custom">
<div class="icon-box mb-3">🌆</div>
<h4 class="fw-bold">Cenário Futurista</h4>
<p>Ambiente totalmente inspirado no futuro, moderno e imersivo.</p>
</div>
</div>
<div class="col-md-4">
<div class="card-custom">
<div class="icon-box mb-3">🛡️</div>
<h4 class="fw-bold">Situações e Desafios</h4>
<p>Teste suas habilidades analisando decisões e caminhos estratégicos.</p>
</div>
</div>
</div>
</section>
    <!-- Sidebar -->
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


    <footer class="footer-pixel">

        <div class="footer-glow"></div>

        <!-- Logo no lugar do título -->
        <div class="footer-logo">
            <img src="logo.png" alt="PATHURE Logo">
        </div>

        <div class="divider"></div>

        <nav class="footer-nav">
            <a href="dashboard" class="hover-blue">Home</a>
            <a href="jogo" class="hover-blue">Jogo</a>
            <a href="tabela" class="hover-purple">Colocação</a>
            <a href="profile" class="hover-pink">Perfil</a>
            <a href="#" class="hover-pink">Suporte</a>
        </nav>

        <div class="pixel-icons">
            <a href="https://www.facebook.com" class="icon-link" target="_blank" rel="noopener noreferrer">
                <i class="bi bi-facebook"></i>
            </a>
            <a href="https://www.twitter.com" class="icon-link" target="_blank" rel="noopener noreferrer">
                <i class="bi bi-twitter"></i>
            </a>
            <a href="https://www.instagram.com" class="icon-link" target="_blank" rel="noopener noreferrer">
                <i class="bi bi-instagram"></i>
            </a>
            <a href="https://www.discord.com" class="icon-link" target="_blank" rel="noopener noreferrer">
                <i class="bi bi-discord"></i>
            </a>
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
