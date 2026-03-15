<?php
/**
 * gemini_api.php
 * * API BRIDGE PARA EDICIÓN REMOTA (GEMINI / EXTERNAL APPS)
 * -------------------------------------------------------
 * Este script permite listar, leer y escribir archivos en el servidor
 * mediante peticiones HTTP GET y POST.
 * * USO:
 * - Navegador (sin params): Muestra esta documentación.
 * - GET ?bd=nombre_bd: Lista archivos.
 * - GET ?bd=nombre_bd&file=archivo.php: Lee contenido.
 * - POST (JSON body): Escribe contenido.
 */

// CONFIGURACIÓN DE SEGURIDAD (¡CAMBIA ESTO!)
$API_SECRET = "12345"; // Token simple para evitar ediciones no autorizadas

// HEADERS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, X-Token");

// 1. VALIDACIÓN DE PARÁMETROS BÁSICOS
$database = $_GET['bd'] ?? null;
$token    = $_GET['token'] ?? $_SERVER['HTTP_X_TOKEN'] ?? null;
$method   = $_SERVER['REQUEST_METHOD'];

// 2. SI NO HAY BASE DE DATOS, MOSTRAMOS LA DOCUMENTACIÓN
if (!$database && $method === 'GET') {
    mostrarDocumentacion();
    exit;
}

// 3. SEGURIDAD: VERIFICAR TOKEN (Opcional: comenta si estás en local y confías)
// if ($token !== $API_SECRET) {
//     http_response_code(403);
//     die(json_encode(["error" => "Acceso denegado: Token inválido"]));
// }

// 4. DEFINIR RUTA
$baseDir = __DIR__ . "/../../gen/"; // Ajusta según tu estructura de carpetas
$path    = realpath($baseDir . $database . "/");

if (!$path || !is_dir($path)) {
    http_response_code(404);
    die(json_encode(["error" => "Base de datos '$database' no encontrada en: $baseDir"]));
}

// 5. LÓGICA DE LA API

// --- MODO LECTURA (GET) ---
if ($method === 'GET') {
    $file = $_GET['file'] ?? null;

    if ($file) {
        // A. LEER ARCHIVO ESPECÍFICO
        $filePath = realpath($path . "/" . $file);
        
        // Seguridad: Evitar Path Traversal (../)
        if ($filePath && strpos($filePath, $path) === 0 && file_exists($filePath)) {
            header('Content-Type: text/plain; charset=utf-8');
            echo file_get_contents($filePath);
        } else {
            http_response_code(404);
            echo "Error: Archivo no encontrado.";
        }
    } else {
        // B. LISTAR ARCHIVOS
        header('Content-Type: application/json');
        $files = array_values(array_diff(scandir($path), ['.', '..']));
        echo json_encode([
            "status" => "success",
            "database" => $database,
            "count" => count($files),
            "files" => $files
        ]);
    }
} 

// --- MODO ESCRITURA (POST) ---
elseif ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $fileName = $input['file'] ?? null;
    $content  = $input['content'] ?? null;

    if ($fileName && $content !== null) {
        // Validar extensión por seguridad (opcional)
        $ext = pathinfo($fileName, PATHINFO_EXTENSION);
        if (!in_array($ext, ['php', 'html', 'css', 'js', 'json', 'sql'])) {
            die(json_encode(["error" => "Tipo de archivo no permitido."]));
        }

        $filePath = $path . "/" . $fileName;
        
        if (file_put_contents($filePath, $content) !== false) {
            echo json_encode(["success" => true, "message" => "Archivo guardado."]);
        } else {
            http_response_code(500);
            echo json_encode(["success" => false, "error" => "Error de escritura."]);
        }
    } else {
        http_response_code(400);
        echo json_encode(["error" => "Faltan datos (file, content)."]);
    }
}

// ==========================================
// FUNCIÓN DE DOCUMENTACIÓN (VISTA HTML)
// ==========================================
function mostrarDocumentacion() {
    $urlActual = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Gemini API Bridge</title>
        <style>
            body { font-family: system-ui, -apple-system, sans-serif; background: #f4f4f9; color: #333; line-height: 1.6; max-width: 900px; margin: 40px auto; padding: 20px; }
            h1 { color: #2563eb; border-bottom: 2px solid #e5e7eb; padding-bottom: 10px; }
            h2 { margin-top: 30px; font-size: 1.2rem; color: #1e293b; }
            .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-bottom: 20px; }
            code { background: #1e293b; color: #a5f3fc; padding: 2px 6px; border-radius: 4px; font-family: monospace; }
            pre { background: #1e293b; color: #f8fafc; padding: 15px; border-radius: 8px; overflow-x: auto; font-size: 0.9rem; }
            .tag { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 0.8rem; font-weight: bold; }
            .get { background: #dbeafe; color: #1e40af; }
            .post { background: #dcfce7; color: #166534; }
            .param { font-weight: bold; color: #db2777; }
        </style>
    </head>
    <body>
        <h1>🔌 Gemini API Bridge</h1>
        <p>Interfaz REST ligera para leer y escribir archivos remotamente. Úsala para conectar LLMs (Gemini, GPT) o scripts externos a tu servidor.</p>
        
        <div class="card">
            <h2>1. Listar Archivos</h2>
            <p><span class="tag get">GET</span> <code><?php echo $urlActual; ?>?bd=<span class="param">NOMBRE_BD</span></code></p>
            <p>Devuelve un JSON con la lista de archivos en la carpeta.</p>
        </div>

        <div class="card">
            <h2>2. Leer Archivo</h2>
            <p><span class="tag get">GET</span> <code><?php echo $urlActual; ?>?bd=<span class="param">NOMBRE_BD</span>&file=<span class="param">archivo.php</span></code></p>
            <p>Devuelve el contenido del archivo en texto plano (Raw).</p>
        </div>

        <div class="card">
            <h2>3. Guardar / Crear Archivo</h2>
            <p><span class="tag post">POST</span> <code><?php echo $urlActual; ?>?bd=<span class="param">NOMBRE_BD</span></code></p>
            <p>Envía un JSON en el cuerpo (Body) de la petición:</p>
            <pre>{
  "file": "UserController.php",
  "content": "&lt;?php echo 'Editado desde API'; ?&gt;"
}</pre>
        </div>

        <div class="card">
            <h2>Ejemplo de uso (JavaScript / Fetch)</h2>
            <pre>
// Guardar archivo remotamente
fetch('<?php echo $urlActual; ?>?bd=mi_proyecto', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
        file: 'test.php',
        content: '&lt;?php phpinfo(); ?&gt;'
    })
})
.then(res => res.json())
.then(console.log);</pre>
        </div>
        
        <footer style="text-align:center; font-size:0.8rem; color:#888; margin-top:40px;">
            API Bridge v1.2 | Protegido (Token opcional)
        </footer>
    </body>
    </html>
    <?php
}
?>
