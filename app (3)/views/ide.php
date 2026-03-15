<?php
$database = $_GET['bd'] ?? '';
if(empty($database)) die("Falta base de datos");
// --- NUEVA L�0�7GICA: Descargar carpeta completa en ZIP ---
if (isset($_GET['action']) && $_GET['action'] === 'download_zip') {
    // Ruta a la carpeta gen/nombre_bd (Aseg��rate de que la ruta relativa sea correcta)
    $dirPath = realpath(__DIR__ . '/../gen/' . $database);
    
    if (!$dirPath || !is_dir($dirPath)) {
        die("La carpeta del proyecto no existe a��n. Genera el CRUD primero.");
    }

    $zipFileName = $database . '_proyecto.zip';
    $zipFilePath = sys_get_temp_dir() . '/' . $zipFileName;

    $zip = new ZipArchive();
    if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
        // Iterar recursivamente sobre todos los archivos de la carpeta
        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($dirPath),
            RecursiveIteratorIterator::LEAVES_ONLY
        );

        foreach ($files as $name => $file) {
            if (!$file->isDir()) {
                $filePath = $file->getRealPath();
                // Obtener la ruta relativa para que el ZIP mantenga la estructura de carpetas
                $relativePath = substr($filePath, strlen($dirPath) + 1);
                $zip->addFile($filePath, $relativePath);
            }
        }
        $zip->close();

        // Forzar la descarga del archivo ZIP
        header('Content-Type: application/zip');
        header('Content-disposition: attachment; filename=' . $zipFileName);
        header('Content-Length: ' . filesize($zipFilePath));
        header('Pragma: no-cache');
        header('Expires: 0');
        readfile($zipFilePath);
        
        // Eliminar el archivo temporal del servidor
        unlink($zipFilePath);
        exit; // Detener la ejecuci��n para que no imprima el HTML del IDE
    } else {
        die("Error al crear el archivo ZIP en el servidor.");
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>DevStudio IDE</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:ital,wght@0,300;0,400;0,500;0,600;1,400&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/codemirror.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/theme/dracula.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/addon/fold/foldgutter.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/addon/dialog/dialog.min.css">
<style>
:root{--bg-root:#0d0e14;--bg-card:#1a1b27;--bg-hover:#1f2030;--bg-active:#252739;--border:#2a2c3e;--border-light:#33354f;--accent:#7c6cf0;--accent-glow:rgba(124,108,240,.22);--accent2:#4fc3f7;--green:#4ade80;--yellow:#fde68a;--pink:#f472b6;--orange:#fb923c;--red:#f87171;--t1:#eef0ff;--t2:#9da3c8;--t3:#5a5f82;--header-h:50px;--tab-h:38px;--status-h:24px;--sidebar-w:260px;--r:6px;--rs:4px;--tr:0.16s ease}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%;overflow:hidden;background:var(--bg-root);color:var(--t1);font-family:'Outfit',sans-serif;font-size:14px;-webkit-font-smoothing:antialiased}
button{font-family:inherit;cursor:pointer;border:none;background:transparent;color:inherit}
input{font-family:inherit;color:inherit;background:transparent;border:none;outline:none}
ul{list-style:none}
::-webkit-scrollbar{width:5px;height:5px}::-webkit-scrollbar-track{background:transparent}::-webkit-scrollbar-thumb{background:var(--border-light);border-radius:99px}::-webkit-scrollbar-thumb:hover{background:var(--accent)}
#app{display:flex;flex-direction:column;height:100vh}
.header{height:var(--header-h);background:var(--bg-card);border-bottom:1px solid var(--border);display:flex;align-items:center;padding:0 12px;gap:8px;z-index:100;flex-shrink:0}
.hl{display:flex;align-items:center;gap:8px;flex:1;min-width:0}
.hr{display:flex;align-items:center;gap:5px;flex-shrink:0}
.logo{display:flex;align-items:center;gap:8px;font-size:15px;font-weight:700;letter-spacing:-.3px;color:var(--t1);white-space:nowrap}
.logo-icon{width:28px;height:28px;background:linear-gradient(135deg,var(--accent),#a78bfa);border-radius:7px;display:flex;align-items:center;justify-content:center;font-size:12px;box-shadow:0 0 16px var(--accent-glow);flex-shrink:0}
.db-pill{background:rgba(79,195,247,.1);border:1px solid rgba(79,195,247,.22);border-radius:99px;padding:3px 11px;font-size:11.5px;font-weight:600;color:var(--accent2);letter-spacing:.3px;white-space:nowrap}
.hdiv{width:1px;height:20px;background:var(--border);margin:0 3px;flex-shrink:0}
.hbtn{display:flex;align-items:center;gap:6px;padding:5px 11px;border-radius:var(--rs);font-size:12.5px;font-weight:500;border:1px solid var(--border);color:var(--t2);transition:var(--tr);white-space:nowrap;flex-shrink:0}
.hbtn:hover{background:var(--bg-hover);border-color:var(--border-light);color:var(--t1)}
.hbtn.save{border-color:var(--accent);color:var(--accent)}.hbtn.save:hover{background:var(--accent-glow)}
.hbtn.run{background:var(--green);border-color:var(--green);color:#061a0e;font-weight:700}.hbtn.run:hover{filter:brightness(1.1);box-shadow:0 0 14px rgba(74,222,128,.4)}
.hbtn.danger:hover{color:var(--red);border-color:var(--red)}
.vscode-btn{display:flex;align-items:center;gap:7px;background:#0078d4;border:1px solid #1a8fe3;border-radius:var(--rs);padding:5px 12px;font-size:12px;font-weight:600;color:#fff;transition:var(--tr);flex-shrink:0;white-space:nowrap}
.vscode-btn:hover{background:#1a8fe3;box-shadow:0 0 14px rgba(0,120,212,.35)}
.workspace{display:flex;flex:1;overflow:hidden}
.sidebar{width:var(--sidebar-w);background:var(--bg-card);border-right:1px solid var(--border);display:flex;flex-direction:column;overflow:hidden;transition:width .22s ease,opacity .18s ease;flex-shrink:0}
.sidebar.closed{width:0!important;opacity:0;pointer-events:none}
.exp-header{padding:11px 12px 9px;border-bottom:1px solid var(--border);flex-shrink:0}
.exp-title{font-size:10px;text-transform:uppercase;letter-spacing:1.3px;color:var(--t3);font-weight:700;display:flex;align-items:center;justify-content:space-between;margin-bottom:9px}
.exp-acts{display:flex;gap:2px}
.icon-btn{width:23px;height:23px;border-radius:var(--rs);display:flex;align-items:center;justify-content:center;font-size:11px;color:var(--t3);transition:var(--tr);flex-shrink:0}
.icon-btn:hover{background:var(--bg-hover);color:var(--t1)}
.search-box{display:flex;align-items:center;gap:7px;background:var(--bg-root);border:1px solid var(--border);border-radius:var(--rs);padding:5px 9px;transition:var(--tr)}
.search-box:focus-within{border-color:var(--accent);box-shadow:0 0 0 2px var(--accent-glow)}
.search-box i{font-size:11px;color:var(--t3);flex-shrink:0}
.search-box input{flex:1;font-size:12.5px;color:var(--t2)}
.search-box input::placeholder{color:var(--t3)}
.file-tree{flex:1;overflow-y:auto;padding:6px 0}
.folder-row{display:flex;align-items:center;gap:7px;padding:5px 12px;font-size:12.5px;color:var(--t2);cursor:pointer;transition:var(--tr);border-left:2px solid transparent;user-select:none}
.folder-row:hover{background:var(--bg-hover);color:var(--t1)}
.chevron{font-size:9px;color:var(--t3);transition:transform .18s;width:10px;text-align:center;flex-shrink:0}
.folder-item.open>.folder-row .chevron{transform:rotate(90deg)}
.folder-contents{display:none;padding-left:10px}
.folder-item.open>.folder-contents{display:block}
.file-item{display:flex;align-items:center;padding:5px 12px 5px 10px;font-size:12.5px;color:var(--t2);cursor:pointer;border-left:2px solid transparent;transition:var(--tr);gap:7px;position:relative}
.file-item:hover{background:var(--bg-hover);color:var(--t1)}
.file-item.active{background:var(--bg-active);color:var(--t1);border-left-color:var(--accent)}
.fname{flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.file-acts{display:none;gap:1px;align-items:center;flex-shrink:0}
.file-item:hover .file-acts{display:flex}
.fact-btn{width:20px;height:20px;border-radius:3px;display:flex;align-items:center;justify-content:center;font-size:10px;color:var(--t3);transition:var(--tr)}
.fact-btn:hover{background:rgba(255,255,255,.07);color:var(--t1)}
.fact-btn.del:hover{color:var(--red)}
.editor-area{flex:1;display:flex;flex-direction:column;overflow:hidden;min-width:0}
.tab-bar{height:var(--tab-h);background:var(--bg-root);border-bottom:1px solid var(--border);display:flex;align-items:flex-end;overflow-x:auto;flex-shrink:0}
.tab-bar::-webkit-scrollbar{height:2px}
.tab{display:flex;align-items:center;gap:7px;padding:0 13px;height:calc(var(--tab-h) - 1px);font-size:12.5px;color:var(--t3);cursor:pointer;border-right:1px solid var(--border);background:var(--bg-root);white-space:nowrap;transition:color var(--tr);border-top:2px solid transparent;flex-shrink:0}
.tab:hover{color:var(--t2);background:rgba(255,255,255,.02)}
.tab.active{color:var(--t1);background:var(--bg-card);border-top-color:var(--accent)}
.tab-icon{width:14px;height:14px;font-size:11px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.tab-close{width:16px;height:16px;border-radius:3px;display:flex;align-items:center;justify-content:center;font-size:9px;color:transparent;transition:var(--tr);flex-shrink:0}
.tab:hover .tab-close,.tab.active .tab-close{color:var(--t3)}
.tab-close:hover{background:rgba(248,113,113,.18);color:var(--red)!important}
.tab.dirty .tab-close::before{content:'��';font-size:8px;color:var(--accent)}
.tab.dirty:hover .tab-close::before{content:'�7�9';font-size:9px;color:var(--t3)}
.welcome{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;color:var(--t3);gap:10px;user-select:none}
.welcome i{font-size:44px;opacity:.18}
.welcome h3{font-size:15px;font-weight:600;color:var(--t2)}
.welcome p{font-size:12.5px;text-align:center;max-width:280px;line-height:1.6}
.welcome kbd{background:var(--bg-hover);border:1px solid var(--border);border-radius:4px;padding:2px 6px;font-family:'JetBrains Mono',monospace;font-size:11px}
.editor-wrapper{flex:1;overflow:hidden;display:flex;position:relative}
.CodeMirror{height:100%!important;font-family:'JetBrains Mono',monospace!important;font-size:13.5px;line-height:1.7;background:var(--bg-root)!important;flex:1}
.CodeMirror-scroll{padding-bottom:60px}
.CodeMirror-gutters{background:var(--bg-root)!important;border-right:1px solid var(--border)!important}
.CodeMirror-linenumber{color:var(--t3)!important;font-size:12px}
.CodeMirror-foldgutter{width:14px}
.minimap-rail{width:9px;background:var(--bg-card);border-left:1px solid var(--border);flex-shrink:0;position:relative;overflow:hidden;cursor:pointer}
.minimap-thumb{width:100%;height:18%;background:rgba(124,108,240,.2);border-radius:2px;position:absolute;top:10%;transition:top .05s}
.status-bar{height:var(--status-h);background:linear-gradient(90deg,var(--accent),#6a5acd);display:flex;align-items:center;padding:0 14px;font-size:11px;font-weight:600;color:rgba(255,255,255,.9);justify-content:space-between;flex-shrink:0;letter-spacing:.2px}
.status-left,.status-right{display:flex;align-items:center;gap:12px}
.s-item{display:flex;align-items:center;gap:5px;opacity:.8;cursor:pointer;transition:opacity var(--tr)}
.s-item:hover{opacity:1}
.s-dot{width:6px;height:6px;border-radius:50%;background:var(--green);box-shadow:0 0 5px rgba(74,222,128,.6);animation:blink 2s infinite}
@keyframes blink{0%,100%{opacity:1}50%{opacity:.4}}
.toast{position:fixed;bottom:36px;right:18px;background:var(--bg-card);border:1px solid var(--border-light);color:var(--t1);padding:10px 16px;border-radius:var(--r);font-size:13px;font-weight:500;box-shadow:0 8px 28px rgba(0,0,0,.55);transform:translateY(18px);opacity:0;transition:all .28s cubic-bezier(.34,1.56,.64,1);z-index:998;display:flex;align-items:center;gap:10px;min-width:200px;overflow:hidden}
.toast.show{transform:translateY(0);opacity:1}
.toast-icon{font-size:14px;flex-shrink:0}
.toast.success .toast-icon{color:var(--green)}.toast.error .toast-icon{color:var(--red)}.toast.info .toast-icon{color:var(--accent2)}
.toast-prog{position:absolute;bottom:0;left:0;height:2px;border-radius:0 0 var(--r) var(--r);animation:toastprog 3s linear forwards}
.toast.success .toast-prog{background:var(--green)}.toast.error .toast-prog{background:var(--red)}.toast.info .toast-prog{background:var(--accent2)}
@keyframes toastprog{from{width:100%}to{width:0}}
.ctx-menu{display:none;position:fixed;background:var(--bg-card);border:1px solid var(--border-light);box-shadow:0 8px 28px rgba(0,0,0,.55);z-index:998;border-radius:var(--r);min-width:168px;overflow:hidden}
.ctx-item{padding:8px 13px;cursor:pointer;font-size:12.5px;color:var(--t2);display:flex;align-items:center;gap:9px;transition:var(--tr)}
.ctx-item:hover{background:var(--accent);color:#fff}
.ctx-divider{height:1px;background:var(--border);margin:3px 0}
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:500;align-items:center;justify-content:center;backdrop-filter:blur(4px)}
.modal-overlay.show{display:flex}
.modal{background:var(--bg-card);border:1px solid var(--border-light);border-radius:var(--r);padding:22px;width:360px;box-shadow:0 20px 55px rgba(0,0,0,.65)}
.modal h3{font-size:15px;font-weight:600;margin-bottom:14px;color:var(--t1)}
.modal-input{width:100%;background:var(--bg-root);border:1px solid var(--border);border-radius:var(--rs);padding:8px 12px;font-size:13px;color:var(--t1);font-family:'Outfit',sans-serif;transition:var(--tr)}
.modal-input:focus{border-color:var(--accent);box-shadow:0 0 0 2px var(--accent-glow)}
.modal-actions{display:flex;gap:7px;justify-content:flex-end;margin-top:14px}
.modal-btn{padding:7px 15px;border-radius:var(--rs);font-size:13px;font-weight:500;transition:var(--tr);cursor:pointer;font-family:'Outfit',sans-serif}
.modal-btn.cancel{border:1px solid var(--border);color:var(--t2);background:transparent}.modal-btn.cancel:hover{background:var(--bg-hover)}
.modal-btn.confirm{background:var(--accent);color:#fff;border:none}.modal-btn.confirm:hover{filter:brightness(1.12)}
.vsp{display:none;position:fixed;right:0;top:var(--header-h);width:310px;height:calc(100vh - var(--header-h) - var(--status-h));background:var(--bg-card);border-left:1px solid var(--border);z-index:200;flex-direction:column;overflow:hidden;box-shadow:-8px 0 30px rgba(0,0,0,.4)}
.vsp.open{display:flex}
.vsp-header{padding:14px 16px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;flex-shrink:0}
.vsp-header h4{font-size:13px;font-weight:600;color:var(--t1);display:flex;align-items:center;gap:8px}
.vsp-body{flex:1;overflow-y:auto;padding:16px}
.vsp-section{margin-bottom:20px}
.vsp-section h5{font-size:10.5px;text-transform:uppercase;letter-spacing:1.1px;color:var(--t3);font-weight:700;margin-bottom:10px}
.vsp-code{background:var(--bg-root);border:1px solid var(--border);border-radius:var(--rs);padding:12px 14px;font-family:'JetBrains Mono',monospace;font-size:11.5px;color:var(--accent2);line-height:1.7;overflow-x:auto;white-space:pre;position:relative}
.vsp-copy{position:absolute;top:8px;right:8px;background:var(--bg-hover);border:1px solid var(--border);color:var(--t2);border-radius:var(--rs);padding:3px 8px;font-size:11px;cursor:pointer;transition:var(--tr)}
.vsp-copy:hover{border-color:var(--accent);color:var(--accent)}
.vsp-step{display:flex;gap:10px;margin-bottom:10px;font-size:12.5px;color:var(--t2);line-height:1.5}
.vsp-num{width:20px;height:20px;border-radius:50%;background:var(--accent);color:#fff;font-size:11px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:1px}
.ext-card{display:flex;align-items:center;gap:10px;background:var(--bg-root);border:1px solid var(--border);border-radius:var(--rs);padding:10px 12px;margin-bottom:8px;transition:var(--tr)}
.ext-card:hover{border-color:var(--border-light)}
.ext-icon{width:32px;height:32px;border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0}
.ext-info{flex:1;min-width:0}
.ext-name{font-size:12.5px;font-weight:600;color:var(--t1)}
.ext-desc{font-size:11.5px;color:var(--t3);margin-top:1px}
.ext-install{font-size:11px;color:var(--accent);border:1px solid var(--accent);border-radius:3px;padding:3px 8px;transition:var(--tr);flex-shrink:0}
.ext-install:hover{background:var(--accent-glow)}
</style>
</head>
<body onclick="hideCtx()">
<div id="app">
  <div class="header">
    <div class="hl">
      <button class="hbtn" style="padding:5px 9px;border-color:transparent" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
      <div class="logo"><div class="logo-icon"><i class="fas fa-terminal" style="color:#fff"></i></div>DevStudio</div>
      <div class="db-pill" id="dbPill">my_database</div>
      <div class="hdiv"></div>
      <span id="breadcrumb" style="font-size:12px;color:var(--t3);white-space:nowrap;overflow:hidden;text-overflow:ellipsis"></span>
    </div>
    <div class="hr">
      <button class="vscode-btn" onclick="toggleVSP()">
        <svg viewBox="0 0 24 24" style="width:14px;height:14px;fill:#fff"><path d="M23.15 2.587L18.21.21a1.494 1.494 0 00-1.705.29l-9.46 8.63-4.12-3.128a.999.999 0 00-1.276.057L.327 7.261A1 1 0 00.326 8.74L3.899 12 .326 15.26a1 1 0 00.001 1.479L1.65 17.94a.999.999 0 001.276.057l4.12-3.128 9.46 8.63a1.492 1.492 0 001.704.29l4.942-2.377A1.5 1.5 0 0024 20.06V3.939a1.5 1.5 0 00-.85-1.352zm-5.146 14.861L10.826 12l7.178-5.448v10.896z"/></svg>
        VS Code
      </button>
      <div class="hdiv"></div>
      <button class="hbtn" style="color: var(--accent2); border-color: var(--accent2);" onclick="downloadProjectZip()">
          <i class="fas fa-file-archive"></i> Descargar ZIP
      </button>
      <button class="hbtn danger"><i class="fas fa-sign-out-alt"></i> Salir</button>
      <button class="hbtn" onclick="downloadCurrent()"><i class="fas fa-download"></i></button>
      <button class="hbtn save" onclick="saveFile()"><i class="fas fa-save"></i> Guardar</button>
      <button class="hbtn run" onclick="saveAndRun()"><i class="fas fa-play"></i> Ejecutar</button>
    </div>
  </div>
  <div class="workspace">
    <div class="sidebar" id="sidebar">
      <div class="exp-header">
        <div class="exp-title">EXPLORADOR
          <div class="exp-acts">
            <button class="icon-btn" title="Nuevo archivo" onclick="openModal('file')"><i class="fas fa-file-plus"></i></button>
            <button class="icon-btn" title="Nueva carpeta" onclick="openModal('folder')"><i class="fas fa-folder-plus"></i></button>
            <button class="icon-btn" title="Importar" onclick="triggerImport()"><i class="fas fa-upload"></i></button>
            <button class="icon-btn" title="Refrescar" onclick="loadFiles()"><i class="fas fa-sync-alt"></i></button>
          </div>
        </div>
        <div class="search-box"><i class="fas fa-search"></i><input type="text" id="fileSearch" placeholder="Buscar archivos��" oninput="filterFiles(this.value)"></div>
      </div>
      <ul class="file-tree" id="fileTree" oncontextmenu="showCtx(event)">
        <li style="padding:20px;text-align:center;color:var(--t3)"><i class="fas fa-circle-notch fa-spin"></i></li>
      </ul>
    </div>
    <div class="editor-area">
      <div class="tab-bar" id="tabBar"></div>
      <div id="welcomeScreen" class="welcome">
        <i class="fas fa-code"></i>
        <h3>DevStudio IDE</h3>
        <p>Abre un archivo del explorador<br>o crea uno nuevo con <kbd>Ctrl+N</kbd></p>
      </div>
      <div class="editor-wrapper" id="editorWrapper" style="display:none">
        <textarea id="codeEditor"></textarea>
        <div class="minimap-rail" id="minimap"><div class="minimap-thumb" id="minimapThumb"></div></div>
      </div>
    </div>
  </div>
  <div class="status-bar">
    <div class="status-left">
      <div class="s-item"><div class="s-dot"></div><span id="statusMsg">Listo</span></div>
      <div class="s-item" id="fileLangBadge" style="display:none"><i class="fas fa-circle" style="font-size:7px;color:var(--accent)"></i><span id="fileLang">PHP</span></div>
    </div>
    <div class="status-right">
      <div class="s-item"><i class="fas fa-code-branch" style="font-size:9px"></i><span>main</span></div>
      <div class="s-item" id="cursorPos">Ln 1, Col 1</div>
      <div class="s-item" id="charCount">0 chars</div>
    </div>
  </div>
</div>

<div class="toast" id="toast"><i class="toast-icon fas fa-check-circle"></i><span id="toastMsg">OK</span><div class="toast-prog"></div></div>

<div class="ctx-menu" id="ctxMenu">
    <div class="ctx-item" onclick="downloadProjectZip()"><i class="fas fa-file-archive fa-fw"></i> Descargar Proyecto ZIP</div>
  <div class="ctx-item" onclick="openModal('file')"><i class="fas fa-file-plus fa-fw"></i> Nuevo Archivo</div>
  <div class="ctx-item" onclick="openModal('folder')"><i class="fas fa-folder-plus fa-fw"></i> Nueva Carpeta</div>
  <div class="ctx-divider"></div>
  <div class="ctx-item" onclick="downloadCurrent()"><i class="fas fa-download fa-fw"></i> Descargar</div>
  <div class="ctx-item" onclick="triggerImport()"><i class="fas fa-upload fa-fw"></i> Importar��</div>
</div>

<div class="modal-overlay" id="modalOverlay">
  <div class="modal">
    <h3 id="modalTitle">Crear archivo</h3>
    <input class="modal-input" id="modalInput" type="text" placeholder="nombre.php" autocomplete="off">
    <div class="modal-actions">
      <button class="modal-btn cancel" onclick="closeModal()">Cancelar</button>
      <button class="modal-btn confirm" onclick="confirmModal()">Crear</button>
    </div>
  </div>
</div>

<input type="file" id="fileImport" style="display:none" onchange="handleImport(this)">

<div class="vsp" id="vsp">
  <div class="vsp-header">
    <h4><svg viewBox="0 0 24 24" style="width:16px;height:16px;fill:#0078d4"><path d="M23.15 2.587L18.21.21a1.494 1.494 0 00-1.705.29l-9.46 8.63-4.12-3.128a.999.999 0 00-1.276.057L.327 7.261A1 1 0 00.326 8.74L3.899 12 .326 15.26a1 1 0 00.001 1.479L1.65 17.94a.999.999 0 001.276.057l4.12-3.128 9.46 8.63a1.492 1.492 0 001.704.29l4.942-2.377A1.5 1.5 0 0024 20.06V3.939a1.5 1.5 0 00-.85-1.352zm-5.146 14.861L10.826 12l7.178-5.448v10.896z"/></svg> Conectar VS Code</h4>
    <button class="icon-btn" onclick="toggleVSP()"><i class="fas fa-times"></i></button>
  </div>
  <div class="vsp-body">
    <div class="vsp-section">
      <h5>Opci��n 1 �� Live Share</h5>
      <div class="vsp-step"><div class="vsp-num">1</div><div>Instala <strong>Live Share</strong> en VS Code desde el Marketplace</div></div>
      <div class="vsp-step"><div class="vsp-num">2</div><div>Pulsa <strong>Share</strong> en la barra inferior �� se genera un link de colaboraci��n</div></div>
      <div class="vsp-step"><div class="vsp-num">3</div><div>Cualquier colaborador puede co-editar en tiempo real desde DevStudio o VS Code</div></div>
    </div>
    <div class="vsp-section">
      <h5>Opci��n 2 �� Remote SSH</h5>
      <div class="vsp-step"><div class="vsp-num">1</div><div>Instala <strong>Remote - SSH</strong> en VS Code</div></div>
      <div class="vsp-step"><div class="vsp-num">2</div><div><kbd style="background:var(--bg-hover);border:1px solid var(--border);border-radius:3px;padding:1px 5px;font-family:monospace;font-size:11px">F1</kbd> �� Remote-SSH: Connect to Host</div></div>
      <div class="vsp-step"><div class="vsp-num">3</div><div>Abre la carpeta remota �� cambios se sincronizan autom��ticamente</div></div>
    </div>
    <div class="vsp-section">
      <h5>Opci��n 3 �� SFTP sync</h5>
      <div class="vsp-code" id="sftpConfig">{
  "host": "TU_SERVIDOR",
  "protocol": "sftp",
  "port": 22,
  "username": "TU_USUARIO",
  "remotePath": "/var/www/html/",
  "uploadOnSave": true
}
<button class="vsp-copy" onclick="copyConfig()"><i class="fas fa-copy"></i> Copiar</button></div>
      <p style="font-size:11.5px;color:var(--t3);margin-top:8px">Guarda como <code style="color:var(--accent2)">.vscode/sftp.json</code> usando la ext. <strong>SFTP</strong></p>
    </div>
    <div class="vsp-section">
      <h5>Extensiones recomendadas</h5>
      <div class="ext-card">
        <div class="ext-icon" style="background:rgba(0,120,212,.15);color:#0078d4"><i class="fas fa-share-alt"></i></div>
        <div class="ext-info"><div class="ext-name">Live Share</div><div class="ext-desc">Colaboraci��n en tiempo real</div></div>
        <button class="ext-install" onclick="window.open('vscode:extension/MS-vsliveshare.vsliveshare')">Instalar</button>
      </div>
      <div class="ext-card">
        <div class="ext-icon" style="background:rgba(74,222,128,.1);color:var(--green)"><i class="fas fa-server"></i></div>
        <div class="ext-info"><div class="ext-name">Remote - SSH</div><div class="ext-desc">Edita archivos en servidor remoto</div></div>
        <button class="ext-install" onclick="window.open('vscode:extension/ms-vscode-remote.remote-ssh')">Instalar</button>
      </div>
      <div class="ext-card">
        <div class="ext-icon" style="background:rgba(124,108,240,.15);color:var(--accent)"><i class="fas fa-sync"></i></div>
        <div class="ext-info"><div class="ext-name">SFTP</div><div class="ext-desc">Upload on save autom��tico</div></div>
        <button class="ext-install" onclick="window.open('vscode:extension/Natizyskunk.sftp')">Instalar</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/codemirror.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/xml/xml.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/javascript/javascript.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/css/css.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/htmlmixed/htmlmixed.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/clike/clike.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/php/php.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/addon/search/search.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/addon/search/searchcursor.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/addon/dialog/dialog.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/addon/fold/foldcode.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/addon/fold/foldgutter.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/addon/fold/brace-fold.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/addon/fold/xml-fold.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/addon/edit/closetag.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/addon/edit/closebrackets.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/addon/comment/comment.min.js"></script>
<script>
const API='../app/ViewEditorController.php';
const DB = '<?php echo $database; ?>';
const BASE_URL='../gen/'+DB+'/';
let editor=null,tabs=[],activeTab=null,previewWin=null,allFiles=[];
function downloadProjectZip() {
    showToast('Generando archivo ZIP...', 'info');
    // Redirigimos a la misma p��gina con la orden de descargar
    window.location.href = '?bd=' + DB + '&action=download_zip';
}
document.addEventListener('DOMContentLoaded',()=>{
  editor=CodeMirror.fromTextArea(document.getElementById('codeEditor'),{
    mode:'application/x-httpd-php',theme:'dracula',lineNumbers:true,lineWrapping:false,
    indentUnit:4,tabSize:4,matchBrackets:true,foldGutter:true,
    gutters:['CodeMirror-linenumbers','CodeMirror-foldgutter'],
    autoCloseTags:true,autoCloseBrackets:true,
    extraKeys:{'Ctrl-F':'findPersistent','Ctrl-/':'toggleComment',
      'Ctrl-S':()=>saveFile(),'Ctrl-Enter':()=>saveAndRun(),
      'Ctrl-N':()=>openModal('file'),'Ctrl-W':()=>activeTab&&closeTab(activeTab)}
  });
  editor.on('cursorActivity',()=>{
    const c=editor.getCursor();
    document.getElementById('cursorPos').textContent=`Ln ${c.line+1}, Col ${c.ch+1}`;
    moveMinimap(c.line/Math.max(editor.lineCount(),1));
  });
  editor.on('change',()=>{document.getElementById('charCount').textContent=`${editor.getValue().length} chars`;markDirty(activeTab);});
  document.addEventListener('keydown',e=>{
    if((e.ctrlKey||e.metaKey)&&e.key==='s'){e.preventDefault();saveFile();}
    if((e.ctrlKey||e.metaKey)&&e.key==='b'){e.preventDefault();toggleSidebar();}
    if((e.ctrlKey||e.metaKey)&&e.key==='Enter'){e.preventDefault();saveAndRun();}
    if((e.ctrlKey||e.metaKey)&&e.key==='n'){e.preventDefault();openModal('file');}
    if(e.key==='Escape')closeModal();
  });
  loadFiles();
});

function getFileIcon(n){
  const ext=n.split('.').pop().toLowerCase(),b=n.toLowerCase();
  if(b.includes('controller'))return{cls:'fas fa-cogs',color:'#4ade80'};
  if(b.includes('model'))return{cls:'fas fa-database',color:'#f472b6'};
  if(b.includes('view'))return{cls:'fas fa-eye',color:'#fde68a'};
  if(b.includes('route'))return{cls:'fas fa-route',color:'#fb923c'};
  if(b.includes('config'))return{cls:'fas fa-sliders-h',color:'#94a3b8'};
  if(b.includes('test'))return{cls:'fas fa-vial',color:'#34d399'};
  const m={php:{cls:'fab fa-php',color:'#a78bfa'},js:{cls:'fab fa-js',color:'#fde68a'},
    ts:{cls:'fab fa-js',color:'#4fc3f7'},css:{cls:'fab fa-css3-alt',color:'#4fc3f7'},
    scss:{cls:'fab fa-sass',color:'#f472b6'},html:{cls:'fab fa-html5',color:'#fb923c'},
    json:{cls:'fas fa-file-code',color:'#fde68a'},sql:{cls:'fas fa-database',color:'#4ade80'},
    md:{cls:'fab fa-markdown',color:'#9da3c8'},txt:{cls:'fas fa-file-alt',color:'#9da3c8'},
    xml:{cls:'fas fa-code',color:'#fb923c'},yml:{cls:'fas fa-layer-group',color:'#fbbf24'},
    yaml:{cls:'fas fa-layer-group',color:'#fbbf24'},sh:{cls:'fas fa-terminal',color:'#4ade80'},
    py:{cls:'fab fa-python',color:'#60a5fa'}};
  return m[ext]||{cls:'fas fa-file-code',color:'#5a5f82'};
}

async function loadFiles(){
  setStatus('Cargando��');
  try{
    const r=await fetch(API,{method:'POST',body:JSON.stringify({action:'list_files',database:DB})});
    const j=await r.json();
    allFiles=j.success?j.files:[];renderTree(allFiles);setStatus('Listo');
  }catch{
    allFiles=[{name:'index.php'},{name:'UserController.php'},{name:'ProductController.php'},
      {name:'UserModel.php'},{name:'dashboard_view.php'},{name:'config.php'},
      {name:'style.css'},{name:'app.js'},{name:'README.md'},{name:'routes.php'},{name:'db.sql'}];
    renderTree(allFiles);setStatus('Demo mode');
  }
}

function renderTree(files){
  const t=document.getElementById('fileTree');t.innerHTML='';
  if(!files.length){t.innerHTML='<li style="padding:20px;text-align:center;color:var(--t3);font-size:12px">No hay archivos</li>';return;}
  files.forEach(f=>t.appendChild(makeFileItem(f.name)));
}

function makeFileItem(name){
  const ic=getFileIcon(name);
  const li=document.createElement('li');li.className='file-item';li.dataset.name=name;
  li.innerHTML=`<i class="${ic.cls}" style="color:${ic.color};width:15px;text-align:center;font-size:13px;flex-shrink:0"></i>
    <span class="fname">${name}</span>
    <div class="file-acts">
      <button class="fact-btn" title="Renombrar" onclick="renameFile(event,'${name}')"><i class="fas fa-pen"></i></button>
      <button class="fact-btn del" title="Eliminar" onclick="deleteFile(event,'${name}')"><i class="fas fa-trash"></i></button>
    </div>`;
  li.onclick=e=>{if(!e.target.closest('.file-acts'))openFile(name);};
  return li;
}

function filterFiles(q){
  q=q.trim().toLowerCase();
  const f=q?allFiles.filter(f=>f.name.toLowerCase().includes(q)):allFiles;
  renderTree(f);
  if(activeTab)document.querySelectorAll('.file-item').forEach(el=>el.classList.toggle('active',el.dataset.name===activeTab));
}

async function openFile(name){
  const ex=tabs.find(t=>t.name===name);if(ex){activateTab(name);return;}
  setStatus('Cargando '+name+'��');
  try{
    const r=await fetch(API,{method:'POST',body:JSON.stringify({action:'read_file',database:DB,file:name})});
    const j=await r.json();
    if(j.success){tabs.push({name,content:j.content,dirty:false});addTabEl(name);activateTab(name);}
  }catch{
    
  }
}

function addTabEl(name){
  const ic=getFileIcon(name);const bar=document.getElementById('tabBar');
  const t=document.createElement('div');t.className='tab';t.dataset.name=name;
  t.innerHTML=`<i class="${ic.cls} tab-icon" style="color:${ic.color}"></i><span>${name}</span>
    <button class="tab-close" onclick="closeTabEv(event,'${name}')"><i class="fas fa-times"></i></button>`;
  t.onclick=e=>{if(!e.target.closest('.tab-close'))activateTab(name);};
  bar.appendChild(t);
}

function activateTab(name){
  activeTab=name;const tab=tabs.find(t=>t.name===name);if(!tab)return;
  document.getElementById('welcomeScreen').style.display='none';
  document.getElementById('editorWrapper').style.display='flex';
  editor.setValue(tab.content);setEditorMode(name);editor.refresh();editor.focus();
  document.querySelectorAll('.tab').forEach(el=>el.classList.toggle('active',el.dataset.name===name));
  document.querySelectorAll('.file-item').forEach(el=>el.classList.toggle('active',el.dataset.name===name));
  const ic=getFileIcon(name);
  document.getElementById('breadcrumb').innerHTML=`<i class="${ic.cls}" style="color:${ic.color};margin-right:6px"></i>${name}`;
  document.getElementById('fileLangBadge').style.display='flex';
  document.getElementById('fileLang').textContent=name.split('.').pop().toUpperCase();
  document.getElementById('charCount').textContent=`${tab.content.length} chars`;
  setStatus('Listo');
}

function closeTabEv(e,name){e.stopPropagation();closeTab(name);}
function closeTab(name){
  const idx=tabs.findIndex(t=>t.name===name);if(idx===-1)return;
  tabs.splice(idx,1);
  document.querySelectorAll('.tab').forEach(el=>{if(el.dataset.name===name)el.remove();});
  if(activeTab===name){
    if(tabs.length)activateTab(tabs[Math.max(idx-1,0)].name);
    else{activeTab=null;editor.setValue('');
      document.getElementById('welcomeScreen').style.display='flex';
      document.getElementById('editorWrapper').style.display='none';
      document.getElementById('breadcrumb').innerHTML='';
      document.getElementById('fileLangBadge').style.display='none';}
  }
}

function markDirty(name){
  const tab=tabs.find(t=>t.name===name);if(!tab)return;
  tab.content=editor.getValue();tab.dirty=true;
  document.querySelectorAll('.tab').forEach(el=>{if(el.dataset.name===name)el.classList.add('dirty');});
}

function setEditorMode(name){
  const ext=name.split('.').pop().toLowerCase();
  const modes={js:'javascript',ts:'javascript',css:'css',scss:'css',html:'htmlmixed',xml:'xml',json:'application/json'};
  editor.setOption('mode',modes[ext]||'application/x-httpd-php');
}

async function saveFile(){
  if(!activeTab)return false;
  const content=editor.getValue();const tab=tabs.find(t=>t.name===activeTab);
  if(tab){tab.content=content;tab.dirty=false;}
  document.querySelectorAll('.tab').forEach(el=>{if(el.dataset.name===activeTab)el.classList.remove('dirty');});
  setStatus('Guardando��');
  try{
    const r=await fetch(API,{method:'POST',body:JSON.stringify({action:'save_file',database:DB,file:activeTab,content})});
    const j=await r.json();
    if(j.success){showToast('Guardado �� '+activeTab,'success');setStatus('Guardado');return true;}
    else{showToast('Error al guardar','error');return false;}
  }catch{showToast('Demo: guardado local','info');setStatus('Listo');return true;}
}

async function saveAndRun(){
  if(await saveFile()){
    let url=BASE_URL+activeTab;
    if(activeTab.includes('Controller.php'))url=BASE_URL+activeTab.replace('Controller.php','_view.php');
    if(previewWin&&!previewWin.closed){previewWin.location.href=url;previewWin.focus();}
    else previewWin=window.open(url,'DevPreview','width=1280,height=820');
  }
}

let _mmode='file';
function openModal(mode){
  _mmode=mode;
  document.getElementById('modalTitle').textContent=mode==='folder'?'Nueva Carpeta':'Nuevo Archivo';
  document.getElementById('modalInput').placeholder=mode==='folder'?'mi_carpeta':'archivo.php';
  document.getElementById('modalInput').value='';
  document.getElementById('modalOverlay').classList.add('show');
  setTimeout(()=>document.getElementById('modalInput').focus(),80);
}
function closeModal(){document.getElementById('modalOverlay').classList.remove('show');}
async function confirmModal(){
  const name=document.getElementById('modalInput').value.trim();if(!name)return;closeModal();
  if(_mmode==='folder'){showToast('Carpeta "'+name+'" creada','success');return;}
  try{
    await fetch(API,{method:'POST',body:JSON.stringify({action:'create_file',database:DB,file:name})});
    showToast(name+' creado','success');await loadFiles();openFile(name);
  }catch{showToast(name+' creado (demo)','info');allFiles.push({name});renderTree(allFiles);openFile(name);}
}
document.getElementById('modalInput').addEventListener('keydown',e=>{if(e.key==='Enter')confirmModal();});

async function deleteFile(e,name){
  e.stopPropagation();if(!confirm('�0�7Eliminar '+name+'?'))return;
  try{
    await fetch(API,{method:'POST',body:JSON.stringify({action:'delete_file',database:DB,file:name})});
    showToast(name+' eliminado','error');if(activeTab===name)closeTab(name);await loadFiles();
  }catch{showToast('Eliminado (demo)','info');allFiles=allFiles.filter(f=>f.name!==name);renderTree(allFiles);if(activeTab===name)closeTab(name);}
}

async function renameFile(e,name){
  e.stopPropagation();const nn=prompt('Nuevo nombre:',name);if(!nn||nn===name)return;
  showToast('Renombrado a '+nn,'info');
  allFiles=allFiles.map(f=>f.name===name?{name:nn}:f);renderTree(allFiles);
  if(activeTab===name){closeTab(name);}
}

function triggerImport(){document.getElementById('fileImport').click();}
function handleImport(input){
  if(!input.files||!input.files[0])return;
  const file=input.files[0];const reader=new FileReader();
  reader.onload=async e=>{
    try{
      await fetch(API,{method:'POST',body:JSON.stringify({action:'create_file',database:DB,file:file.name})});
      await fetch(API,{method:'POST',body:JSON.stringify({action:'save_file',database:DB,file:file.name,content:e.target.result})});
    }catch{}
    showToast(file.name+' importado','success');await loadFiles();openFile(file.name);
  };
  reader.readAsText(file);input.value='';
}
function downloadCurrent(){
  if(!activeTab){showToast('Sin archivo activo','error');return;}
  const a=document.createElement('a');
  a.href=URL.createObjectURL(new Blob([editor.getValue()],{type:'text/plain;charset=utf-8'}));
  a.download=activeTab;a.click();
}
function toggleSidebar(){document.getElementById('sidebar').classList.toggle('closed');}
function toggleVSP(){document.getElementById('vsp').classList.toggle('open');}
function copyConfig(){
  const t=document.getElementById('sftpConfig').innerText.replace('Copiar','').trim();
  navigator.clipboard.writeText(t).then(()=>showToast('Copiado al portapapeles','success'));
}
function moveMinimap(r){document.getElementById('minimapThumb').style.top=(r*82)+'%';}
function setStatus(m){document.getElementById('statusMsg').textContent=m;}
let _tt=null;
function showToast(msg,type='success'){
  const el=document.getElementById('toast');
  const icons={success:'fas fa-check-circle',error:'fas fa-exclamation-circle',info:'fas fa-info-circle'};
  el.querySelector('.toast-icon').className='toast-icon '+(icons[type]||icons.success);
  document.getElementById('toastMsg').textContent=msg;
  el.className='toast show '+type;
  const bar=el.querySelector('.toast-prog');bar.style.animation='none';bar.offsetHeight;bar.style.animation='';
  if(_tt)clearTimeout(_tt);_tt=setTimeout(()=>el.classList.remove('show'),3200);
}
function showCtx(e){e.preventDefault();const m=document.getElementById('ctxMenu');m.style.display='block';m.style.left=e.pageX+'px';m.style.top=e.pageY+'px';}
function hideCtx(){document.getElementById('ctxMenu').style.display='none';}
</script>
</body>
</html>