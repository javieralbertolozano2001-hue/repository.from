<!DOCTYPE html>
<html lang="es"><head>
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
        <h1>qweq1</h1>
        <p>Interfaz REST ligera para leer y escribir archivos remotamente. Úsala para conectar LLMs (Gemini, GPT) o scripts externos a tu servidor.</p><input style="padding:8px; border:1px solid #ccc; border-radius:4px; width:100%;"><p style="margin-bottom:15px;">Párrafo de texto. Puedes editar este contenido a tu gusto.</p>
        
        <div class="card">
            <h2>1. Listar Archivos</h2>
            <p><span class="tag get">GET</span> <code>http://127.0.0.1/inputsistem.com.co/app%20(3)/gen/bdpruebas/conexionIA.php?_t=1773549023?bd=<span class="param">NOMBRE_BD</span></code></p>
            <p>Devuelve un JSON con la lista de archivos en la carpeta.</p>
        </div>

        <div class="card">
            <h2>2. Leer Archivo</h2>
            <p><span class="tag get">GET</span> <code>http://127.0.0.1/inputsistem.com.co/app%20(3)/gen/bdpruebas/conexionIA.php?_t=1773549023?bd=<span class="param">NOMBRE_BD</span>&amp;file=<span class="param">archivo.php</span></code></p>
            <p>Devuelve el contenido del archivo en texto plano (Raw).</p>
        </div>

        <div class="card">
            <h2>3. Guardar / Crear Archivo</h2>
            <p><span class="tag post">POST</span> <code>http://127.0.0.1/inputsistem.com.co/app%20(3)/gen/bdpruebas/conexionIA.php?_t=1773549023?bd=<span class="param">NOMBRE_BD</span></code></p>
            <p>Envía un JSON en el cuerpo (Body) de la petición:</p>
            <pre>{
  "file": "UserController.php",
  "content": "&lt;?php echo 'Editado desde API'; ?&gt;"
}</pre>
        </div>

        <div class="card">
            <h2>Ejemplo de uso (JavaScript / Fetch)</h2>
            <pre>// Guardar archivo remotamente
fetch('http://127.0.0.1/inputsistem.com.co/app%20(3)/gen/bdpruebas/conexionIA.php?_t=1773549023?bd=mi_proyecto', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
        file: 'test.php',
        content: '&lt;?php phpinfo(); ?&gt;'
    })
})
.then(res =&gt; res.json())
.then(console.log);</pre>
        </div>
        
        <footer style="text-align:center; font-size:0.8rem; color:#888; margin-top:40px;">
            API Bridge v1.2 | Protegido (Token opcional)
        </footer>
    
    
    <input style="padding:8px; border:1px solid #ccc; border-radius:4px; width:100%;"><input style="padding:8px; border:1px solid #ccc; border-radius:4px; width:100%;"></body></html>