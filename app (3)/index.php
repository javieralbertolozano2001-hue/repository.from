<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repository FromV2 | Documentation & Features</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

    <style>
        :root {
            --bg-color: #0d1117;
            --text-main: #e6edf3;
            --text-secondary: #8b949e;
            --border-color: #30363d;
            --card-bg: rgba(22, 27, 34, 0.95);
            
            --accent-blue: #58a6ff;
            --accent-purple: #bc8cff;
            --accent-green: #238636;
            --accent-orange: #d29922;
            --accent-red: #ff7b72;
            
            --transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            --shadow-sm: 0 2px 8px rgba(0,0,0,0.15);
            --shadow-md: 0 8px 30px rgba(0,0,0,0.25);
            --shadow-lg: 0 20px 60px rgba(0,0,0,0.4);
        }

        * { 
            box-sizing: border-box; 
            margin: 0; 
            padding: 0; 
            scroll-behavior: smooth; 
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* --- EFECTOS DE FONDO DINÁMICOS --- */
        .particles-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -3;
            pointer-events: none;
        }

        .particle {
            position: absolute;
            background: var(--accent-blue);
            border-radius: 50%;
            opacity: 0.1;
            animation: float 20s infinite linear;
        }

        .background-grid {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(48, 54, 61, 0.1) 1px, transparent 1px),
                linear-gradient(90deg, rgba(48, 54, 61, 0.1) 1px, transparent 1px);
            background-size: 60px 60px;
            mask-image: radial-gradient(circle at 50% 50%, black 30%, transparent 70%);
            z-index: -2;
        }

        .glow-effects {
            position: fixed;
            width: 100%;
            height: 100%;
            z-index: -1;
            pointer-events: none;
        }

        .glow-1 {
            position: absolute;
            top: 20%;
            left: 10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(88, 166, 255, 0.1) 0%, transparent 70%);
            filter: blur(60px);
            animation: pulse 8s ease-in-out infinite;
        }

        .glow-2 {
            position: absolute;
            bottom: 10%;
            right: 10%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(188, 140, 255, 0.08) 0%, transparent 70%);
            filter: blur(50px);
            animation: pulse 10s ease-in-out infinite reverse;
        }

        /* --- NAV MEJORADO --- */
        nav {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 15px 40px;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
            backdrop-filter: blur(15px);
            background: rgba(13, 17, 23, 0.85);
            border-bottom: 1px solid var(--border-color);
            transition: var(--transition);
        }

        nav.scrolled {
            padding: 10px 40px;
            background: rgba(13, 17, 23, 0.95);
            box-shadow: var(--shadow-md);
        }

        .logo {
            font-weight: 800;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            text-decoration: none;
        }

        .logo i {
            color: var(--accent-blue);
            font-size: 1.5rem;
            transition: transform 0.3s ease;
        }

        .logo:hover i {
            transform: rotate(15deg) scale(1.1);
        }

        .nav-links {
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .nav-link {
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: var(--transition);
            position: relative;
            padding: 5px 0;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--accent-blue);
            transition: width 0.3s ease;
        }

        .nav-link:hover {
            color: white;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        /* --- HERO MEJORADO --- */
        .hero-section {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 120px 20px 60px;
            position: relative;
            overflow: hidden;
        }

        .hero-badge {
            font-family: 'Fira Code', monospace;
            color: var(--accent-blue);
            margin-bottom: 20px;
            font-size: 0.9rem;
            padding: 8px 16px;
            border: 1px solid rgba(88, 166, 255, 0.3);
            border-radius: 20px;
            background: rgba(88, 166, 255, 0.05);
            backdrop-filter: blur(10px);
            animation: fadeInUp 0.8s ease;
        }

        h1 {
            font-size: clamp(2.5rem, 5vw, 4.5rem);
            margin-bottom: 1.5rem;
            letter-spacing: -2px;
            line-height: 1.1;
            background: linear-gradient(135deg, #fff 0%, #a5d6ff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            opacity: 0;
            animation: fadeInUp 0.8s ease 0.2s forwards;
            font-weight: 800;
        }

        .typing-text {
            font-size: 1.5rem;
            color: var(--text-secondary);
            margin-bottom: 40px;
            max-width: 800px;
            opacity: 0;
            animation: fadeInUp 0.8s ease 0.4s forwards;
        }

        .typing-cursor {
            display: inline-block;
            width: 3px;
            height: 1.5rem;
            background-color: var(--accent-blue);
            margin-left: 2px;
            animation: blink 1s infinite;
            vertical-align: middle;
        }

        /* --- PIPELINE ANIMATION MEJORADO --- */
        .pipeline-container {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 20px;
            margin: 40px 0;
            opacity: 0;
            animation: fadeInUp 1s ease 0.6s forwards;
        }

        .step-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 25px;
            width: 220px;
            height: 140px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .step-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--accent-blue), var(--accent-purple));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.5s ease;
        }

        .step-card:hover {
            transform: translateY(-10px);
            border-color: var(--accent-blue);
            box-shadow: var(--shadow-lg);
        }

        .step-card:hover::before {
            transform: scaleX(1);
        }

        .connector {
            width: 60px;
            height: 2px;
            background: var(--border-color);
            position: relative;
            overflow: hidden;
            display: none;
        }

        @media (min-width: 768px) {
            .connector {
                display: block;
            }
        }

        .packet {
            position: absolute;
            top: -2px;
            left: 0;
            width: 20px;
            height: 6px;
            background: var(--accent-blue);
            border-radius: 4px;
            box-shadow: 0 0 10px var(--accent-blue);
            animation: flow 2s infinite linear;
        }

        /* --- FEATURE SHOWCASE MEJORADO --- */
        .showcase-section {
            max-width: 1400px;
            margin: 0 auto;
            padding: 80px 20px;
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-header h2 {
            font-size: clamp(2rem, 4vw, 3rem);
            margin-bottom: 20px;
            background: linear-gradient(135deg, var(--accent-blue), var(--accent-purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .feature-row {
            display: grid;
            grid-template-columns: 1fr;
            gap: 50px;
            align-items: start;
            margin-bottom: 100px;
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        @media (min-width: 992px) {
            .feature-row {
                grid-template-columns: 1fr 1.2fr;
                gap: 80px;
            }
            
            .feature-row.reverse {
                grid-template-columns: 1.2fr 1fr;
            }
            
            .feature-row.reverse .feature-text {
                order: 2;
            }
            
            .feature-row.reverse .browser-mockup {
                order: 1;
            }
        }

        .feature-row.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .feature-text h2 {
            font-size: clamp(1.8rem, 3vw, 2.5rem);
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .feature-text p {
            font-size: 1.1rem;
            color: var(--text-secondary);
            margin-bottom: 25px;
        }

        /* Tech Pills */
        .tech-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .tech-pill {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            border: 1px solid transparent;
            transition: var(--transition);
        }

        .pill-blue {
            background: rgba(88, 166, 255, 0.15);
            color: var(--accent-blue);
            border-color: rgba(88, 166, 255, 0.3);
        }

        .pill-purple {
            background: rgba(188, 140, 255, 0.15);
            color: var(--accent-purple);
            border-color: rgba(188, 140, 255, 0.3);
        }

        .pill-green {
            background: rgba(35, 134, 54, 0.15);
            color: var(--accent-green);
            border-color: rgba(35, 134, 54, 0.3);
        }

        .pill-orange {
            background: rgba(210, 153, 34, 0.15);
            color: var(--accent-orange);
            border-color: rgba(210, 153, 34, 0.3);
        }

        /* Browser Mockup */
        .browser-mockup {
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-lg), 0 0 0 1px var(--border-color);
            background: #1e1e1e;
            transition: var(--transition);
            position: relative;
        }

        .browser-mockup:hover {
            transform: translateY(-5px) scale(1.01);
            box-shadow: 0 25px 80px rgba(88, 166, 255, 0.2);
        }

        .browser-header {
            background: #2d333b;
            padding: 12px 20px;
            display: flex;
            gap: 10px;
            align-items: center;
            border-bottom: 1px solid var(--border-color);
        }

        .dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            transition: transform 0.3s ease;
        }

        .browser-mockup:hover .dot {
            transform: scale(1.1);
        }

        .dot.red { background: #ff5f56; }
        .dot.yellow { background: #ffbd2e; }
        .dot.green { background: #27c93f; }

        .screenshot {
            width: 100%;
            height: auto;
            display: block;
            transition: transform 0.5s ease;
        }

        .browser-mockup:hover .screenshot {
            transform: scale(1.02);
        }

        /* Code Snippet */
        .code-snippet {
            background: #161b22;
            padding: 20px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            font-family: 'Fira Code', monospace;
            font-size: 0.9rem;
            overflow-x: auto;
            margin: 20px 0;
            box-shadow: var(--shadow-sm);
        }

        .k { color: #ff7b72; }
        .f { color: #d2a8ff; }
        .s { color: #a5d6ff; }
        .v { color: #79c0ff; }
        .c { color: #8b949e; font-style: italic; }

        /* Explanation Card */
        .doc-explain-card {
            background: rgba(30, 41, 59, 0.7);
            border-left: 3px solid var(--accent-blue);
            padding: 20px;
            border-radius: 8px;
            margin-top: 25px;
            backdrop-filter: blur(10px);
            transition: var(--transition);
        }

        .doc-explain-card:hover {
            background: rgba(30, 41, 59, 0.9);
            border-left-color: var(--accent-purple);
        }

        .doc-explain-card h4 {
            color: white;
            margin-bottom: 15px;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Stats Counter */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
            margin: 40px 0;
        }

        @media (min-width: 768px) {
            .stats-container {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        .stat-item {
            text-align: center;
            padding: 20px;
            background: var(--card-bg);
            border-radius: 12px;
            border: 1px solid var(--border-color);
            transition: var(--transition);
        }

        .stat-item:hover {
            transform: translateY(-5px);
            border-color: var(--accent-blue);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--accent-blue), var(--accent-purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 5px;
        }

        .stat-label {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 60px 20px;
            border-top: 1px solid var(--border-color);
            background: rgba(13, 17, 23, 0.7);
            backdrop-filter: blur(20px);
        }

        .cta-button {
            padding: 16px 40px;
            background: linear-gradient(135deg, var(--accent-green), #2ea043);
            color: white;
            border-radius: 8px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            transition: var(--transition);
            border: none;
            font-size: 1rem;
            box-shadow: 0 4px 20px rgba(35, 134, 54, 0.3);
            position: relative;
            overflow: hidden;
        }

        .cta-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.7s ease;
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(46, 160, 67, 0.4);
        }

        .cta-button:hover::before {
            left: 100%;
        }

        /* Scroll indicator */
        .scroll-indicator {
            position: absolute;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            color: var(--text-secondary);
            text-decoration: none;
            animation: bounce 2s infinite;
        }

        .scroll-indicator i {
            margin-top: 10px;
            font-size: 1.2rem;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        @keyframes pulse {
            0%, 100% { opacity: 0.5; transform: scale(1); }
            50% { opacity: 0.8; transform: scale(1.05); }
        }

        @keyframes flow {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(400%); }
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0; }
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            nav {
                padding: 12px 20px;
            }
            
            .nav-links {
                display: none;
            }
            
            .hero-section {
                padding: 100px 20px 40px;
            }
            
            .step-card {
                width: 100%;
                max-width: 300px;
                margin: 10px 0;
            }
            
            .pipeline-container {
                flex-direction: column;
            }
            
            .feature-text h2 {
                font-size: 1.8rem;
            }
            
            .typing-text {
                font-size: 1.2rem;
            }
        }

        /* Dark mode toggle (optional) */
        .theme-toggle {
            background: none;
            border: none;
            color: var(--text-secondary);
            font-size: 1.2rem;
            cursor: pointer;
            padding: 8px;
            border-radius: 50%;
            transition: var(--transition);
        }

        .theme-toggle:hover {
            color: white;
            background: rgba(255,255,255,0.1);
        }
    </style>
</head>
<body>

    <div class="particles-container" id="particles"></div>
    <div class="background-grid"></div>
    <div class="glow-effects">
        <div class="glow-1"></div>
        <div class="glow-2"></div>
    </div>

    <nav id="mainNav">
        <a href="#" class="logo">
            <i class="fas fa-layer-group"></i>
            <span>Repository FromV2</span>
        </a>
        
        <div class="nav-links">
            <a href="#features" class="nav-link">Características</a>
            <a href="#tech" class="nav-link">Tecnología</a>
            <a href="#demo" class="nav-link">Demo</a>
            <a href="views/dashboard.php" class="cta-button" style="padding: 10px 24px; font-size: 0.9rem;">
                Iniciar <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        
        <button class="theme-toggle" id="themeToggle">
            <i class="fas fa-moon"></i>
        </button>
    </nav>

    <section class="hero-section" id="hero">
        <div class="hero-badge animate__animated animate__fadeIn">
            @inputsystem v2.5.0
        </div>
        
        <h1>Arquitectura Integral<br><span style="background: linear-gradient(135deg, var(--accent-purple), var(--accent-blue)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">de Desarrollo</span></h1>
        
        <div class="typing-text">
            Unifica la gestión de bases de datos, el diseño de esquemas, la generación de código y el reporte de inteligencia de negocios en un solo ecosistema.
            <span class="typing-cursor"></span>
        </div>

        <div class="pipeline-container">
            <div class="step-card">
                <i class="fas fa-database" style="font-size: 2.2rem; color: var(--accent-orange); margin-bottom: 15px;"></i>
                <div>
                    <h3 style="margin: 0; color: #fff; font-size: 1.3rem;">1. Connect</h3>
                    <small style="color: var(--text-secondary);">Multi-Database Controller</small>
                </div>
                <div class="step-number">01</div>
            </div>
            
            <div class="connector"><div class="packet"></div></div>
            
            <div class="step-card">
                <i class="fas fa-project-diagram" style="font-size: 2.2rem; color: var(--accent-purple); margin-bottom: 15px;"></i>
                <div>
                    <h3 style="margin: 0; color: #fff; font-size: 1.3rem;">2. Schema</h3>
                    <small style="color: var(--text-secondary);">Visual Designer & XML</small>
                </div>
                <div class="step-number">02</div>
            </div>
            
            <div class="connector"><div class="packet" style="animation-delay: 1s"></div></div>
            
            <div class="step-card">
                <i class="fas fa-rocket" style="font-size: 2.2rem; color: var(--accent-green); margin-bottom: 15px;"></i>
                <div>
                    <h3 style="margin: 0; color: #fff; font-size: 1.3rem;">3. Deploy</h3>
                    <small style="color: var(--text-secondary);">CRUD & Reports Auto-Gen</small>
                </div>
                <div class="step-number">03</div>
            </div>
        </div>

        <div class="stats-container">
            <div class="stat-item">
                <div class="stat-number" data-count="3">0</div>
                <div class="stat-label">Motores DB</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" data-count="15">0</div>
                <div class="stat-label">Tipos de Campos</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" data-count="100">0</div>
                <div class="stat-label">% Automatizado</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" data-count="5">0</div>
                <div class="stat-label">Módulos</div>
            </div>
        </div>

        <a href="#features" class="scroll-indicator">
            Explorar Módulos
            <i class="fas fa-chevron-down"></i>
        </a>
    </section>

    <section class="showcase-section" id="features">
        <div class="section-header">
            <h2>Características Principales</h2>
            <p style="max-width: 800px; margin: 0 auto; color: var(--text-secondary);">
                Una plataforma completa para desarrollo de aplicaciones empresariales
            </p>
        </div>

        <!-- Feature 1 -->
        <div class="feature-row">
            <div class="feature-text">
                <div class="tech-pills">
                    <span class="tech-pill pill-orange">Connection Layer</span>
                    <span class="tech-pill pill-blue">Real-time</span>
                </div>
                <h2>Gestor de Bases de Datos</h2>
                <p>Panel centralizado para administrar conexiones múltiples. Soporta MySQL, PostgreSQL y SQLite. Monitorea el estado de la conexión y permite comandos DDL directos.</p>
                
                <div class="code-snippet">
                    <span class="k">class</span> <span class="v">SchemaController</span> {<br>
                    &nbsp;&nbsp;<span class="k">public function</span> <span class="f">setDatabase</span>(<span class="v">$dbName</span>) {<br>
                    &nbsp;&nbsp;&nbsp;&nbsp;<span class="k">$this</span>-><span class="v">connection</span> = <span class="k">new</span> <span class="v">PDOAdapter</span>(<span class="v">$dbName</span>);<br>
                    &nbsp;&nbsp;}<br>
                    &nbsp;&nbsp;<span class="k">public function</span> <span class="f">getTables</span>() {<br>
                    &nbsp;&nbsp;&nbsp;&nbsp;<span class="c">// Driver-agnostic table discovery</span><br>
                    &nbsp;&nbsp;&nbsp;&nbsp;<span class="k">return</span> <span class="k">$this</span>-><span class="v">connection</span>-><span class="f">fetchAll</span>(<span class="s">"SHOW TABLES"</span>);<br>
                    &nbsp;&nbsp;}<br>
                    }
                </div>
                
                <a href="#" class="cta-button" style="background: linear-gradient(135deg, var(--accent-orange), #f59e0b); margin-top: 20px;">
                    <i class="fas fa-database"></i> Probar Conector
                </a>
            </div>
            
            <div class="browser-mockup">
                <div class="browser-header">
                    <div class="dot red"></div>
                    <div class="dot yellow"></div>
                    <div class="dot green"></div>
                    <div style="margin-left: auto; color: var(--text-secondary); font-size: 0.8rem;">db-manager.localhost</div>
                </div>
                <img src="image_e498ad.png" alt="DB Manager UI" class="screenshot">
            </div>
        </div>

        <!-- Feature 2 -->
        <div class="feature-row reverse">
            <div class="browser-mockup">
                <div class="browser-header">
                    <div class="dot red"></div>
                    <div class="dot yellow"></div>
                    <div class="dot green"></div>
                    <div style="margin-left: auto; color: var(--text-secondary); font-size: 0.8rem;">schema-designer.localhost</div>
                </div>
                <img src="image_e494a9.png" alt="Schema Designer UI" class="screenshot">
            </div>
            
            <div class="feature-text">
                <div class="tech-pills">
                    <span class="tech-pill pill-blue">Visual Engine</span>
                    <span class="tech-pill pill-purple">Drag & Drop</span>
                </div>
                <h2>Diseñador de Esquema (XML)</h2>
                <p>Interfaz de arrastrar y soltar acelerada por GPU. Define tablas, columnas y relaciones foráneas visualmente. Persistencia basada en XML para desacoplar el diseño de la base de datos real.</p>
                
                <div class="doc-explain-card">
                    <h4><i class="fas fa-lightbulb"></i> Concepto: Entidad-Relación en UI</h4>
                    <p>Traducimos conceptos abstractos de base de datos a elementos visuales interactivos:</p>
                    <ul style="margin-top: 10px;">
                        <li><strong>Entidad (Tabla):</strong> Se representa como un componente flotante que contiene la definición de campos.</li>
                        <li><strong>Relación:</strong> Conexión visual dibujada en canvas que une llaves primarias con foráneas.</li>
                    </ul>
                    <p style="font-size: 0.85rem; margin-top: 10px; color: var(--accent-blue);">
                        <i class="fas fa-bolt"></i> Al dibujar una línea, el sistema genera automáticamente el CONSTRAINT FOREIGN KEY en SQL.
                    </p>
                </div>
            </div>
        </div>

        <!-- Feature 3 -->
        <div class="feature-row">
            <div class="feature-text">
                <div class="tech-pills">
                    <span class="tech-pill pill-purple">Auto-CRUD</span>
                    <span class="tech-pill pill-green">AI Assisted</span>
                </div>
                <h2>Interfaces Autogeneradas</h2>
                <p>El sistema inspecciona el esquema y construye dashboards completos. Incluye DataTables server-side, formularios modales, validación y control de tipos de datos.</p>
                
                <div class="doc-explain-card" style="border-left-color: var(--accent-purple);">
                    <h4><i class="fas fa-bolt"></i> Tipos de Campos Soportados</h4>
                    <p>El generador analiza el <code>type</code> definido en el esquema y renderiza componentes UI específicos:</p>
                    
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin-top: 15px;">
                        <div>
                            <small style="color:var(--accent-blue)">Básicos</small>
                            <ul style="font-size: 0.85rem; margin-top: 5px;">
                                <li>text, number, email</li>
                                <li>date, time, datetime</li>
                                <li>boolean (Switch)</li>
                                <li>password (Hash Auto)</li>
                            </ul>
                        </div>
                        <div>
                            <small style="color:var(--accent-green)">Avanzados</small>
                            <ul style="font-size: 0.85rem; margin-top: 5px;">
                                <li>select, select2</li>
                                <li>select_tabla (Modal AJAX)</li>
                                <li>imagen, file (Base64)</li>
                                <li>firma (Canvas JS)</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="browser-mockup">
                <div class="browser-header">
                    <div class="dot red"></div>
                    <div class="dot yellow"></div>
                    <div class="dot green"></div>
                    <div style="margin-left: auto; color: var(--text-secondary); font-size: 0.8rem;">crud-dashboard.localhost</div>
                </div>
                <img src="image_e4952a.png" alt="CRUD Dashboard UI" class="screenshot">
            </div>
        </div>

    </section>

    <section style="background: rgba(22, 27, 34, 0.5); padding: 100px 20px; text-align: center;">
        <h2 style="font-size: 2.5rem; margin-bottom: 40px;">¿Listo para comenzar?</h2>
        <p style="max-width: 600px; margin: 0 auto 40px; color: var(--text-secondary); font-size: 1.1rem;">
            Únete a cientos de desarrolladores que ya están acelerando su workflow con FromV2
        </p>
        <a href="views/dashboard.php" class="cta-button" style="font-size: 1.1rem; padding: 18px 50px;">
            <i class="fas fa-rocket"></i> Acceder a la Plataforma
        </a>
    </section>

    <footer>
        <div style="max-width: 1200px; margin: 0 auto;">
            <div style="display: grid; grid-template-columns: repeat(1, 1fr); gap: 40px; margin-bottom: 40px;">
                <div>
                    <h3 style="margin-bottom: 20px; color: white;">Repository FromV2</h3>
                    <p style="color: var(--text-secondary); max-width: 400px;">
                        Plataforma integral para desarrollo rápido de aplicaciones empresariales.
                    </p>
                </div>
                <div>
                    <h4 style="margin-bottom: 20px; color: white;">Enlaces Rápidos</h4>
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <a href="#features" style="color: var(--text-secondary); text-decoration: none; transition: var(--transition);">
                            <i class="fas fa-chevron-right" style="margin-right: 10px;"></i> Características
                        </a>
                        <a href="#" style="color: var(--text-secondary); text-decoration: none; transition: var(--transition);">
                            <i class="fas fa-chevron-right" style="margin-right: 10px;"></i> Documentación
                        </a>
                        <a href="#" style="color: var(--text-secondary); text-decoration: none; transition: var(--transition);">
                            <i class="fas fa-chevron-right" style="margin-right: 10px;"></i> API Reference
                        </a>
                    </div>
                </div>
            </div>
            
            <div style="border-top: 1px solid var(--border-color); padding-top: 30px; color: var(--text-secondary); font-size: 0.9rem;">
                <p>&copy; 2026 InputSystem Repository FromV2. Arquitectura híbrida.</p>
                <p style="margin-top: 10px; font-size: 0.8rem;">
                    <i class="fas fa-code-branch"></i> v2.5.0 | 
                    <i class="fas fa-server"></i> PHP 8.1+ | 
                    <i class="fas fa-database"></i> Multi-DB
                </p>
            </div>
        </div>
    </footer>

    <script>
        // Particles background
        function createParticles() {
            const container = document.getElementById('particles');
            const colors = ['#58a6ff', '#bc8cff', '#238636', '#d29922'];
            
            for (let i = 0; i < 50; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                
                const size = Math.random() * 6 + 2;
                const color = colors[Math.floor(Math.random() * colors.length)];
                
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                particle.style.background = color;
                particle.style.opacity = Math.random() * 0.2 + 0.05;
                particle.style.left = `${Math.random() * 100}%`;
                particle.style.top = `${Math.random() * 100}%`;
                particle.style.animationDuration = `${Math.random() * 30 + 20}s`;
                particle.style.animationDelay = `${Math.random() * 5}s`;
                
                container.appendChild(particle);
            }
        }

        // Animated counter
        function animateCounters() {
            const counters = document.querySelectorAll('.stat-number');
            
            counters.forEach(counter => {
                const target = parseInt(counter.getAttribute('data-count'));
                const duration = 2000;
                const increment = target / (duration / 16);
                let current = 0;
                
                const updateCounter = () => {
                    if (current < target) {
                        current += increment;
                        if (current > target) current = target;
                        counter.textContent = Math.floor(current);
                        requestAnimationFrame(updateCounter);
                    } else {
                        counter.textContent = target;
                    }
                };
                
                // Start animation when in viewport
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            updateCounter();
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.5 });
                
                observer.observe(counter);
            });
        }

        // Scroll animations
        function initScrollAnimations() {
            const featureRows = document.querySelectorAll('.feature-row');
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, { threshold: 0.1 });
            
            featureRows.forEach(row => observer.observe(row));
        }

        // Nav scroll effect
        function initNavScroll() {
            const nav = document.getElementById('mainNav');
            let lastScroll = 0;
            
            window.addEventListener('scroll', () => {
                const currentScroll = window.pageYOffset;
                
                if (currentScroll > 100) {
                    nav.classList.add('scrolled');
                } else {
                    nav.classList.remove('scrolled');
                }
                
                lastScroll = currentScroll;
            });
        }

        // Typewriter effect
        function typeWriter() {
            const text = "Unifica la gestión de bases de datos, el diseño de esquemas, la generación de código y el reporte de inteligencia de negocios en un solo ecosistema.";
            const typingElement = document.querySelector('.typing-text');
            const cursor = document.querySelector('.typing-cursor');
            
            if (!typingElement) return;
            
            typingElement.innerHTML = '';
            let i = 0;
            
            function type() {
                if (i < text.length) {
                    typingElement.innerHTML += text.charAt(i);
                    i++;
                    setTimeout(type, 20);
                } else {
                    cursor.style.animation = 'none';
                    setTimeout(() => {
                        cursor.style.animation = 'blink 1s infinite';
                    }, 500);
                }
            }
            
            setTimeout(type, 1000);
        }

        // Theme toggle
        function initThemeToggle() {
            const toggle = document.getElementById('themeToggle');
            const icon = toggle.querySelector('i');
            
            toggle.addEventListener('click', () => {
                document.body.classList.toggle('light-mode');
                
                if (document.body.classList.contains('light-mode')) {
                    icon.className = 'fas fa-sun';
                    // Add light mode styles here
                } else {
                    icon.className = 'fas fa-moon';
                }
            });
        }

        // Mobile menu toggle
        function initMobileMenu() {
            const nav = document.getElementById('mainNav');
            const toggle = document.createElement('button');
            toggle.innerHTML = '<i class="fas fa-bars"></i>';
            toggle.className = 'mobile-toggle';
            toggle.style.cssText = `
                background: none;
                border: none;
                color: var(--text-secondary);
                font-size: 1.5rem;
                cursor: pointer;
                display: none;
            `;
            
            nav.appendChild(toggle);
            
            // Check for mobile and show toggle
            function checkMobile() {
                if (window.innerWidth <= 768) {
                    toggle.style.display = 'block';
                    document.querySelector('.nav-links').style.display = 'none';
                } else {
                    toggle.style.display = 'none';
                    document.querySelector('.nav-links').style.display = 'flex';
                }
            }
            
            toggle.addEventListener('click', () => {
                const navLinks = document.querySelector('.nav-links');
                if (navLinks.style.display === 'flex') {
                    navLinks.style.display = 'none';
                } else {
                    navLinks.style.display = 'flex';
                    navLinks.style.flexDirection = 'column';
                    navLinks.style.position = 'absolute';
                    navLinks.style.top = '100%';
                    navLinks.style.left = '0';
                    navLinks.style.right = '0';
                    navLinks.style.background = 'var(--card-bg)';
                    navLinks.style.padding = '20px';
                    navLinks.style.borderTop = '1px solid var(--border-color)';
                }
            });
            
            window.addEventListener('resize', checkMobile);
            checkMobile();
        }

        // Initialize everything
        document.addEventListener('DOMContentLoaded', () => {
            createParticles();
            animateCounters();
            initScrollAnimations();
            initNavScroll();
            typeWriter();
            initThemeToggle();
            initMobileMenu();
            
            // Add step numbers to cards
            document.querySelectorAll('.step-card').forEach((card, index) => {
                const number = document.createElement('div');
                number.className = 'step-number';
                number.textContent = `0${index + 1}`;
                number.style.cssText = `
                    position: absolute;
                    bottom: 10px;
                    right: 15px;
                    font-size: 3rem;
                    font-weight: 800;
                    color: rgba(255,255,255,0.05);
                    line-height: 1;
                `;
                card.appendChild(number);
            });
            
            // Smooth scroll for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;
                    
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 80,
                            behavior: 'smooth'
                        });
                    }
                });
            });
        });

        // Add light mode styles (optional)
        const style = document.createElement('style');
        style.textContent = `
            .light-mode {
                --bg-color: #f8fafc;
                --text-main: #1e293b;
                --text-secondary: #64748b;
                --border-color: #e2e8f0;
                --card-bg: rgba(255, 255, 255, 0.95);
            }
            
            .light-mode .background-grid {
                background-image: 
                    linear-gradient(rgba(226, 232, 240, 0.5) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(226, 232, 240, 0.5) 1px, transparent 1px);
            }
            
            .light-mode .glow-1 {
                background: radial-gradient(circle, rgba(88, 166, 255, 0.05) 0%, transparent 70%);
            }
            
            .light-mode .glow-2 {
                background: radial-gradient(circle, rgba(188, 140, 255, 0.03) 0%, transparent 70%);
            }
            
            .light-mode nav {
                background: rgba(248, 250, 252, 0.95);
            }
            
            .light-mode .doc-explain-card {
                background: rgba(241, 245, 249, 0.7);
            }
            
            .light-mode .code-snippet {
                background: #f1f5f9;
            }
            
            .light-mode footer {
                background: rgba(248, 250, 252, 0.7);
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>