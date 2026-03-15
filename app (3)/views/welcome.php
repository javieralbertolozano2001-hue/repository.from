<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InputSystem | DevSuite V2</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --bg-color: #0d1117;
            --text-main: #c9d1d9;
            --text-secondary: #8b949e;
            --border-color: #30363d;
            --accent-blue: #58a6ff;
            --accent-purple: #bc8cff;
            --accent-green: #238636;
            --accent-orange: #d29922;
            --card-bg: #161b22;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Helvetica, Arial, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            height: 100vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
        }

        /* --- FONDO ANIMADO --- */
        .background-grid {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background-image: linear-gradient(rgba(48, 54, 61, 0.2) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(48, 54, 61, 0.2) 1px, transparent 1px);
            background-size: 50px 50px; z-index: -1;
            mask-image: radial-gradient(circle at center, black 40%, transparent 90%);
        }

        .glow-effect {
            position: absolute; top: -150px; left: 50%; transform: translateX(-50%);
            width: 1000px; height: 500px;
            background: radial-gradient(circle, rgba(88, 166, 255, 0.15) 0%, rgba(13, 17, 23, 0) 70%);
            filter: blur(80px); z-index: -1;
        }

        /* --- HEADER --- */
        header {
            width: 100%; padding: 20px 40px; display: flex; justify-content: space-between;
            align-items: center; border-bottom: 1px solid var(--border-color);
            backdrop-filter: blur(10px); z-index: 10;
        }

        .logo { font-weight: 700; font-size: 1.3rem; color: #fff; display: flex; align-items: center; gap: 12px; }
        .logo i { color: var(--accent-blue); }
        .logo span { color: var(--accent-blue); }

        /* --- MAIN --- */
        main {
            flex: 1; display: flex; flex-direction: column; justify-content: center;
            align-items: center; text-align: center; width: 100%; max-width: 1200px; padding: 20px;
            z-index: 1;
        }

        h1 {
            font-size: 3.5rem; margin-bottom: 0.5rem;
            background: linear-gradient(120deg, #fff, #8b949e);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            letter-spacing: -1px; opacity: 0; animation: fadeUp 0.8s ease forwards;
        }

        p.subtitle {
            font-size: 1.1rem; color: var(--text-secondary); max-width: 700px; margin-bottom: 3rem;
            line-height: 1.6; opacity: 0; animation: fadeUp 0.8s ease 0.2s forwards;
        }

        /* --- PIPELINE VISUAL (Tus tarjetas originales mejoradas) --- */
        .pipeline-container {
            display: flex; align-items: center; justify-content: center; gap: 15px;
            margin-bottom: 40px; opacity: 0; animation: fadeUp 1s ease 0.4s forwards;
        }

        .step-card {
            background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 12px;
            padding: 15px; width: 200px; height: 120px; position: relative;
            display: flex; flex-direction: column; justify-content: space-between;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3); transition: transform 0.3s;
        }
        .step-card:hover { transform: translateY(-5px); border-color: var(--accent-blue); }
        .step-card h3 { font-size: 0.85rem; color: var(--text-secondary); text-align: left; display: flex; justify-content: space-between;}
        
        /* Contenido Mockup dentro de tarjetas */
        .mock-lines { display: flex; flex-direction: column; gap: 6px; }
        .line { height: 6px; background: #30363d; border-radius: 3px; width: 100%; }
        .line.w-50 { width: 50%; }
        .line.green { background: var(--accent-green); width: 30%; }
        
        .mock-code { font-family: monospace; font-size: 0.6rem; color: var(--accent-purple); text-align: left; opacity: 0.8; }
        
        .connector { width: 60px; height: 2px; background: var(--border-color); position: relative; overflow: hidden; }
        .packet {
            position: absolute; top: -2px; left: 0; width: 20px; height: 6px;
            background: var(--accent-blue); border-radius: 4px; box-shadow: 0 0 10px var(--accent-blue);
            animation: flow 2s infinite linear;
        }
        .connector.two .packet { animation-delay: 1s; background: var(--accent-green); box-shadow: 0 0 10px var(--accent-green); }

        /* --- FEATURE GRID (Los 5 Puntos Clave) --- */
        .feature-grid {
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;
            width: 100%; margin-top: 20px; opacity: 0; animation: fadeUp 0.8s ease 0.6s forwards;
        }

        .feature-item {
            background: rgba(22, 27, 34, 0.5); border: 1px solid transparent;
            padding: 20px; border-radius: 8px; text-align: left; transition: 0.2s;
        }
        .feature-item:hover { border-color: var(--border-color); background: var(--card-bg); }
        
        .f-icon { font-size: 1.5rem; margin-bottom: 15px; display: inline-block; }
        .f-title { font-size: 0.95rem; font-weight: 600; color: #fff; margin-bottom: 5px; }
        .f-desc { font-size: 0.8rem; color: var(--text-secondary); line-height: 1.4; }

        /* Colores específicos para iconos */
        .c-orange { color: var(--accent-orange); } /* DB */
        .c-green { color: var(--accent-green); }   /* CRUD */
        .c-purple { color: var(--accent-purple); } /* Reports */
        .c-blue { color: var(--accent-blue); }     /* Editor */

        /* --- BOTÓN CTA --- */
        .cta-button {
            margin-top: 50px; padding: 12px 30px; background-color: var(--accent-green);
            color: white; border: 1px solid rgba(255,255,255,0.1); border-radius: 6px;
            font-weight: 600; cursor: pointer; transition: all 0.2s; opacity: 0;
            animation: fadeUp 0.8s ease 0.8s forwards; text-decoration: none;
            display: inline-flex; align-items: center; gap: 10px;
        }
        .cta-button:hover { background-color: #2ea043; transform: scale(1.05); box-shadow: 0 0 20px rgba(46, 160, 67, 0.4); }

        @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes flow { 0% { transform: translateX(-100%); } 100% { transform: translateX(400%); } }

    </style>
</head>
<body>

    <div class="glow-effect"></div>
    <div class="background-grid"></div>

    <header>
        <div class="logo">
            <i class="fas fa-layer-group"></i>
            <div>Input<span>System</span> <small style="font-weight:400; font-size:0.8rem; color:var(--text-secondary)">v2.0</small></div>
        </div>
        <div style="font-size: 0.85rem; color: var(--text-secondary);">
            <i class="fas fa-circle" style="color:var(--accent-green); font-size:8px; margin-right:5px;"></i> Sistema Activo
        </div>
    </header>

    <main>
        <h1>Suite de Desarrollo Integral</h1>
        <p class="subtitle">
            Plataforma <strong>Low-Code / Pro-Code</strong> híbrida. Conecta bases de datos, genera interfaces inteligentes y diseña informes complejos en un solo ecosistema.
        </p>

        <div class="pipeline-container">
            <div class="step-card">
                <h3>1. DB Connect <i class="fas fa-database c-orange"></i></h3>
                <div class="db-mockup" style="display:flex; justify-content:center; align-items:center; height:100%;">
                    <i class="fas fa-server" style="font-size:2rem; color: #30363d;"></i>
                    <div style="position:absolute; bottom:15px; font-size:0.6rem; color:var(--accent-orange)">SQL Controller</div>
                </div>
            </div>

            <div class="connector"><div class="packet"></div></div>

            <div class="step-card" style="border-color: rgba(188,140,255,0.3);">
                <h3>2. Core Engine <i class="fas fa-cogs c-purple"></i></h3>
                <div class="mock-code" style="margin-top:10px;">
                    Wait(Request);<br>
                    GenUI(Schema);<br>
                    Response::JSON();
                </div>
            </div>

            <div class="connector two"><div class="packet"></div></div>

            <div class="step-card">
                <h3>3. Smart View <i class="fas fa-desktop c-blue"></i></h3>
                <div class="mock-lines" style="margin-top:15px;">
                    <div class="line"></div>
                    <div class="line w-50"></div>
                    <div class="line green" style="margin-top:10px;"></div>
                </div>
            </div>
        </div>

        <div class="feature-grid">
            
            <div class="feature-item">
                <i class="fas fa-network-wired f-icon c-orange"></i>
                <div class="f-title">Controlador BD Completo</div>
                <div class="f-desc">Conexión nativa tipo <strong>HeidiSQL</strong>. Administra tablas, vistas y queries directamente desde el navegador.</div>
            </div>

            <div class="feature-item">
                <i class="fas fa-bolt f-icon c-green"></i>
                <div class="f-title">CRUDs Inteligentes</div>
                <div class="f-desc">Generación de UI con <strong>Response Views</strong>. El sistema adapta la interfaz automáticamente según la respuesta del servidor.</div>
            </div>

            <div class="feature-item">
                <i class="fas fa-code f-icon c-blue"></i>
                <div class="f-title">IDE Full Stack</div>
                <div class="f-desc">Editor de código integrado para <strong>HTML, CSS y PHP</strong>. Personaliza la lógica de negocio sin salir del sistema.</div>
            </div>

            <div class="feature-item">
                <i class="fas fa-file-invoice f-icon c-purple"></i>
                <div class="f-title">Motor de Informes</div>
                <div class="f-desc">Diseñador tipo <strong>Crystal Reports</strong> con inyección SQL integrada para reportes complejos y exportables.</div>
            </div>

        </div>

        <a href="admin" class="cta-button">
            <span>Iniciar Entorno</span>
            <i class="fas fa-arrow-right"></i>
        </a>
    </main>

</body>
</html>