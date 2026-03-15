<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página no encontrada - Error 404</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background-image: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }
        
        .error-container {
            max-width: 800px;
            width: 100%;
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .error-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(to right, #ff416c, #ff4b2b);
        }
        
        .error-code {
            font-size: 120px;
            font-weight: 800;
            color: #ff416c;
            line-height: 1;
            margin-bottom: 10px;
            text-shadow: 3px 3px 0 #f0f0f0;
        }
        
        .error-title {
            font-size: 32px;
            font-weight: 700;
            color: #333;
            margin-bottom: 15px;
        }
        
        .error-message {
            font-size: 18px;
            color: #666;
            margin-bottom: 30px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .error-icon {
            font-size: 60px;
            margin: 20px 0;
            color: #ff4b2b;
        }
        
        .action-buttons {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 30px;
        }
        
        .btn {
            display: inline-block;
            padding: 14px 28px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
        }
        
        .btn-primary {
            background: linear-gradient(to right, #ff416c, #ff4b2b);
            color: white;
            box-shadow: 0 4px 15px rgba(255, 65, 108, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(255, 65, 108, 0.4);
        }
        
        .btn-secondary {
            background-color: #f0f0f0;
            color: #333;
        }
        
        .btn-secondary:hover {
            background-color: #e0e0e0;
            transform: translateY(-3px);
        }
        
        .search-box {
            margin-top: 30px;
            display: flex;
            justify-content: center;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .search-box input {
            flex-grow: 1;
            padding: 15px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 50px 0 0 50px;
            font-size: 16px;
            outline: none;
            transition: border-color 0.3s;
        }
        
        .search-box input:focus {
            border-color: #ff416c;
        }
        
        .search-box button {
            padding: 15px 25px;
            background: linear-gradient(to right, #36d1dc, #5b86e5);
            color: white;
            border: none;
            border-radius: 0 50px 50px 0;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .search-box button:hover {
            background: linear-gradient(to right, #2bb4c0, #4a75d4);
        }
        
        .error-details {
            margin-top: 30px;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 10px;
            text-align: left;
            font-size: 14px;
            color: #666;
        }
        
        .error-details h3 {
            margin-bottom: 10px;
            color: #333;
        }
        
        .error-details code {
            background-color: #f0f0f0;
            padding: 2px 5px;
            border-radius: 3px;
            font-family: monospace;
        }
        
        .footer {
            margin-top: 40px;
            color: #888;
            font-size: 14px;
            text-align: center;
        }
        
        /* Animaciones */
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .floating {
            animation: float 3s ease-in-out infinite;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .error-code {
                font-size: 80px;
            }
            
            .error-title {
                font-size: 24px;
            }
            
            .error-message {
                font-size: 16px;
            }
            
            .error-container {
                padding: 30px 20px;
            }
            
            .action-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 300px;
            }
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-code">404</div>
        <div class="error-icon floating">🔍</div>
        <h1 class="error-title">Página no encontrada</h1>
        
        <p class="error-message">
            Lo sentimos, la página que estás buscando no existe o ha sido movida a otra ubicación.
            Puedes volver a la página de inicio o utilizar el buscador para encontrar lo que necesitas.
        </p>
        
        <div class="action-buttons">
            <a href="/" class="btn btn-primary">Volver al Inicio</a>
            <a href="javascript:history.back()" class="btn btn-secondary">Volver Atrás</a>
        </div>
        
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Buscar en el sitio...">
            <button onclick="performSearch()">Buscar</button>
        </div>
        
        <div class="error-details">
            <h3>Información del error:</h3>
            <p><strong>URL solicitada:</strong> <code><?php echo htmlspecialchars($_SERVER['REQUEST_URI'] ?? 'Desconocida'); ?></code></p>
            <p><strong>Método HTTP:</strong> <code><?php echo htmlspecialchars($_SERVER['REQUEST_METHOD'] ?? 'Desconocido'); ?></code></p>
            <p><strong>Fecha y hora:</strong> <code><?php echo date('d/m/Y H:i:s'); ?></code></p>
            <p><strong>Dirección IP:</strong> <code><?php echo htmlspecialchars($_SERVER['REMOTE_ADDR'] ?? 'Desconocida'); ?></code></p>
            <?php if(isset($_SERVER['HTTP_REFERER'])): ?>
                <p><strong>Página anterior:</strong> <code><?php echo htmlspecialchars($_SERVER['HTTP_REFERER']); ?></code></p>
            <?php endif; ?>
        </div>
        
        <div class="footer">
            <p>© <?php echo date('Y'); ?> - Todos los derechos reservados</p>
        </div>
    </div>

    <script>
        // Función para realizar búsqueda
        function performSearch() {
            const searchInput = document.getElementById('searchInput');
            const query = searchInput.value.trim();
            
            if (query) {
                // En una implementación real, aquí redirigirías a tu página de búsqueda
                alert('Buscando: ' + query + '\n\nEn una implementación real, esto te llevaría a la página de resultados de búsqueda.');
                // window.location.href = '/search?q=' + encodeURIComponent(query);
            } else {
                searchInput.focus();
            }
        }
        
        // Permitir búsqueda con Enter
        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                performSearch();
            }
        });
        
        // Efecto de escritura para el input de búsqueda
        const placeholderText = "Buscar en el sitio...";
        let i = 0;
        const speed = 50;
        
        function typeWriter() {
            if (i < placeholderText.length) {
                document.getElementById("searchInput").placeholder += placeholderText.charAt(i);
                i++;
                setTimeout(typeWriter, speed);
            }
        }
        
        // Iniciar efecto de escritura después de cargar la página
        window.addEventListener('load', function() {
            setTimeout(typeWriter, 1000);
        });
    </script>
</body>
</html>