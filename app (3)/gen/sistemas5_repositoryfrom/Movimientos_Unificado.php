<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movimiento · ERP</title>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700;800;900&family=Geist+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --ink: #09090b;
            --ink-2: #18181b;
            --ink-3: #52525b;
            --ink-4: #a1a1aa;
            --surface: #ffffff;
            --surface-2: #fafafa;
            --surface-3: #f4f4f5;
            --border: #e4e4e7;
            --border-2: #d4d4d8;
            --accent: #6366f1;
            --accent-dark: #4338ca;
            --accent-light: #eef2ff;
            --green: #10b981;
            --green-dark: #059669;
            --green-light: #d1fae5;
            --red: #ef4444;
            --red-light: #fee2e2;
            --amber: #f59e0b;
            --amber-light: #fef3c7;
            --blue: #3b82f6;
            --blue-light: #dbeafe;
            --r: 8px;
            --r-lg: 12px;
            --topbar-h: 56px;
            --bottombar-h: 72px;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: var(--surface-2);
            font-family: 'Geist', sans-serif;
            color: var(--ink);
            font-size: 13px;
            line-height: 1.5;
            padding-bottom: var(--bottombar-h);
        }

        /* ──── TOPBAR ──── */
        .topbar {
            position: sticky; top: 0; z-index: 300;
            height: var(--topbar-h);
            background: var(--ink-2);
            border-bottom: 1px solid rgba(255,255,255,0.06);
            display: flex; align-items: center; gap: 0;
            padding: 0 1rem;
        }
        .tb-sep { width: 1px; height: 24px; background: rgba(255,255,255,0.1); margin: 0 0.75rem; flex-shrink: 0; }
        .back-btn {
            display: flex; align-items: center; gap: 6px;
            color: rgba(255,255,255,0.55); text-decoration: none;
            font-size: 0.8rem; font-weight: 500;
            padding: 6px 10px; border-radius: 6px;
            transition: all 0.15s; white-space: nowrap;
        }
        .back-btn:hover { color: white; background: rgba(255,255,255,0.08); }

        .doc-info { display: flex; align-items: center; gap: 0.6rem; flex: 1; min-width: 0; }
        .doc-title { color: white; font-weight: 700; font-size: 0.95rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .doc-sub { color: rgba(255,255,255,0.4); font-size: 0.75rem; white-space: nowrap; }

        .nat-badge {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 3px 10px; border-radius: 20px;
            font-size: 0.7rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase;
            flex-shrink: 0;
        }
        .nb-entrada { background: var(--green-light); color: var(--green-dark); }
        .nb-salida { background: var(--red-light); color: var(--red); }
        .nb-neutro { background: var(--amber-light); color: var(--amber); }
        .nb-loading { background: rgba(255,255,255,0.1); color: rgba(255,255,255,0.5); }

        .tb-actions { display: flex; align-items: center; gap: 0.5rem; flex-shrink: 0; }
        .tb-btn {
            height: 32px; padding: 0 12px; border-radius: 6px;
            font-family: 'Geist', sans-serif; font-size: 0.78rem; font-weight: 600;
            cursor: pointer; transition: all 0.15s;
            display: inline-flex; align-items: center; gap: 5px;
            border: 1px solid rgba(255,255,255,0.12);
            background: rgba(255,255,255,0.06); color: rgba(255,255,255,0.75);
        }
        .tb-btn:hover { background: rgba(255,255,255,0.12); color: white; }
        .tb-btn-save {
            background: var(--accent); border-color: var(--accent-dark); color: white; font-weight: 700;
        }
        .tb-btn-save:hover { background: var(--accent-dark); }
        .tb-btn-save:disabled { opacity: 0.45; cursor: not-allowed; }

        /* ──── CONVERSION BANNER ──── */
        .conversion-banner {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding: 0.5rem 1rem;
            display: flex; align-items: center; gap: 0.75rem;
            font-size: 0.8rem; color: rgba(255,255,255,0.8);
        }
        .conv-arrow { color: var(--accent); font-size: 1.1rem; }
        .conv-tag {
            padding: 2px 8px; border-radius: 4px;
            background: rgba(255,255,255,0.12); color: white;
            font-weight: 700; font-size: 0.75rem;
        }
        .conv-btn {
            margin-left: auto; padding: 4px 12px;
            border: 1px solid rgba(255,255,255,0.2);
            background: rgba(255,255,255,0.1); color: white;
            border-radius: 6px; font-size: 0.75rem; font-weight: 600;
            cursor: pointer; transition: 0.15s;
        }
        .conv-btn:hover { background: rgba(255,255,255,0.2); }

        /* ──── MAIN LAYOUT ──── */
        .layout {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 1rem;
            padding: 1rem 1rem;
            max-width: 1600px;
            margin: 0 auto;
        }
        @media (max-width: 1100px) { .layout { grid-template-columns: 1fr; } .side-panel { display: none; } }

        /* ──── CARD ──── */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--r-lg);
            overflow: hidden;
        }
        .card + .card { margin-top: 0.85rem; }
        .ch {
            padding: 0.75rem 1.1rem;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            background: var(--surface-2);
        }
        .ch-l { display: flex; align-items: center; gap: 0.6rem; }
        .ch-icon {
            width: 30px; height: 30px; border-radius: 7px;
            display: flex; align-items: center; justify-content: center; font-size: 0.8rem;
        }
        .chi-accent { background: var(--accent-light); color: var(--accent); }
        .chi-green { background: var(--green-light); color: var(--green-dark); }
        .chi-amber { background: var(--amber-light); color: var(--amber); }
        .chi-slate { background: var(--surface-3); color: var(--ink-3); }
        .ch h6 { font-size: 0.85rem; font-weight: 700; margin: 0; color: var(--ink); }
        .cb { padding: 1.1rem; }

        /* ──── FIELDS ──── */
        .fg2 { display: grid; grid-template-columns: 1fr 1fr; gap: 0.7rem; }
        .fg3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 0.7rem; }
        .fg4 { display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 0.7rem; }
        .cs2 { grid-column: span 2; }
        .cs3 { grid-column: span 3; }
        .cs4 { grid-column: span 4; }
        @media (max-width: 800px) { .fg3, .fg4 { grid-template-columns: 1fr 1fr; } .cs3, .cs4 { grid-column: span 2; } }
        @media (max-width: 480px) { .fg2, .fg3, .fg4 { grid-template-columns: 1fr; } .cs2, .cs3, .cs4 { grid-column: span 1; } }

        .field { display: flex; flex-direction: column; gap: 4px; }
        .field label {
            font-size: 0.7rem; font-weight: 700; color: var(--ink-3);
            text-transform: uppercase; letter-spacing: 0.06em;
        }
        .field label .req { color: var(--red); margin-left: 2px; }

        .field input, .field select, .field textarea {
            border: 1px solid var(--border); border-radius: var(--r);
            padding: 7px 10px; font-size: 0.88rem; font-family: 'Geist', sans-serif;
            color: var(--ink); background: var(--surface); width: 100%;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .field input:focus, .field select:focus, .field textarea:focus {
            outline: none; border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(99,102,241,0.1);
        }
        .field input[readonly] { background: var(--surface-3); color: var(--ink-4); cursor: default; }

        /* Input + Button combo */
        .input-action { display: flex; gap: 0; align-items: stretch; }
        .input-action .select2-container { flex: 1; }
        .input-action .select2-container .select2-selection {
            border-radius: var(--r) 0 0 var(--r) !important;
            border-right: none !important;
        }
        .ia-btn {
            padding: 0 10px; background: var(--surface-3); border: 1px solid var(--border);
            border-radius: 0 var(--r) var(--r) 0; color: var(--ink-3); cursor: pointer;
            font-size: 0.8rem; transition: 0.15s; display: flex; align-items: center;
        }
        .ia-btn:hover { background: var(--accent-light); color: var(--accent); border-color: var(--accent); }

        /* Section label */
        .sec-lbl {
            font-size: 0.68rem; font-weight: 800; color: var(--ink-4);
            text-transform: uppercase; letter-spacing: 0.1em;
            margin: 1rem 0 0.6rem; padding-bottom: 0.4rem;
            border-bottom: 1px solid var(--border);
        }

        /* ──── SELECT2 ──── */
        .select2-container--bootstrap-5 .select2-selection {
            border: 1px solid var(--border) !important;
            border-radius: var(--r) !important;
            min-height: 36px !important;
            font-family: 'Geist', sans-serif;
            font-size: 0.88rem;
        }
        .select2-container--bootstrap-5 .select2-selection:focus-within {
            border-color: var(--accent) !important;
            box-shadow: 0 0 0 3px rgba(99,102,241,0.1) !important;
        }
        .select2-dropdown { border-color: var(--border); border-radius: var(--r-lg); font-family: 'Geist', sans-serif; font-size: 0.88rem; }

        /* ──── SCANNER ZONE ──── */
        .scanner-zone {
            background: linear-gradient(135deg, #f8faff 0%, #f0f4ff 100%);
            border: 1.5px dashed #c7d2fe;
            border-radius: var(--r-lg);
            padding: 1rem;
            margin-bottom: 1rem;
        }
        .scanner-row { display: grid; grid-template-columns: 2.5fr 1fr 0.8fr 0.8fr 0.8fr 0.8fr auto; gap: 0.6rem; align-items: end; }
        @media (max-width: 1000px) { .scanner-row { grid-template-columns: 1fr 1fr; } }
        
        .preview-pill {
            background: rgba(255,255,255,0.9); border: 1px solid var(--border);
            border-radius: 8px; padding: 0.5rem 0.75rem;
            display: flex; align-items: center; justify-content: space-between;
            gap: 0.5rem; font-size: 0.78rem; margin-top: 0.7rem;
        }
        .prev-total { font-family: 'Geist Mono', monospace; font-weight: 700; font-size: 1.05rem; color: var(--green-dark); }

        .add-btn {
            width: 100%; height: 36px; background: var(--green-dark); color: white;
            border: none; border-radius: var(--r); font-family: 'Geist', sans-serif;
            font-size: 0.85rem; font-weight: 700; cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 6px;
            transition: all 0.15s;
        }
        .add-btn:hover { background: #047857; transform: translateY(-1px); }
        .add-btn:active { transform: none; }

        /* ──── TABLA ──── */
        .tbl-wrap { overflow-x: auto; }
        .items-tbl { width: 100%; border-collapse: collapse; font-size: 0.82rem; }
        .items-tbl th {
            padding: 0.55rem 0.85rem; text-align: left;
            font-size: 0.68rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.07em;
            color: var(--ink-3); background: var(--surface-2);
            border-bottom: 2px solid var(--border); white-space: nowrap;
        }
        .items-tbl th.r { text-align: right; }
        .items-tbl th.c { text-align: center; }
        .items-tbl td {
            padding: 0.5rem 0.85rem; border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }
        .items-tbl td.r { text-align: right; }
        .items-tbl td.c { text-align: center; }
        .items-tbl tbody tr { transition: background 0.1s; }
        .items-tbl tbody tr:hover { background: var(--surface-3); }
        .items-tbl tbody tr:last-child td { border-bottom: none; }

        .inline-num {
            border: 1px solid transparent; border-radius: 5px; padding: 3px 6px;
            font-family: 'Geist Mono', monospace; font-size: 0.82rem;
            background: transparent; text-align: right; width: 80px; color: var(--ink);
            transition: 0.12s;
        }
        .inline-num:focus { border-color: var(--accent); background: white; outline: none; box-shadow: 0 0 0 2px rgba(99,102,241,0.1); }
        .inline-num.sm { width: 60px; }

        .rm-btn {
            width: 26px; height: 26px; border-radius: 5px; border: none;
            background: transparent; color: var(--ink-4); cursor: pointer;
            display: flex; align-items: center; justify-content: center; font-size: 0.72rem;
            transition: 0.15s;
        }
        .rm-btn:hover { background: var(--red-light); color: var(--red); }

        .empty-tbl {
            padding: 3rem 1rem; text-align: center; color: var(--ink-4);
        }
        .empty-tbl i { display: block; font-size: 2rem; opacity: 0.2; margin-bottom: 0.6rem; }

        /* Pills */
        .pill { display: inline-block; padding: 2px 8px; border-radius: 20px; font-size: 0.68rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; }
        .p-red { background: var(--red-light); color: var(--red); }
        .p-accent { background: var(--accent-light); color: var(--accent); }
        .p-green { background: var(--green-light); color: var(--green-dark); }
        .p-amber { background: var(--amber-light); color: var(--amber); }
        .p-slate { background: var(--surface-3); color: var(--ink-3); }
        .p-blue { background: var(--blue-light); color: var(--blue); }

        .mono { font-family: 'Geist Mono', monospace; }

        /* ──── ROW ANIMATION ──── */
        @keyframes rowIn { from { opacity:0; background: #eef2ff; } to { opacity:1; background: transparent; } }
        .row-new td { animation: rowIn 0.4s ease; }

        /* ──── SIDE PANEL ──── */
        .side-panel { position: sticky; top: calc(var(--topbar-h) + 1rem); display: flex; flex-direction: column; gap: 0.85rem; align-self: start; }

        /* ──── BOTTOM BAR ──── */
        .bottom-bar {
            position: fixed; bottom: 0; left: 0; right: 0; z-index: 200;
            height: var(--bottombar-h);
            background: var(--surface);
            border-top: 1px solid var(--border);
            box-shadow: 0 -4px 20px rgba(0,0,0,0.06);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 1.25rem; gap: 1rem;
        }
        .bb-totals { display: flex; gap: 1.5rem; align-items: center; overflow: hidden; }
        .bb-tot { display: flex; flex-direction: column; }
        .bb-tot small { font-size: 0.65rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.06em; color: var(--ink-4); }
        .bb-tot span { font-family: 'Geist Mono', monospace; font-weight: 700; font-size: 1rem; color: var(--ink); }
        .bb-tot.main span { font-size: 1.3rem; color: var(--accent); }

        .bb-actions { display: flex; gap: 0.6rem; align-items: center; flex-shrink: 0; }
        .bb-btn {
            height: 38px; padding: 0 1.25rem; border-radius: var(--r);
            font-family: 'Geist', sans-serif; font-size: 0.85rem; font-weight: 700;
            cursor: pointer; transition: all 0.15s; border: none;
            display: inline-flex; align-items: center; gap: 6px;
        }
        .bb-save { background: var(--ink); color: white; }
        .bb-save:hover { background: var(--accent); }
        .bb-cancel { background: var(--surface-3); color: var(--ink-3); border: 1px solid var(--border); }
        .bb-cancel:hover { background: var(--surface-2); }

        /* ──── ESTADO SELECT ──── */
        .estado-wrap { position: relative; }
        .estado-dot { width: 7px; height: 7px; border-radius: 50%; position: absolute; left: 11px; top: 50%; transform: translateY(-50%); pointer-events: none; z-index: 1; }
        .estado-wrap select { padding-left: 25px; }
        .ed-completado { background: var(--green); }
        .ed-borrador { background: var(--ink-4); }
        .ed-anulado { background: var(--red); }

        /* ──── TIPO CHIP ──── */
        .tipo-chip-wrap { display: flex; gap: 0.4rem; flex-wrap: wrap; margin-bottom: 0.7rem; }
        .tipo-chip {
            padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;
            border: 1.5px solid var(--border); background: var(--surface-2); color: var(--ink-3);
            cursor: pointer; transition: 0.15s; white-space: nowrap;
        }
        .tipo-chip:hover { border-color: var(--accent); color: var(--accent); }
        .tipo-chip.active { background: var(--accent); border-color: var(--accent); color: white; font-weight: 700; }
        .tipo-chip.entrada { border-color: var(--green); color: var(--green-dark); }
        .tipo-chip.entrada.active { background: var(--green-dark); border-color: var(--green-dark); color: white; }
        .tipo-chip.salida { border-color: var(--red); color: var(--red); }
        .tipo-chip.salida.active { background: var(--red); border-color: var(--red); color: white; }

        /* ──── CONVERSION FLOW ──── */
        .conv-flow {
            background: var(--ink-2); border-radius: var(--r-lg);
            padding: 0.85rem; display: none; /* shown when editing */
        }
        .conv-flow-title { color: rgba(255,255,255,0.6); font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.07em; margin-bottom: 0.6rem; }
        .conv-types { display: flex; flex-wrap: wrap; gap: 0.4rem; }
        .conv-type-btn {
            padding: 4px 12px; border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.15);
            background: rgba(255,255,255,0.06); color: rgba(255,255,255,0.7);
            font-size: 0.75rem; font-weight: 600; cursor: pointer; transition: 0.15s;
        }
        .conv-type-btn:hover { background: rgba(255,255,255,0.15); color: white; }
        .conv-type-btn.current { background: var(--accent); border-color: var(--accent-dark); color: white; }

        /* ──── ALERTS ──── */
        .alert-inline {
            padding: 0.5rem 0.75rem; border-radius: var(--r);
            border-left: 3px solid; font-size: 0.78rem;
            display: flex; gap: 0.5rem; align-items: flex-start;
            line-height: 1.4;
        }
        .ai-warn { background: var(--amber-light); border-color: var(--amber); color: #78350f; }
        .ai-ok { background: var(--green-light); border-color: var(--green); color: #065f46; }
        .ai-err { background: var(--red-light); border-color: var(--red); color: #991b1b; }
        .ai-info { background: var(--accent-light); border-color: var(--accent); color: var(--accent-dark); }

        /* ──── TOTALS PANEL ──── */
        .tot-rows { display: flex; flex-direction: column; gap: 0; }
        .tr-row { display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0; border-bottom: 1px dashed var(--border); font-size: 0.82rem; }
        .tr-row:last-child { border-bottom: none; }
        .tr-lbl { color: var(--ink-3); }
        .tr-val { font-family: 'Geist Mono', monospace; font-weight: 600; }
        .tr-neg { color: var(--red); }
        .tr-pos { color: var(--accent); }
        .tot-final { display: flex; justify-content: space-between; align-items: baseline; margin-top: 0.75rem; padding-top: 0.85rem; border-top: 2px solid var(--ink); }
        .tf-label { font-weight: 800; font-size: 0.85rem; color: var(--ink); }
        .tf-value { font-family: 'Geist Mono', monospace; font-size: 1.5rem; font-weight: 800; color: var(--accent); }

        /* ──── MODAL ──── */
        .modal-content { border-radius: var(--r-lg); border: none; box-shadow: 0 25px 50px rgba(0,0,0,0.25); }
        .modal-header { background: var(--ink-2); color: white; padding: 0.85rem 1.25rem; border-radius: var(--r-lg) var(--r-lg) 0 0; border: none; }
        .modal-header .btn-close { filter: invert(1) opacity(0.6); }
        .modal-header .btn-close:hover { filter: invert(1) opacity(1); }

        /* ──── MINI BADGE COUNT ──── */
        .cnt-badge { background: var(--accent); color: white; border-radius: 20px; padding: 1px 7px; font-size: 0.7rem; font-weight: 700; margin-left: 4px; }

        @keyframes spin { to { transform: rotate(360deg); } }
        .spin { animation: spin 0.8s linear infinite; }
    </style>
</head>
<body>

<div class="topbar">
    <a href="Movimientos_view.php" class="back-btn">
        <i class="fas fa-arrow-left"></i> Salir
    </a>
    <div class="tb-sep"></div>
    <div class="doc-info">
        <div>
            <div class="doc-title" id="lbl_titulo">Nuevo Movimiento</div>
            <div class="doc-sub" id="lbl_sub">Selecciona el tipo de documento</div>
        </div>
        <span class="nat-badge nb-loading" id="badge_nat">
            <i class="fas fa-spinner spin"></i> &nbsp;
        </span>
    </div>
    <div class="tb-sep"></div>
    <div class="tb-actions">
        <button class="tb-btn" onclick="limpiarTodo()"><i class="fas fa-undo"></i> Limpiar</button>
        <button class="tb-btn tb-btn-save" onclick="guardar()" id="btn_save">
            <i class="fas fa-save"></i> Guardar
        </button>
    </div>
</div>

<div class="conversion-banner" id="conv_banner" style="display:none;">
    <i class="fas fa-exchange-alt conv-arrow"></i>
    <span>Convirtiendo documento base</span>
    <span class="conv-tag" id="conv_source_lbl">—</span>
    <i class="fas fa-long-arrow-alt-right" style="color:rgba(255,255,255,0.4);"></i>
    <span style="color:rgba(255,255,255,0.6);">Selecciona el tipo destino</span>
    <button class="conv-btn" onclick="cancelarConversion()"><i class="fas fa-times"></i> Cancelar conversión</button>
</div>

<div class="layout">

    <div>

        <div class="card">
            <div class="ch">
                <div class="ch-l">
                    <div class="ch-icon chi-accent"><i class="fas fa-file-alt"></i></div>
                    <h6>Documento</h6>
                </div>
                <div id="alerta_hdr"></div>
            </div>
            <div class="cb">
                <input type="hidden" id="movimiento_id_edit">
                <input type="hidden" id="empresa_id" value="1">
                <input type="hidden" id="naturaleza_stock">

                <div class="sec-lbl">Tipo de Movimiento</div>
                <div class="tipo-chip-wrap" id="tipo_chips">
                    <span style="font-size:0.78rem;color:var(--ink-4)"><i class="fas fa-spinner spin"></i> Cargando tipos...</span>
                </div>
                <div class="field" style="margin-bottom:0.9rem;" id="field_tipo">
                    <label>Búsqueda / Tipo personalizado</label>
                    <select class="select2-full" id="tipo_movimiento_id" style="width:100%;"></select>
                </div>

                <div class="conv-flow" id="conv_flow">
                    <div class="conv-flow-title"><i class="fas fa-exchange-alt"></i> &nbsp;Convertir a otro tipo</div>
                    <div class="conv-types" id="conv_types_list"></div>
                </div>

                <div class="sec-lbl">Datos Generales</div>
                <div class="fg4" style="margin-bottom:0.7rem;">
                    <div class="field cs2" id="field_tercero">
                        <label>Tercero <span class="req">*</span></label>
                        <div class="input-action">
                            <select class="select2-full" id="tercero_id" style="width:100%;"></select>
                            <button class="ia-btn" onclick="openModal('terceros','tercero_id')" title="Crear tercero"><i class="fas fa-plus"></i></button>
                        </div>
                    </div>
                    <div class="field">
                        <label>Prefijo</label>
                        <input type="text" id="prefijo" placeholder="Ej. FE" maxlength="10">
                    </div>
                    <div class="field">
                        <label>Consecutivo</label>
                        <input type="number" id="consecutivo" placeholder="Auto" readonly>
                    </div>
                </div>
                <div class="fg4">
                    <div class="field" id="field_fecha">
                        <label>Fecha Emisión <span class="req">*</span></label>
                        <input type="date" id="fecha_emision" required>
                    </div>
                    <div class="field">
                        <label>Fecha Vencimiento</label>
                        <input type="date" id="fecha_vencimiento">
                    </div>
                    <div class="field cs2">
                        <label>Resolución DIAN</label>
                        <select class="select2-full" id="resolucion_dian_id" style="width:100%;"></select>
                    </div>
                    <div class="field cs2" id="field_bodega">
                        <label>Bodega Principal <span class="req">*</span></label>
                        <select class="select2-full" id="bodega_id_global" style="width:100%;"></select>
                    </div>
                    <div class="field">
                        <label>Estado Doc.</label>
                        <div class="estado-wrap">
                            <div class="estado-dot ed-completado" id="dot_estado"></div>
                            <select id="estado_doc" onchange="updateDot(this)">
                                <option value="COMPLETADO">Completado</option>
                                <option value="BORRADOR">Borrador</option>
                                <option value="ANULADO">Anulado</option>
                            </select>
                        </div>
                    </div>
                    <div class="field">
                        <label>Estado DIAN</label>
                        <input type="text" id="estado_dian" placeholder="Sin enviar">
                    </div>
                    <div class="field cs4">
                        <label>Observaciones / Referencia</label>
                        <input type="text" id="observaciones" placeholder="Notas internas, referencia del pedido...">
                    </div>
                </div>
            </div>
        </div>

        <div class="card" id="card_productos">
            <div class="ch">
                <div class="ch-l">
                    <div class="ch-icon chi-green"><i class="fas fa-barcode"></i></div>
                    <h6>Agregar Producto</h6>
                </div>
                <span style="font-size:0.75rem;color:var(--ink-4);">Presiona <kbd style="background:var(--surface-3);border:1px solid var(--border);padding:1px 5px;border-radius:4px;font-family:inherit;font-size:0.7rem;">Enter</kbd> en cantidad para agregar</span>
            </div>
            <div class="cb">
                <div class="scanner-zone">
                    <div class="scanner-row">
                        <div class="field">
                            <label>Producto <span class="req">*</span></label>
                            <div class="input-action">
                                <select class="select2-full" id="item_producto_id" style="width:100%;"></select>
                                <button class="ia-btn" onclick="openModal('productos','item_producto_id')" title="Crear producto"><i class="fas fa-plus"></i></button>
                            </div>
                        </div>
                        <div class="field">
                            <label>Bodega</label>
                            <select class="select2-full" id="item_bodega_id" style="width:100%;"></select>
                        </div>
                        <div class="field">
                            <label>Lote</label>
                            <input type="text" id="item_lote" placeholder="LT-001">
                        </div>
                        <div class="field">
                            <label>Vencimiento</label>
                            <input type="date" id="item_vence">
                        </div>
                        <div class="field">
                            <label>V. Unitario <span class="req">*</span></label>
                            <input type="number" id="item_precio" value="0" min="0" step="0.01" oninput="recalcPreview()">
                        </div>
                        <div class="field">
                            <label>Cantidad <span class="req">*</span></label>
                            <input type="number" id="item_cantidad" value="1" min="0.001" step="0.001" oninput="recalcPreview()" onkeydown="onCantEnter(event)">
                        </div>
                        <div class="field">
                            <label>% Dcto</label>
                            <input type="number" id="item_descuento" value="0" min="0" max="100" step="0.01" oninput="recalcPreview()">
                        </div>
                        <div class="field">
                            <label>% Imp.</label>
                            <input type="number" id="item_impuesto" value="0" min="0" step="0.01" oninput="recalcPreview()">
                        </div>
                    </div>

                    <div id="prev_pill" style="display:none;" class="preview-pill">
                        <div style="font-size:0.78rem;color:var(--ink-3);">
                            <span id="prev_detail"></span>
                        </div>
                        <div class="prev-total" id="prev_total">$0</div>
                    </div>

                    <div style="display:flex;gap:0.5rem;margin-top:0.75rem;">
                        <button class="add-btn" onclick="agregarFila()" style="flex:1;">
                            <i class="fas fa-plus"></i> Añadir al documento
                        </button>
                        <button onclick="limpiarItem()" style="height:36px;padding:0 10px;border-radius:var(--r);border:1px solid var(--border);background:var(--surface);color:var(--ink-3);cursor:pointer;font-size:0.78rem;" title="Limpiar campos">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="ch">
                <div class="ch-l">
                    <div class="ch-icon chi-slate"><i class="fas fa-list"></i></div>
                    <h6>Líneas del Documento <span class="cnt-badge" id="cnt">0</span></h6>
                </div>
                <button id="btn_clear_items" onclick="limpiarItems()" style="display:none;font-size:0.75rem;border:1px solid var(--border);border-radius:5px;padding:3px 8px;background:transparent;color:var(--ink-3);cursor:pointer;">
                    <i class="fas fa-trash me-1"></i> Vaciar
                </button>
            </div>
            <div class="tbl-wrap">
                <table class="items-tbl">
                    <thead>
                        <tr>
                            <th style="width:32px;">#</th>
                            <th>Producto</th>
                            <th>Bodega / Lote</th>
                            <th class="c" style="width:80px;">Cant.</th>
                            <th class="r" style="width:110px;">V.Unit.</th>
                            <th class="c" style="width:65px;">Dcto%</th>
                            <th class="c" style="width:65px;">Imp%</th>
                            <th class="r" style="width:115px;">Total Línea</th>
                            <th style="width:38px;"></th>
                        </tr>
                    </thead>
                    <tbody id="tbody">
                        <tr>
                            <td colspan="9">
                                <div class="empty-tbl">
                                    <i class="fas fa-barcode"></i>
                                    <p>Agrega productos usando el formulario de arriba</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div><div class="side-panel">

        <div class="card">
            <div class="ch">
                <div class="ch-l">
                    <div class="ch-icon chi-accent"><i class="fas fa-calculator"></i></div>
                    <h6>Resumen</h6>
                </div>
            </div>
            <div class="cb">
                <div class="tot-rows">
                    <div class="tr-row"><span class="tr-lbl">Subtotal bruto</span><span class="tr-val" id="s_bruto">$0</span></div>
                    <div class="tr-row"><span class="tr-lbl">Descuentos</span><span class="tr-val tr-neg" id="s_desc">-$0</span></div>
                    <div class="tr-row"><span class="tr-lbl">Subtotal neto</span><span class="tr-val" id="s_neto">$0</span></div>
                    <div class="tr-row"><span class="tr-lbl">Impuestos</span><span class="tr-val tr-pos" id="s_imp">+$0</span></div>
                </div>
                <div class="tot-final">
                    <span class="tf-label">TOTAL</span>
                    <span class="tf-value" id="s_total">$0</span>
                </div>
                <div style="text-align:right;font-size:0.72rem;color:var(--ink-4);margin-top:0.4rem;" id="s_count">0 líneas</div>
            </div>
        </div>

        <div class="card" id="card_config">
            <div class="ch">
                <div class="ch-l">
                    <div class="ch-icon chi-amber"><i class="fas fa-cog"></i></div>
                    <h6>Tipo Activo</h6>
                </div>
            </div>
            <div class="cb">
                <div id="config_content" style="font-size:0.8rem;color:var(--ink-4);">Sin tipo seleccionado</div>
            </div>
        </div>

        <div class="card">
            <div class="cb" style="display:flex;flex-direction:column;gap:0.6rem;">
                <div id="side_alerts"></div>
                <button onclick="guardar()" id="side_save_btn"
                    style="width:100%;padding:0.75rem;border-radius:var(--r-lg);background:var(--ink);border:none;color:white;font-family:'Geist',sans-serif;font-size:0.9rem;font-weight:800;cursor:pointer;transition:all 0.2s;display:flex;align-items:center;justify-content:center;gap:8px;"
                    onmouseover="this.style.background='var(--accent)'" onmouseout="this.style.background='var(--ink)'">
                    <i class="fas fa-save"></i> Guardar Documento
                </button>
            </div>
        </div>

    </div>

</div><div class="bottom-bar">
    <div class="bb-totals">
        <div class="bb-tot">
            <small>Subtotal</small>
            <span id="bb_bruto">$0</span>
        </div>
        <div class="bb-tot" id="bb_box_desc" style="display:none;">
            <small>Descuentos</small>
            <span id="bb_desc" style="color:var(--red);">-$0</span>
        </div>
        <div class="bb-tot" id="bb_box_imp" style="display:none;">
            <small>Impuestos</small>
            <span id="bb_imp" style="color:var(--accent);">+$0</span>
        </div>
        <div class="bb-tot main">
            <small style="color:var(--accent);">Total a Pagar</small>
            <span id="bb_total">$0</span>
        </div>
        <div style="font-size:0.75rem;color:var(--ink-4);margin-left:0.5rem;" id="bb_count">0 líneas</div>
    </div>
    <div class="bb-actions">
        <button class="bb-btn bb-cancel" onclick="limpiarTodo()"><i class="fas fa-times"></i> Cancelar</button>
        <button class="bb-btn bb-save" onclick="guardar()" id="bb_save_btn">
            <i class="fas fa-save"></i> Guardar Documento
        </button>
    </div>
</div>

<div class="modal fade" id="modalPago" tabindex="-1" style="z-index:1080;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:var(--ink-2); color:white; padding: 1rem 1.25rem; border-radius: var(--r-lg) var(--r-lg) 0 0; border: none;">
                <h6 class="modal-title m-0 fw-bold" style="font-family:'Geist', sans-serif;"><i class="fas fa-money-bill-wave" style="color:var(--green-light); margin-right:5px;"></i> Confirmar Pago y Guardar</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: invert(1) opacity(0.6);"></button>
            </div>
            <div class="modal-body" style="padding: 1.5rem;">
                <div style="text-align:center; margin-bottom: 1.5rem;">
                    <span style="font-size:0.85rem; color:var(--ink-4); font-weight:800; text-transform:uppercase; letter-spacing:0.05em;">Total a Pagar</span>
                    <div id="modal_total_pagar" style="font-family:'Geist Mono', monospace; font-size:2.5rem; font-weight:900; color:var(--accent);">
                        $0
                    </div>
                </div>
                
                <div class="field" style="margin-bottom:1.2rem;">
                    <label>Medio de Pago</label>
                    <select id="modal_medio_pago" class="select2-modal" style="width:100%;">
                        <option value="Efectivo">Efectivo</option>
                        <option value="Transferencia">Transferencia</option>
                        <option value="Tarjeta de Crédito">Tarjeta de Crédito</option>
                        <option value="Tarjeta de Débito">Tarjeta de Débito</option>
                        <option value="Crédito/Cartera">Crédito / Cartera</option>
                    </select>
                </div>

                <div class="field" id="box_referencia" style="display:none; margin-bottom:1.2rem;">
                    <label>N° Transferencia / Referencia / Voucher</label>
                    <input type="text" id="modal_referencia" placeholder="Ej: 00458923" style="font-family:'Geist Mono', monospace;">
                </div>

                <div class="field" style="margin-bottom:1.5rem;">
                    <label>Efectivo Recibido (Cuánto me dan)</label>
                    <input type="number" id="modal_monto_recibido" value="" placeholder="0" min="0" step="0.01" oninput="calcularCambioModal()" style="font-family:'Geist Mono', monospace; font-size: 1.5rem; font-weight: 700; color: var(--green-dark); text-align:right; height: 50px;">
                </div>

                <div style="display:flex; justify-content:space-between; align-items:center; padding-top:1rem; border-top:1px dashed var(--border);">
                    <span style="font-size:1rem; font-weight:800; color:var(--ink-3);">Vueltas (Cambio)</span>
                    <span id="modal_lbl_cambio" style="font-family:'Geist Mono', monospace; font-size:1.8rem; font-weight:800; color:var(--accent);">$0</span>
                </div>
            </div>
            <div class="modal-footer" style="background:var(--surface-2); border-top:1px solid var(--border); padding:1rem; display:flex; gap:0.5rem;">
                <button type="button" style="flex:1; height:42px; background:var(--surface-3); color:var(--ink-3); border:1px solid var(--border); border-radius:var(--r); font-weight:700;" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" onclick="ejecutarGuardado()" style="flex:2; height:42px; background:var(--ink); color:white; border:none; border-radius:var(--r); font-weight:800; font-family:'Geist', sans-serif;"><i class="fas fa-check-circle" style="margin-right:5px;"></i> Finalizar e Imprimir</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalQC" tabindex="-1" style="z-index:1080;">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title m-0 fw-bold" id="qcTitle">Creación Rápida</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0" style="height:600px;background:var(--surface-2);">
                <iframe id="qcFrame" style="width:100%;height:100%;border:none;"></iframe>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// ══════ ESTADO GLOBAL ══════
let detalles        = [];
let cId             = 0;
let configTipo      = null;
let dataTipos       = [];
let qcTargetField   = null;
let modalQC;
let modalPagoInst;

// ══════ INIT ══════
$(document).ready(async () => {
    modalQC = new bootstrap.Modal('#modalQC');
    modalPagoInst = new bootstrap.Modal('#modalPago');

    // Inicializar Select2
    ['tercero_id','resolucion_dian_id','bodega_id_global','item_bodega_id'].forEach(id => {
        $(`#${id}`).select2({ theme:'bootstrap-5', placeholder:'Seleccionar...', allowClear: true, width:'100%' });
    });
    $('#tipo_movimiento_id').select2({ theme:'bootstrap-5', placeholder:'Buscar tipo...', width:'100%' });
    
    // Modal de Pago Select2
    $('#modal_medio_pago').select2({ 
        theme:'bootstrap-5', 
        minimumResultsForSearch: Infinity, 
        width:'100%',
        dropdownParent: $('#modalPago')
    });

    // Mostrar/ocultar referencia de forma segura
    $('#modal_medio_pago').on('change', function() {
        const val = $(this).val();
        const boxRef = document.getElementById('box_referencia');
        const inputRef = document.getElementById('modal_referencia');
        
        if(val !== 'Efectivo' && val !== 'Crédito/Cartera') {
            if(boxRef) boxRef.style.display = 'flex';
        } else {
            if(boxRef) boxRef.style.display = 'none';
            if(inputRef) inputRef.value = '';
        }
    });

    $('#item_producto_id').select2({
        theme:'bootstrap-5', placeholder:'Escanear código o buscar nombre...', width:'100%',
        matcher: (params, data) => {
            if (!$.trim(params.term)) return data;
            const q = params.term.toLowerCase();
            return (data.text.toLowerCase().includes(q) || String(data.id).includes(q)) ? data : null;
        }
    });

    // Validar en tiempo real al cambiar campos clave
    $('#tipo_movimiento_id, #tercero_id, #bodega_id_global').on('change', validar);
    $('#fecha_emision').on('change', validar);

    $('#tipo_movimiento_id').on('change', () => {
        const id = $('#tipo_movimiento_id').val();
        if (id) activarTipo(id);
    });

    $('#item_producto_id').on('select2:select', e => {
        const opt = $('#item_producto_id option:selected');
        let precio = 0;
        if (configTipo?.naturaleza_stock === 'ENTRADA') precio = opt.data('costo') || 0;
        else precio = opt.data('precio') || 0;
        
        const iPrecio = document.getElementById('item_precio');
        if(iPrecio) iPrecio.value = precio;
        
        recalcPreview();
        setTimeout(() => { 
            const iCant = document.getElementById('item_cantidad');
            if(iCant) { iCant.focus(); iCant.select(); }
        }, 100);
    });

    // Cargar datos
    await Promise.all([
        cargarTipos(),
        cargarSel('TercerosController.php',          'tercero_id',        ['numero_documento','razon_social','primer_nombre']),
        cargarSel('Dian_resolucionesController.php', 'resolucion_dian_id',['prefijo','numero_resolucion']),
        cargarSel('BodegasController.php',           'bodega_id_global',  ['nombre']),
        cargarSel('BodegasController.php',           'item_bodega_id',    ['nombre']),
        cargarProductos(),
    ]);

    const p       = new URLSearchParams(location.search);
    const editId  = p.get('edit_id');
    const tipoId  = p.get('tipo_id');

    if (editId) {
        await cargarEdicion(editId);
    } else {
        const fEmision = document.getElementById('fecha_emision');
        if(fEmision) fEmision.valueAsDate = new Date();
        if (tipoId) { $('#tipo_movimiento_id').val(tipoId).trigger('change'); }
    }

    validar();
});

// ══════ CARGA DE TIPOS ══════
async function cargarTipos() {
    const res  = await fetch('Tipos_movimientoController.php', { method:'POST', body:JSON.stringify({action:'list',start:0,length:999}) });
    const json = await res.json();
    dataTipos = json.data || [];

    let html = '<option value=""></option>';
    dataTipos.forEach(t => { html += `<option value="${t.id}">${t.nombre}</option>`; });
    $('#tipo_movimiento_id').html(html);

    renderChips();
}

function renderChips() {
    const wrap = document.getElementById('tipo_chips');
    if(!wrap) return;
    if (!dataTipos.length) { wrap.innerHTML = '<span style="color:var(--ink-4);font-size:0.78rem;">Sin tipos disponibles</span>'; return; }
    wrap.innerHTML = dataTipos.map(t => {
        const nat = (t.naturaleza_stock || '').toLowerCase();
        const cls = nat === 'entrada' ? 'entrada' : nat === 'salida' ? 'salida' : '';
        return `<span class="tipo-chip ${cls}" data-id="${t.id}" onclick="activarTipo(${t.id}, true)">${t.nombre}</span>`;
    }).join('');
}

function activarTipo(id, fromChip = false) {
    const config = dataTipos.find(t => t.id == id);
    if (!config) return;
    configTipo = config;

    document.querySelectorAll('.tipo-chip').forEach(c => {
        c.classList.toggle('active', c.dataset.id == id);
    });

    if (fromChip) {
        $('#tipo_movimiento_id').val(id).trigger({ type:'change', skipActivar: true });
    }

    const nStock = document.getElementById('naturaleza_stock');
    if(nStock) nStock.value = config.naturaleza_stock || '';
    
    const lTitulo = document.getElementById('lbl_titulo');
    if(lTitulo) lTitulo.textContent = config.nombre;

    const nat = config.naturaleza_stock || 'NEUTRO';
    const badge = document.getElementById('badge_nat');
    if(badge) {
        badge.className = 'nat-badge ' + (nat==='ENTRADA'?'nb-entrada':nat==='SALIDA'?'nb-salida':'nb-neutro');
        badge.innerHTML = `<i class="fas ${nat==='ENTRADA'?'fa-arrow-down':nat==='SALIDA'?'fa-arrow-up':'fa-arrows-alt'}"></i> ${nat}`;
    }

    if (!$('#bodega_id_global').val() && config.bodeja_id) {
        $('#bodega_id_global').val(config.bodeja_id).trigger('change');
        $('#item_bodega_id').val(config.bodeja_id).trigger('change');
    }

    renderConfigCard(config);
    validar();
}

function renderConfigCard(c) {
    const confCont = document.getElementById('config_content');
    if(!confCont) return;
    const nat = c.naturaleza_stock || '—';
    const natCls = nat==='ENTRADA'?'p-green':nat==='SALIDA'?'p-red':'p-amber';
    confCont.innerHTML = `
        <div style="display:flex;flex-direction:column;gap:0.5rem;">
            <div style="display:flex;justify-content:space-between;align-items:center;padding:0.35rem 0;border-bottom:1px solid var(--border);">
                <span style="color:var(--ink-3);">Tipo</span>
                <strong>${c.nombre}</strong>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:0.35rem 0;border-bottom:1px solid var(--border);">
                <span style="color:var(--ink-3);">Naturaleza stock</span>
                <span class="pill ${natCls}">${nat}</span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:0.35rem 0;border-bottom:1px solid var(--border);">
                <span style="color:var(--ink-3);">Nat. contable</span>
                <span class="pill p-accent">${c.naturaleza_contable||'—'}</span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:0.35rem 0;">
                <span style="color:var(--ink-3);">Afecta costo prom.</span>
                <span class="pill ${c.afecta_costo_promedio==1?'p-green':'p-slate'}">${c.afecta_costo_promedio==1?'Sí':'No'}</span>
            </div>
        </div>
    `;
}

// ══════ CARGAR SELECTS ══════
async function cargarSel(url, id, cols) {
    try {
        const res  = await fetch(url, { method:'POST', body:JSON.stringify({action:'list',start:0,length:9999}) });
        const json = await res.json();
        let html = '<option value=""></option>';
        (json.data||[]).forEach(item => {
            const txt = cols.map(c => item[c]).filter(Boolean).join(' · ');
            html += `<option value="${item.id}">${txt}</option>`;
        });
        $(`#${id}`).html(html);
    } catch(e) { console.warn(id, e); }
}

async function cargarProductos() {
    try {
        const res  = await fetch('ProductosController.php', { method:'POST', body:JSON.stringify({action:'list',start:0,length:9999}) });
        const json = await res.json();
        let html = '<option value=""></option>';
        (json.data||[]).forEach(p => {
            const lbl = p.codigo_estandar_dian ? `[${p.codigo_estandar_dian}] ${p.nombre}` : p.nombre;
            html += `<option value="${p.id}" data-precio="${p.precio_venta_base||0}" data-costo="${p.ultimo_costo_compra||0}">${lbl}</option>`;
        });
        $('#item_producto_id').html(html);
    } catch(e) {}
}

// ══════ CARGAR EDICIÓN ══════
async function cargarEdicion(id) {
    Swal.fire({ title:'Cargando...', allowOutsideClick:false, didOpen:()=>Swal.showLoading() });
    try {
        const [rH, rD] = await Promise.all([
            fetch('MovimientosController.php', { method:'POST', body:JSON.stringify({action:'get', id}) }),
            fetch('Movimientos_detallesController.php', { method:'POST', body:JSON.stringify({action:'list_by_movimiento', movimiento_id:id, start:0, length:1000}) })
        ]);
        const mov  = (await rH.json()).data;
        const dets = (await rD.json()).data || [];

        if (!mov) throw new Error('Movimiento no encontrado');

        $('#tipo_movimiento_id').val(mov.tipo_movimiento_id).trigger('change');

        const mEdit = document.getElementById('movimiento_id_edit'); if(mEdit) mEdit.value = mov.id;
        const lTit = document.getElementById('lbl_titulo'); if(lTit) lTit.textContent = `Editar · ${mov.tipo_nombre || 'Mov. '+mov.id}`;
        const lSub = document.getElementById('lbl_sub'); if(lSub) lSub.textContent = `#${mov.id} · ${fmtFecha(mov.fecha_emision)}`;

        if (mov.tercero_id) {
            if (!$(`#tercero_id option[value='${mov.tercero_id}']`).length)
                $('#tercero_id').append(new Option(mov.tercero_nombre||'Tercero '+mov.tercero_id, mov.tercero_id));
            $('#tercero_id').val(mov.tercero_id).trigger('change');
        }
        if (mov.resolucion_dian_id) $('#resolucion_dian_id').val(mov.resolucion_dian_id).trigger('change');

        ['fecha_emision','fecha_vencimiento','prefijo','consecutivo','estado_dian','observaciones'].forEach(f => {
            const el = document.getElementById(f);
            if (el) el.value = mov[f] || '';
        });
        
        const eDoc = document.getElementById('estado_doc');
        if(eDoc) {
            eDoc.value = mov.estado || 'COMPLETADO';
            updateDot(eDoc);
        }

        const cFlow = document.getElementById('conv_flow');
        if(cFlow) cFlow.style.display = 'block';
        renderConvTypes(mov.tipo_movimiento_id);

        ['btn_save','side_save_btn','bb_save_btn'].forEach(btnId => {
            const el = document.getElementById(btnId);
            if (el) el.innerHTML = '<i class="fas fa-sync-alt"></i> Actualizar Documento';
        });

        detalles = dets.map(d => {
            cId++;
            const cant  = parseFloat(d.cantidad)||0;
            const pu    = parseFloat(d.precio_unitario)||0;
            const pDesc = parseFloat(d.porcentaje_descuento)||0;
            const vNeto = parseFloat(d.subtotal)||0;
            const vImp  = parseFloat(d.impuesto_valor)||0;
            const pImp  = vNeto>0&&vImp>0 ? +(vImp/vNeto*100).toFixed(2) : 0;
            const bruto = cant*pu;
            const desc  = bruto*(pDesc/100);
            return {
                idFila: cId,
                id_db: d.id,
                producto_id: d.producto_id,
                bodega_id: d.bodega_id,
                nombre_producto: d.producto_codigo ? `[${d.producto_codigo}] ${d.producto_nombre||'Prod '+d.producto_id}` : (d.producto_nombre||'Prod '+d.producto_id),
                nombre_bodega: d.bodega_nombre||'—',
                lote: d.lote||'', fecha_vencimiento: d.fecha_vencimiento||'',
                cantidad: cant, precio_unitario: pu,
                porcentaje_descuento: pDesc, porcentaje_impuesto: pImp,
                descuento_valor: desc, impuesto_valor: vImp,
                subtotal_bruto: bruto, subtotal: vNeto,
                total_linea: parseFloat(d.total_linea)||0
            };
        });

        if (detalles.length && detalles[0].bodega_id)
            $('#bodega_id_global').val(detalles[0].bodega_id).trigger('change');

        renderTabla(); validar();
        Swal.close();
    } catch(e) {
        Swal.fire('Error', e.message, 'error').then(()=>location.href='Movimientos_view.php');
    }
}

// ══════ CONVERSIÓN DE TIPO ══════
function renderConvTypes(currentId) {
    const list = document.getElementById('conv_types_list');
    if(!list) return;
    list.innerHTML = dataTipos.map(t =>
        `<button class="conv-type-btn ${t.id==currentId?'current':''}" onclick="convertirA(${t.id})">${t.nombre}</button>`
    ).join('');
}

function convertirA(tipoId) {
    const config = dataTipos.find(t => t.id==tipoId);
    if (!config) return;
    Swal.fire({
        title: `¿Convertir a "${config.nombre}"?`,
        text: 'El documento se guardará como un tipo diferente. Los detalles se conservan.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Sí, convertir',
        confirmButtonColor: '#6366f1',
    }).then(r => {
        if (!r.isConfirmed) return;
        const mEdit = document.getElementById('movimiento_id_edit'); if(mEdit) mEdit.value = '';
        const cFlow = document.getElementById('conv_flow'); if(cFlow) cFlow.style.display = 'none';

        const banner = document.getElementById('conv_banner');
        const cSrc = document.getElementById('conv_source_lbl');
        if(cSrc) cSrc.textContent = configTipo?.nombre || 'Original';
        if(banner) banner.style.display = 'flex';

        activarTipo(tipoId, true);
        Swal.fire({ toast:true, position:'top-end', icon:'info', title:`Convertido a ${config.nombre}`, showConfirmButton:false, timer:2500 });
    });
}

function cancelarConversion() {
    const banner = document.getElementById('conv_banner');
    if(banner) banner.style.display = 'none';
    location.reload();
}

// ══════ PREVIEW ══════
function recalcPreview() {
    const iPrec = document.getElementById('item_precio');
    const iCant = document.getElementById('item_cantidad');
    const iDesc = document.getElementById('item_descuento');
    const iImp  = document.getElementById('item_impuesto');
    
    const precio  = iPrec ? parseFloat(iPrec.value)||0 : 0;
    const cant    = iCant ? parseFloat(iCant.value)||0 : 0;
    const pDesc   = iDesc ? parseFloat(iDesc.value)||0 : 0;
    const pImp    = iImp  ? parseFloat(iImp.value)||0 : 0;
    
    const pill    = document.getElementById('prev_pill');

    if (precio<=0||cant<=0) { 
        if(pill) pill.style.display='none'; 
        return; 
    }

    const bruto = cant*precio;
    const desc  = bruto*(pDesc/100);
    const neto  = bruto-desc;
    const imp   = neto*(pImp/100);
    const total = neto+imp;

    let details = `${cant} × ${fmtN(precio)} = ${fmtN(bruto)}`;
    if (pDesc>0) details += ` − ${pDesc}% (${fmtN(desc)})`;
    if (pImp >0) details += ` + ${pImp}% imp. (${fmtN(imp)})`;
    
    const pDet = document.getElementById('prev_detail'); if(pDet) pDet.textContent = details;
    const pTot = document.getElementById('prev_total'); if(pTot) pTot.textContent  = fmtN(total);
    if(pill) pill.style.display = 'flex';
}

// ══════ AGREGAR FILA ══════
function agregarFila() {
    const idProd   = $('#item_producto_id').val();
    const nomProd  = $('#item_producto_id option:selected').text();
    const idBod    = $('#item_bodega_id').val() || $('#bodega_id_global').val();
    const nomBod   = $('#item_bodega_id option:selected').text() || $('#bodega_id_global option:selected').text() || '—';
    
    const elLote = document.getElementById('item_lote');
    const elVence = document.getElementById('item_vence');
    const elCant = document.getElementById('item_cantidad');
    const elPrecio = document.getElementById('item_precio');
    const elDesc = document.getElementById('item_descuento');
    const elImp = document.getElementById('item_impuesto');

    const lote     = elLote ? elLote.value.trim() : '';
    const vence    = elVence ? elVence.value : '';
    const cant     = elCant ? parseFloat(elCant.value)||0 : 0;
    const precio   = elPrecio ? parseFloat(elPrecio.value)||0 : 0;
    const pDesc    = elDesc ? parseFloat(elDesc.value)||0 : 0;
    const pImp     = elImp ? parseFloat(elImp.value)||0 : 0;

    if (!idProd) { $('#item_producto_id').select2('open'); return; }
    if (cant<=0) return toast('Cantidad inválida','warning');
    if (precio<0) return toast('Precio inválido','warning');

    const bruto = cant*precio;
    const desc  = bruto*(pDesc/100);
    const neto  = bruto-desc;
    const imp   = neto*(pImp/100);
    const total = neto+imp;

    cId++;
    detalles.push({
        idFila: cId, producto_id: idProd, bodega_id: idBod,
        nombre_producto: nomProd, nombre_bodega: nomBod,
        lote, fecha_vencimiento: vence,
        cantidad: cant, precio_unitario: precio,
        porcentaje_descuento: pDesc, porcentaje_impuesto: pImp,
        descuento_valor: desc, impuesto_valor: imp,
        subtotal_bruto: bruto, subtotal: neto, total_linea: total
    });

    limpiarItem();
    renderTabla();
    validar();
    setTimeout(()=>$('#item_producto_id').select2('open'), 100);
}

function onCantEnter(e) { if (e.key==='Enter') { e.preventDefault(); agregarFila(); } }

function limpiarItem() {
    $('#item_producto_id').val('').trigger('change');
    ['item_lote','item_vence'].forEach(id => {
        const el = document.getElementById(id); if(el) el.value='';
    });
    
    const elCant = document.getElementById('item_cantidad'); if(elCant) elCant.value  = 1;
    const elPrec = document.getElementById('item_precio'); if(elPrec) elPrec.value    = 0;
    const elDesc = document.getElementById('item_descuento'); if(elDesc) elDesc.value = 0;
    const elImp = document.getElementById('item_impuesto'); if(elImp) elImp.value  = 0;
    
    const pill = document.getElementById('prev_pill');
    if(pill) pill.style.display = 'none';
}

// ══════ EDICIÓN INLINE ══════
function upd(idFila, campo, valor) {
    const d = detalles.find(x=>x.idFila==idFila);
    if (!d) return;
    d[campo] = parseFloat(valor)||0;
    const bruto = d.cantidad*d.precio_unitario;
    const desc  = bruto*(d.porcentaje_descuento/100);
    const neto  = bruto-desc;
    const imp   = neto*(d.porcentaje_impuesto/100);
    d.descuento_valor=desc; d.impuesto_valor=imp;
    d.subtotal_bruto=bruto; d.subtotal=neto;
    d.total_linea=neto+imp;

    const row = document.getElementById('row_'+idFila);
    if (row) {
        const cTotal = row.querySelector('.cell-total');
        if(cTotal) cTotal.textContent = fmtN(d.total_linea);
    }
    actualizarTotales();
}

// ══════ RENDER TABLA ══════
function renderTabla() {
    const tbody = document.getElementById('tbody');
    if(!tbody) return;
    
    if (!detalles.length) {
        tbody.innerHTML = `<tr><td colspan="9"><div class="empty-tbl"><i class="fas fa-barcode"></i><p>Agrega productos usando el formulario de arriba</p></div></td></tr>`;
        actualizarTotales(); 
        const btnClear = document.getElementById('btn_clear_items');
        if(btnClear) btnClear.style.display = 'none';
        return;
    }
    
    tbody.innerHTML = detalles.slice().reverse().map((d, idx) => `
        <tr class="row-new" id="row_${d.idFila}">
            <td style="color:var(--ink-4);font-size:0.75rem;">${detalles.length-idx}</td>
            <td>
                <div style="font-weight:700;font-size:0.85rem;">${d.nombre_producto}</div>
                <div style="font-size:0.72rem;color:var(--ink-4);">ID:${d.producto_id}</div>
            </td>
            <td style="font-size:0.78rem;color:var(--ink-3);">
                <i class="fas fa-warehouse" style="opacity:0.5;"></i> ${d.nombre_bodega || '—'}
                ${d.lote ? `<br><span class="pill p-blue" style="font-size:0.66rem;">LT: ${d.lote}</span>` : ''}
                ${d.fecha_vencimiento ? `<span style="margin-left:4px;font-size:0.7rem;color:var(--amber);">Vence: ${d.fecha_vencimiento}</span>` : ''}
            </td>
            <td class="c">
                <input class="inline-num sm" type="number" value="${d.cantidad}" min="0.001" step="0.001" onchange="upd(${d.idFila},'cantidad',this.value)">
            </td>
            <td class="r">
                <input class="inline-num" type="number" value="${d.precio_unitario}" min="0" step="0.01" onchange="upd(${d.idFila},'precio_unitario',this.value)">
            </td>
            <td class="c">
                <span class="pill ${d.porcentaje_descuento>0?'p-red':'p-slate'}" style="${d.porcentaje_descuento===0?'opacity:0.4;':''}">${d.porcentaje_descuento}%</span>
            </td>
            <td class="c">
                <span class="pill ${d.porcentaje_impuesto>0?'p-accent':'p-slate'}" style="${d.porcentaje_impuesto===0?'opacity:0.4;':''}">${d.porcentaje_impuesto}%</span>
            </td>
            <td class="r cell-total" style="font-family:'Geist Mono',monospace;font-weight:700;color:var(--accent);font-size:0.95rem;">${fmtN(d.total_linea)}</td>
            <td class="c"><button class="rm-btn" onclick="rmFila(${d.idFila})" title="Quitar"><i class="fas fa-times"></i></button></td>
        </tr>
    `).join('');

    const elCnt = document.getElementById('cnt'); if(elCnt) elCnt.textContent = detalles.length;
    
    const btnClear = document.getElementById('btn_clear_items');
    if(btnClear) btnClear.style.display = detalles.length ? '' : 'none';
    
    actualizarTotales();
}

function rmFila(id) {
    detalles = detalles.filter(d=>d.idFila!==id);
    renderTabla(); validar();
}

function limpiarItems() {
    Swal.fire({title:'¿Vaciar líneas?',icon:'warning',showCancelButton:true,confirmButtonText:'Vaciar',confirmButtonColor:'#ef4444'})
        .then(r=>{ if(r.isConfirmed){ detalles=[]; renderTabla(); validar(); } });
}

// ══════ CÁLCULO DE VUELTAS (MODAL) ══════
function calcularCambioModal() {
    let sTotal = 0;
    detalles.forEach(d => { sTotal += d.total_linea; });
    
    const elMonto = document.getElementById('modal_monto_recibido');
    let recibido = elMonto ? parseFloat(elMonto.value)||0 : 0;
    let cambio = recibido - sTotal;
    
    if (cambio < 0) cambio = 0;
    
    const elCambio = document.getElementById('modal_lbl_cambio');
    if(elCambio) elCambio.textContent = fmtN(cambio);
}

// ══════ TOTALES ══════
function actualizarTotales() {
    let sBruto=0,sDesc=0,sNeto=0,sImp=0,sTotal=0,sCant=0;
    detalles.forEach(d=>{ sBruto+=d.subtotal_bruto; sDesc+=d.descuento_valor; sNeto+=d.subtotal; sImp+=d.impuesto_valor; sTotal+=d.total_linea; sCant+=d.cantidad; });

    const eSBruto = document.getElementById('s_bruto'); if(eSBruto) eSBruto.textContent  = fmtN(sBruto);
    const eSDesc = document.getElementById('s_desc'); if(eSDesc) eSDesc.textContent   = '-'+fmtN(sDesc);
    const eSNeto = document.getElementById('s_neto'); if(eSNeto) eSNeto.textContent   = fmtN(sNeto);
    const eSImp = document.getElementById('s_imp'); if(eSImp) eSImp.textContent    = '+'+fmtN(sImp);
    const eSTotal = document.getElementById('s_total'); if(eSTotal) eSTotal.textContent  = fmtN(sTotal);
    const eSCount = document.getElementById('s_count'); if(eSCount) eSCount.textContent  = `${detalles.length} líneas · ${fmtCant(sCant)} uds`;

    const eBbBruto = document.getElementById('bb_bruto'); if(eBbBruto) eBbBruto.textContent = fmtN(sBruto);
    const eBbDesc = document.getElementById('bb_desc'); if(eBbDesc) eBbDesc.textContent  = '-'+fmtN(sDesc);
    const eBbImp = document.getElementById('bb_imp'); if(eBbImp) eBbImp.textContent   = '+'+fmtN(sImp);
    const eBbTotal = document.getElementById('bb_total'); if(eBbTotal) eBbTotal.textContent = fmtN(sTotal);
    const eBbCount = document.getElementById('bb_count'); if(eBbCount) eBbCount.textContent = `${detalles.length} líneas`;
    
    const bbBoxDesc = document.getElementById('bb_box_desc');
    if(bbBoxDesc) bbBoxDesc.style.display = sDesc>0 ? 'flex' : 'none';
    
    const bbBoxImp = document.getElementById('bb_box_imp');
    if(bbBoxImp) bbBoxImp.style.display  = sImp>0  ? 'flex' : 'none';
}

// ══════ VALIDACIÓN VISUAL ══════
// Ya no desactiva botones, solo actualiza las alertas visuales
function validar() {
    const hayTipo   = !!$('#tipo_movimiento_id').val();
    const hayTercero= !!$('#tercero_id').val();
    const eFecha    = document.getElementById('fecha_emision');
    const hayFecha  = eFecha ? !!eFecha.value : false;
    const hayBodega = !!$('#bodega_id_global').val();
    const hayItems  = detalles.length>0;
    const ok        = hayTipo&&hayTercero&&hayFecha&&hayBodega&&hayItems;

    const cont = document.getElementById('side_alerts');
    if(!cont) return;
    
    const msgs = [];
    if (!hayTipo)   msgs.push({cls:'ai-err',  msg:'Falta: Seleccionar el tipo de movimiento.'});
    if (!hayTercero)msgs.push({cls:'ai-warn', msg:'Falta: Seleccionar el tercero.'});
    if (!hayFecha)  msgs.push({cls:'ai-warn', msg:'Falta: Ingresar la fecha de emisión.'});
    if (!hayBodega) msgs.push({cls:'ai-warn', msg:'Falta: Seleccionar la bodega principal.'});
    if (!hayItems)  msgs.push({cls:'ai-info', msg:'Falta: Agregar al menos un producto.'});
    if (ok)         msgs.push({cls:'ai-ok',   msg:'¡Listo para guardar!'});

    cont.innerHTML = msgs.map(m=>`<div class="alert-inline ${m.cls}" style="margin-bottom:0.35rem;"><i class="fas fa-${m.cls==='ai-err'?'times-circle':m.cls==='ai-ok'?'check-circle':m.cls==='ai-warn'?'exclamation-triangle':'info-circle'}"></i><span>${m.msg}</span></div>`).join('');
}

// ══════ ESTADO DOT ══════
function updateDot(sel) {
    const map = {COMPLETADO:'ed-completado',BORRADOR:'ed-borrador',ANULADO:'ed-anulado'};
    const eDot = document.getElementById('dot_estado');
    if(eDot) eDot.className = 'estado-dot '+(map[sel.value]||'ed-borrador');
}

// ══════ QUICK CREATE MODAL ══════
function openModal(tabla, fieldId) {
    qcTargetField = fieldId;
    const url = tabla.charAt(0).toUpperCase()+tabla.slice(1)+'_view.php';
    const qTitle = document.getElementById('qcTitle'); if(qTitle) qTitle.textContent = `Crear en ${tabla.toUpperCase()}`;
    const qFrame = document.getElementById('qcFrame'); if(qFrame) qFrame.src = url;
    modalQC.show();
}

window.addEventListener('message', e => {
    if (e.data?.type === 'quickCreateSuccess') {
        const {id, text, fieldId} = e.data;
        const f = fieldId || qcTargetField;
        modalQC.hide();
        $(`#${f}`).append(new Option(text, id, true, true)).trigger('change');
        if (f==='item_producto_id') cargarProductos().then(()=>$('#item_producto_id').val(id).trigger('change'));
        toast('Creado y seleccionado','success');
    }
});

// ══════ ABRIR MODAL DE GUARDAR (CON AUTOFOCUS) ══════
function guardar() {
    const tipoId    = $('#tipo_movimiento_id').val();
    const terceroId = $('#tercero_id').val();
    const bodegaId  = $('#bodega_id_global').val();
    const eFecha    = document.getElementById('fecha_emision');
    const fecha     = eFecha ? eFecha.value : '';

    // Validaciones estrictas con SweetAlert y Auto-Enfoque
    if (!tipoId) {
        return Swal.fire({icon: 'warning', title: 'Falta Información', text: 'Por favor, selecciona el tipo de movimiento.', confirmButtonColor: '#6366f1'})
            .then(() => { $('#tipo_movimiento_id').select2('open'); });
    }
    if (!terceroId) {
        return Swal.fire({icon: 'warning', title: 'Falta Información', text: 'Por favor, selecciona el Tercero.', confirmButtonColor: '#6366f1'})
            .then(() => { $('#tercero_id').select2('open'); });
    }
    if (!fecha) {
        return Swal.fire({icon: 'warning', title: 'Falta Información', text: 'Por favor, ingresa la fecha de emisión.', confirmButtonColor: '#6366f1'})
            .then(() => { if(eFecha) { eFecha.scrollIntoView({behavior: 'smooth', block: 'center'}); setTimeout(()=>eFecha.focus(), 300); } });
    }
    if (!bodegaId) {
        return Swal.fire({icon: 'warning', title: 'Falta Información', text: 'Por favor, selecciona la bodega principal.', confirmButtonColor: '#6366f1'})
            .then(() => { $('#bodega_id_global').select2('open'); });
    }
    if (!detalles.length) {
        return Swal.fire({icon: 'warning', title: 'Falta Información', text: 'Debes agregar al menos un producto al documento.', confirmButtonColor: '#6366f1'})
            .then(() => { 
                const cardProd = document.getElementById('card_productos');
                if(cardProd) cardProd.scrollIntoView({behavior: 'smooth', block: 'center'});
                setTimeout(()=>$('#item_producto_id').select2('open'), 400);
            });
    }

    let sTotal=0;
    detalles.forEach(d=>{ sTotal+=d.total_linea; });

    const mTot = document.getElementById('modal_total_pagar'); if(mTot) mTot.textContent = fmtN(sTotal);
    const mRec = document.getElementById('modal_monto_recibido'); if(mRec) mRec.value = ''; 
    const mCam = document.getElementById('modal_lbl_cambio'); if(mCam) mCam.textContent = '$0';
    const mRef = document.getElementById('modal_referencia'); if(mRef) mRef.value = ''; 
    
    $('#modal_medio_pago').val('Efectivo').trigger('change'); 

    modalPagoInst.show();

    setTimeout(() => { 
        const mRec2 = document.getElementById('modal_monto_recibido');
        if(mRec2) mRec2.focus(); 
    }, 400);
}

// ══════ EJECUTAR EL GUARDADO FINAL ══════
async function ejecutarGuardado() {
    const tipoId  = $('#tipo_movimiento_id').val();
    const bodegaId = $('#bodega_id_global').val();
    const eFecha = document.getElementById('fecha_emision');
    const fecha   = eFecha ? eFecha.value : '';
    
    const eEdit = document.getElementById('movimiento_id_edit');
    const editId  = eEdit ? eEdit.value : '';

    let sNeto=0,sDesc=0,sImp=0,sTotal=0;
    detalles.forEach(d=>{ sNeto+=d.subtotal; sDesc+=d.descuento_valor; sImp+=d.impuesto_valor; sTotal+=d.total_linea; });
    
    const eMedio = document.getElementById('modal_medio_pago');
    const medioPago = eMedio ? eMedio.value : 'Efectivo';
    
    const eRef = document.getElementById('modal_referencia');
    const referencia = eRef ? eRef.value.trim() : '';
    
    const eMonto = document.getElementById('modal_monto_recibido');
    const montoRecibido = eMonto ? parseFloat(eMonto.value)||0 : 0;
    
    let cambio = montoRecibido - sTotal;
    if (cambio < 0) cambio = 0;
    
    const eObs = document.getElementById('observaciones');
    let obsOriginal = eObs ? eObs.value.trim() : '';
    let refTexto = referencia ? ` | Ref: ${referencia}` : '';
    let txtPago = `[Pago: ${medioPago}${refTexto} | Recibe: ${fmtN(montoRecibido)} | Vueltas: ${fmtN(cambio)}]`;
    
    let observacionesFinales = obsOriginal ? `${obsOriginal} - ${txtPago}` : txtPago;

    modalPagoInst.hide();

    const eEmp = document.getElementById('empresa_id');
    const eTercero = document.getElementById('tercero_id');
    const eDian = document.getElementById('resolucion_dian_id');
    const ePrefijo = document.getElementById('prefijo');
    const eCons = document.getElementById('consecutivo');
    const eVence = document.getElementById('fecha_vencimiento');
    const eEstDian = document.getElementById('estado_dian');
    const eEstDoc = document.getElementById('estado_doc');

    const payload = {
        action: 'guardar_movimiento_master',
        encabezado: {
            empresa_id:         eEmp ? eEmp.value : 1,
            tipo_movimiento_id: tipoId,
            tercero_id:         eTercero ? ($(eTercero).val()||null) : null,
            resolucion_dian_id: eDian ? ($(eDian).val()||null) : null,
            prefijo:            ePrefijo ? (ePrefijo.value||null) : null,
            consecutivo:        eCons ? (eCons.value||null) : null,
            fecha_emision:      fecha,
            fecha_vencimiento:  eVence ? (eVence.value||null) : null,
            estado_dian:        eEstDian ? (eEstDian.value||null) : null,
            observaciones:      observacionesFinales,
            estado:             eEstDoc ? eEstDoc.value : 'COMPLETADO',
            subtotal:           sNeto.toFixed(2),
            descuento:          sDesc.toFixed(2),
            impuestos:          sImp.toFixed(2),
            total_pagar:        sTotal.toFixed(2),
        },
        detalles: detalles.map(d=>({
            producto_id:          d.producto_id,
            bodega_id:            d.bodega_id||bodegaId,
            lote:                 d.lote||null,
            fecha_vencimiento:    d.fecha_vencimiento||null,
            cantidad:             d.cantidad,
            precio_unitario:      (+d.precio_unitario).toFixed(4),
            porcentaje_descuento: d.porcentaje_descuento,
            impuesto_valor:       d.impuesto_valor.toFixed(2),
            subtotal:             d.subtotal.toFixed(2),
            total_linea:          d.total_linea.toFixed(2),
        }))
    };
    if (editId) payload.encabezado.id = editId;

    try {
        Swal.fire({ title:'Guardando...', allowOutsideClick:false, didOpen:()=>Swal.showLoading() });
        const res  = await fetch('MovimientosController.php', { method:'POST', body:JSON.stringify(payload) });
        const json = await res.json();
        if (json.success) {
            Swal.fire({
                icon:'success', title:'¡Guardado exitoso!',
                showDenyButton:true,
                confirmButtonText:'Ver historial',
                denyButtonText:'Seguir editando',
                confirmButtonColor:'#10b981',
            }).then(r2=>{ if(r2.isConfirmed) location.href='Movimientos_view.php'; });
        } else {
            Swal.fire('Error', json.error||'Error en el servidor','error');
        }
    } catch(e) {
        Swal.fire('Error de conexión','No se pudo conectar con el servidor','error');
    }
}

function limpiarTodo() {
    Swal.fire({title:'¿Salir?',text:'Los cambios no guardados se perderán.',icon:'warning',showCancelButton:true,confirmButtonText:'Salir',confirmButtonColor:'#ef4444'})
        .then(r=>{ if(r.isConfirmed) location.href='Movimientos_view.php'; });
}

// ══════ UTILS ══════
function fmtN(n)    { return '$'+(parseFloat(n)||0).toLocaleString('es-CO',{minimumFractionDigits:0,maximumFractionDigits:0}); }
function fmtCant(n) { return (parseFloat(n)||0).toLocaleString('es-CO',{minimumFractionDigits:0,maximumFractionDigits:3}); }
function fmtFecha(f){ if(!f)return'—'; const d=new Date(f+'T00:00:00'); return isNaN(d)?f:d.toLocaleDateString('es-CO',{day:'2-digit',month:'short',year:'numeric'}); }
function toast(title,icon='success') {
    Swal.fire({toast:true,position:'top-end',icon,title,showConfirmButton:false,timer:2000});
}
</script>
</body>
</html>