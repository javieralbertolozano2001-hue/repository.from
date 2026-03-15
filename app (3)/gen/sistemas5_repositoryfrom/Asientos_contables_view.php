<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Libro Diario · Contabilidad</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            /* Paleta clara / Light Mode */
            --bg:       #f3f6f9; /* Fondo general de la página */
            --bg2:      #ffffff; /* Fondo principal de paneles y topbar */
            --bg3:      #f8fafc; /* Fondos secundarios (tablas, inputs) */
            --panel:    #ffffff; /* Fondo de tarjetas */
            --border:   #e2e8f0; /* Bordes suaves */
            --border2:  #cbd5e1; /* Bordes más marcados (inputs) */
            --ink:      #0f172a; /* Texto principal (casi negro) */
            --ink2:     #475569; /* Texto secundario (gris oscuro) */
            --ink3:     #64748b; /* Texto terciario (gris medio) */
            
            /* Colores de acento (ajustados para buen contraste en blanco) */
            --accent:   #2563eb; /* Azul rey */
            --accent2:  #4f46e5; /* Índigo */
            --green:    #059669; /* Verde esmeralda (texto) */
            --green2:   #10b981; /* Verde esmeralda (fondo) */
            --red:      #e11d48; /* Rojo rosa */
            --red2:     #be123c;
            --amber:    #d97706; /* Naranja/Ambar */
            --amber2:   #b45309;
            
            /* Estilos de forma */
            --r:        8px;
            --r-lg:     14px;
            --shadow:   0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: var(--bg);
            font-family: 'DM Sans', sans-serif;
            color: var(--ink);
            font-size: 13px;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ─── TOPBAR ─── */
        .topbar {
            background: var(--bg2);
            border-bottom: 1px solid var(--border);
            padding: 0 1.5rem;
            height: 58px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 200;
            box-shadow: var(--shadow-sm);
        }
        .tb-brand { display: flex; align-items: center; gap: 0.75rem; }
        .tb-logo {
            width: 34px; height: 34px; border-radius: 9px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem; color: white;
            box-shadow: 0 2px 4px rgba(37, 99, 235, 0.3);
        }
        .tb-title { font-family: 'Syne', sans-serif; font-weight: 700; font-size: 1rem; color: var(--ink); }
        .tb-sub { font-size: 0.72rem; color: var(--ink2); }
        .tb-actions { display: flex; align-items: center; gap: 0.5rem; }
        .tb-btn {
            height: 34px; padding: 0 1rem; border-radius: var(--r);
            font-family: 'DM Sans', sans-serif; font-size: 0.78rem; font-weight: 600;
            cursor: pointer; border: 1px solid var(--border2);
            background: var(--panel); color: var(--ink2); transition: all 0.15s;
            display: inline-flex; align-items: center; gap: 6px;
            box-shadow: var(--shadow-sm);
        }
        .tb-btn:hover { background: var(--bg3); color: var(--ink); border-color: #94a3b8; }
        .tb-btn-accent { background: var(--accent); border-color: transparent; color: white; box-shadow: 0 2px 4px rgba(37,99,235,0.2); }
        .tb-btn-accent:hover { background: #1d4ed8; color: white; }
        .tb-btn-green { background: rgba(16,185,129,0.1); border-color: rgba(16,185,129,0.2); color: var(--green); box-shadow: none; }
        .tb-btn-green:hover { background: rgba(16,185,129,0.2); color: var(--green); }

        /* ─── LAYOUT ─── */
        .page { padding: 1.25rem 1.5rem; max-width: 1700px; margin: 0 auto; }

        /* ─── STAT CARDS ─── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 0.85rem;
            margin-bottom: 1.25rem;
        }
        @media (max-width:1200px) { .stats-grid { grid-template-columns: repeat(3,1fr); } }
        @media (max-width:700px)  { .stats-grid { grid-template-columns: repeat(2,1fr); } }

        .stat-card {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: var(--r-lg);
            padding: 1rem 1.1rem;
            position: relative; overflow: hidden;
            cursor: default;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: var(--shadow-sm);
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow); border-color: var(--border2); }
        .stat-card::before {
            content: '';
            position: absolute; top: 0; left: 0; right: 0; height: 3px;
            background: var(--card-accent, var(--accent));
            border-radius: var(--r-lg) var(--r-lg) 0 0;
        }
        .stat-card .sc-icon {
            width: 32px; height: 32px; border-radius: 8px;
            background: var(--card-icon-bg, rgba(37,99,235,0.1));
            color: var(--card-accent, var(--accent));
            display: flex; align-items: center; justify-content: center;
            font-size: 0.85rem; margin-bottom: 0.75rem;
        }
        .stat-card .sc-lbl { font-size: 0.68rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: var(--ink2); margin-bottom: 0.3rem; }
        .stat-card .sc-val { font-family: 'DM Mono', monospace; font-size: 1.35rem; font-weight: 600; color: var(--ink); line-height: 1.2; }
        .stat-card .sc-sub { font-size: 0.72rem; color: var(--ink3); margin-top: 0.3rem; }
        .stat-card .sc-trend { display: flex; align-items: center; gap: 4px; font-size: 0.72rem; margin-top: 0.4rem; }
        .trend-up { color: var(--green); }
        .trend-dn { color: var(--red); }

        /* ─── MAIN GRID ─── */
        .main-grid { display: grid; grid-template-columns: 1fr 380px; gap: 1rem; }
        @media (max-width:1150px) { .main-grid { grid-template-columns: 1fr; } }

        /* ─── CARD ─── */
        .card {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: var(--r-lg);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }
        .card + .card { margin-top: 1rem; }
        .card-head {
            padding: 0.85rem 1.1rem;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            background: var(--bg2);
        }
        .card-head-l { display: flex; align-items: center; gap: 0.6rem; }
        .ch-icon { width: 30px; height: 30px; border-radius: 7px; display: flex; align-items: center; justify-content: center; font-size: 0.78rem; }
        .chi-blue   { background: rgba(37,99,235,0.1); color: var(--accent); }
        .chi-green  { background: rgba(16,185,129,0.1); color: var(--green); }
        .chi-amber  { background: rgba(245,158,11,0.1); color: var(--amber); }
        .chi-purple { background: rgba(124,58,237,0.1); color: var(--accent2); }
        .chi-red    { background: rgba(225,29,72,0.1); color: var(--red); }
        .card-head h6 { font-size: 0.85rem; font-weight: 700; margin: 0; font-family: 'Syne', sans-serif; color: var(--ink); }
        .card-head small { font-size: 0.72rem; color: var(--ink2); }
        .cb { padding: 1rem 1.1rem; }

        /* ─── TABLA ─── */
        .tbl-wrap { overflow-x: auto; }
        #tblAsientos { width: 100%; border-collapse: collapse; font-size: 0.82rem; }
        #tblAsientos thead th {
            background: var(--bg3);
            padding: 0.75rem 0.85rem;
            text-align: left;
            font-size: 0.65rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em;
            color: var(--ink2); border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }
        #tblAsientos thead th.r { text-align: right; }
        #tblAsientos tbody td {
            padding: 0.65rem 0.85rem; border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }
        #tblAsientos tbody td.r { text-align: right; }
        #tblAsientos tbody tr { transition: background 0.1s; }
        #tblAsientos tbody tr:hover { background: var(--bg3); }
        #tblAsientos tbody tr:last-child td { border-bottom: none; }

        .dt-info, .dataTables_info { font-size: 0.75rem; color: var(--ink2); }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            color: var(--ink2) !important; border: none !important; border-radius: 5px !important;
            padding: 3px 9px !important; font-size: 0.78rem;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--accent) !important; color: white !important; border: none !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover:not(.current) {
            background: var(--bg3) !important; color: var(--ink) !important;
        }
        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            background: var(--bg2) !important; border: 1px solid var(--border2) !important;
            color: var(--ink) !important; border-radius: 6px !important; padding: 4px 8px !important;
            font-family: 'DM Sans', sans-serif; font-size: 0.82rem;
        }
        .dataTables_wrapper .dataTables_length label,
        .dataTables_wrapper .dataTables_filter label { color: var(--ink2); font-size: 0.78rem; }
        .dataTables_wrapper .dataTables_filter input:focus {
            outline: none; border-color: var(--accent) !important;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.15) !important;
        }

        /* ─── PILLS ─── */
        .pill { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 0.66rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; }
        .p-green  { background: rgba(16,185,129,0.1); color: var(--green); border: 1px solid rgba(16,185,129,0.2); }
        .p-red    { background: rgba(225,29,72,0.1); color: var(--red); border: 1px solid rgba(225,29,72,0.2); }
        .p-amber  { background: rgba(245,158,11,0.1);  color: var(--amber); border: 1px solid rgba(245,158,11,0.2); }
        .p-blue   { background: rgba(37,99,235,0.1);  color: var(--accent); border: 1px solid rgba(37,99,235,0.2); }
        .p-purple { background: rgba(124,58,237,0.1);  color: var(--accent2); border: 1px solid rgba(124,58,237,0.2); }
        .p-slate  { background: rgba(0,0,0,0.05); color: var(--ink2); border: 1px solid rgba(0,0,0,0.1); }

        .mono { font-family: 'DM Mono', monospace; }

        /* ─── FILTROS ─── */
        .filter-bar {
            display: flex; align-items: center; gap: 0.6rem; flex-wrap: wrap;
            padding: 0.85rem 1.1rem; border-bottom: 1px solid var(--border);
            background: var(--bg3);
        }
        .filter-bar input, .filter-bar select {
            background: var(--bg2); border: 1px solid var(--border2); color: var(--ink);
            border-radius: var(--r); padding: 6px 10px; font-size: 0.82rem;
            font-family: 'DM Sans', sans-serif; height: 34px;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .filter-bar input:focus, .filter-bar select:focus {
            outline: none; border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
        }
        .filter-bar select option { background: var(--bg2); }
        .filter-bar label { font-size: 0.72rem; color: var(--ink2); font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; white-space: nowrap; }

        /* ─── SIDE PANEL ─── */
        .side { display: flex; flex-direction: column; gap: 1rem; }

        /* ─── CHART BARS ─── */
        .chart-bars { display: flex; align-items: flex-end; gap: 4px; height: 80px; padding: 0 0 4px; }
        .bar-wrap { flex: 1; display: flex; flex-direction: column; align-items: center; gap: 3px; height: 100%; }
        .bar-inner { width: 100%; border-radius: 4px 4px 0 0; min-height: 4px; transition: height 0.4s ease; }
        .bar-db { background: linear-gradient(to top, var(--accent), rgba(37,99,235,0.4)); }
        .bar-cr { background: linear-gradient(to top, var(--green2), rgba(16,185,129,0.4)); }
        .bar-lbl { font-size: 0.6rem; color: var(--ink3); white-space: nowrap; }

        /* ─── BALANCE VISUAL ─── */
        .balance-block { display: flex; flex-direction: column; gap: 0.6rem; }
        .bal-row { display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0; border-bottom: 1px solid var(--border); }
        .bal-row:last-child { border-bottom: none; }
        .bal-lbl { font-size: 0.8rem; color: var(--ink2); }
        .bal-val { font-family: 'DM Mono', monospace; font-size: 0.88rem; font-weight: 600; }
        .bal-final {
            margin-top: 0.6rem; padding: 0.85rem; border-radius: var(--r);
            background: rgba(37,99,235,0.05); border: 1px solid rgba(37,99,235,0.15);
            display: flex; justify-content: space-between; align-items: center;
        }
        .bf-lbl { font-family: 'Syne', sans-serif; font-size: 0.8rem; font-weight: 700; color: var(--ink); }
        .bf-val { font-family: 'DM Mono', monospace; font-size: 1.3rem; font-weight: 700; color: var(--accent); }

        /* ─── MOVE NO CONTABILIZADOS ─── */
        .import-row {
            display: flex; align-items: center; justify-content: space-between;
            padding: 0.55rem 0.75rem; border-radius: var(--r);
            background: var(--bg2); border: 1px solid var(--border);
            margin-bottom: 0.4rem; transition: all 0.15s;
        }
        .import-row:hover { border-color: var(--accent); background: rgba(37,99,235,0.03); box-shadow: var(--shadow-sm); }
        .import-row:last-child { margin-bottom: 0; }
        .ir-info { display: flex; flex-direction: column; gap: 2px; }
        .ir-title { font-size: 0.82rem; font-weight: 600; color: var(--ink); }
        .ir-sub { font-size: 0.72rem; color: var(--ink2); }
        .ir-amt { font-family: 'DM Mono', monospace; font-size: 0.88rem; font-weight: 600; color: var(--accent); text-align: right; }
        .ir-btn {
            padding: 4px 10px; border-radius: 5px; font-size: 0.72rem; font-weight: 700;
            border: 1px solid rgba(16,185,129,0.3); background: rgba(16,185,129,0.1);
            color: var(--green); cursor: pointer; transition: 0.15s; white-space: nowrap; margin-left: 0.75rem;
        }
        .ir-btn:hover { background: rgba(16,185,129,0.2); }

        /* ─── CIERRE MENSUAL ─── */
        .cierre-month {
            display: flex; align-items: center; justify-content: space-between;
            padding: 0.7rem 0.85rem; border-radius: var(--r);
            border: 1px solid var(--border); background: var(--bg2);
            margin-bottom: 0.4rem; transition: 0.15s;
        }
        .cierre-month:hover { border-color: var(--border2); box-shadow: var(--shadow-sm); }
        .cm-period { display: flex; flex-direction: column; gap: 2px; }
        .cm-name { font-size: 0.82rem; font-weight: 700; font-family: 'Syne', sans-serif; color: var(--ink); }
        .cm-count { font-size: 0.7rem; color: var(--ink2); }
        .cm-actions { display: flex; align-items: center; gap: 0.4rem; }
        .cm-total { font-family: 'DM Mono', monospace; font-size: 0.82rem; color: var(--ink2); margin-right: 0.4rem; }

        /* ─── ASIENTO DETALLE DRAWER ─── */
        .drawer-overlay {
            position: fixed; inset: 0; background: rgba(0,0,0,0.4); z-index: 900;
            opacity: 0; pointer-events: none; transition: opacity 0.2s;
            backdrop-filter: blur(2px);
        }
        .drawer-overlay.open { opacity: 1; pointer-events: all; }
        .drawer {
            position: fixed; right: 0; top: 0; bottom: 0; width: 520px; max-width: 95vw;
            background: var(--bg2); border-left: 1px solid var(--border);
            z-index: 901; transform: translateX(100%); transition: transform 0.25s ease;
            display: flex; flex-direction: column; overflow: hidden;
            box-shadow: -4px 0 15px rgba(0,0,0,0.05);
        }
        .drawer.open { transform: translateX(0); }
        .drawer-head {
            padding: 1.25rem; border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between; background: var(--bg3);
        }
        .drawer-head h6 { font-family: 'Syne', sans-serif; font-size: 1.05rem; font-weight: 700; margin: 0; color: var(--ink); }
        .drawer-close {
            width: 32px; height: 32px; border-radius: 6px;
            border: 1px solid var(--border); background: var(--panel);
            color: var(--ink2); cursor: pointer; display: flex; align-items: center; justify-content: center;
            font-size: 0.85rem; transition: 0.15s; box-shadow: var(--shadow-sm);
        }
        .drawer-close:hover { background: rgba(225,29,72,0.1); border-color: rgba(225,29,72,0.3); color: var(--red); }
        .drawer-body { flex: 1; overflow-y: auto; padding: 1.25rem; }

        .asiento-tbl { width: 100%; border-collapse: collapse; font-size: 0.82rem; }
        .asiento-tbl th {
            padding: 0.6rem; text-align: left;
            font-size: 0.65rem; font-weight: 800; text-transform: uppercase;
            color: var(--ink2); border-bottom: 1px solid var(--border); background: var(--bg3);
        }
        .asiento-tbl th.r { text-align: right; }
        .asiento-tbl td { padding: 0.6rem; border-bottom: 1px solid var(--border); vertical-align: middle; }
        .asiento-tbl td.r { text-align: right; }
        .asiento-tbl tfoot td { padding: 0.75rem 0.6rem; font-weight: 700; font-family: 'DM Mono', monospace; border-top: 2px solid var(--border2); }
        .asiento-tbl tfoot td.r { text-align: right; }

        .info-row { display: flex; justify-content: space-between; align-items: center; padding: 0.6rem 0; border-bottom: 1px solid var(--border); font-size: 0.85rem; }
        .info-row:last-child { border-bottom: none; }
        .ir-key { color: var(--ink2); font-weight: 500; }
        .ir-val { font-weight: 600; color: var(--ink); }

        /* ─── MODAL FORM ─── */
        .modal-content { background: var(--bg2); border: 1px solid var(--border); border-radius: var(--r-lg); box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04); }
        .modal-header { background: var(--bg3); border-bottom: 1px solid var(--border); padding: 1.25rem; border-radius: var(--r-lg) var(--r-lg) 0 0; }
        .modal-header .modal-title { font-family: 'Syne', sans-serif; font-size: 1.05rem; font-weight: 700; color: var(--ink); }
        /* Ya no invertimos el botón de cerrar porque en light mode está bien negro */
        
        .modal-body { padding: 1.5rem; }
        .modal-footer { border-top: 1px solid var(--border); padding: 1rem 1.5rem; background: var(--bg3); border-radius: 0 0 var(--r-lg) var(--r-lg); }

        .field { display: flex; flex-direction: column; gap: 6px; margin-bottom: 1rem; }
        .field label { font-size: 0.75rem; font-weight: 700; color: var(--ink2); text-transform: uppercase; letter-spacing: 0.05em; }
        .field input, .field select, .field textarea {
            background: var(--bg2); border: 1px solid var(--border2); color: var(--ink);
            border-radius: var(--r); padding: 9px 12px;
            font-family: 'DM Sans', sans-serif; font-size: 0.9rem; width: 100%;
            transition: 0.15s; box-shadow: inset 0 1px 2px rgba(0,0,0,0.02);
        }
        .field input:focus, .field select:focus, .field textarea:focus {
            outline: none; border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
        }
        .field input::placeholder { color: var(--ink3); }
        .field select option { background: var(--bg2); color: var(--ink); }

        /* ─── DETALLE INLINE (LÍNEAS ASIENTO) ─── */
        .lineas-tbl-wrap { overflow-x: auto; margin: 0.75rem 0; border-radius: var(--r); border: 1px solid var(--border); box-shadow: var(--shadow-sm); }
        .lineas-tbl { width: 100%; border-collapse: collapse; font-size: 0.82rem; background: var(--panel); }
        .lineas-tbl th {
            background: var(--bg3); padding: 0.6rem 0.75rem;
            font-size: 0.65rem; font-weight: 800; text-transform: uppercase; color: var(--ink2);
            border-bottom: 1px solid var(--border); text-align: left;
        }
        .lineas-tbl th.r { text-align: right; }
        .lineas-tbl td { padding: 0.5rem 0.75rem; border-bottom: 1px solid var(--border); vertical-align: middle; }
        .lineas-tbl td.r { text-align: right; }
        .lineas-tbl tbody tr:last-child td { border-bottom: none; }
        .lineas-tbl input {
            background: var(--bg3); border: 1px solid transparent; color: var(--ink);
            border-radius: 5px; padding: 5px 8px; font-family: 'DM Mono', monospace;
            font-size: 0.85rem; width: 100%; transition: 0.15s;
        }
        .lineas-tbl input:focus { border-color: var(--accent); outline: none; background: var(--bg2); box-shadow: 0 0 0 2px rgba(37,99,235,0.15); }
        .lineas-tbl select { background: var(--bg3); border: 1px solid transparent; color: var(--ink); border-radius: 5px; padding: 5px 8px; font-size: 0.85rem; width: 100%; transition: 0.15s; }
        .lineas-tbl select:focus { border-color: var(--accent); outline: none; background: var(--bg2); box-shadow: 0 0 0 2px rgba(37,99,235,0.15); }
        
        .add-linea-btn {
            width: 100%; padding: 8px; border-radius: var(--r); border: 1px dashed var(--border2);
            background: var(--bg3); color: var(--ink2); font-family: 'DM Sans', sans-serif;
            font-size: 0.82rem; font-weight: 600; cursor: pointer; transition: 0.15s;
        }
        .add-linea-btn:hover { border-color: var(--accent); color: var(--accent); background: rgba(37,99,235,0.05); }
        .rm-linea { width: 26px; height: 26px; border: none; background: transparent; color: var(--ink3); cursor: pointer; border-radius: 4px; font-size: 0.8rem; transition: 0.15s; }
        .rm-linea:hover { background: rgba(225,29,72,0.1); color: var(--red); }

        .lineas-totals { display: flex; justify-content: flex-end; gap: 1.5rem; padding: 0.75rem 1rem; border-top: 1px solid var(--border); font-size: 0.85rem; background: var(--bg3); }
        .lt-item { display: flex; flex-direction: column; align-items: flex-end; gap: 2px; }
        .lt-lbl { font-size: 0.65rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: var(--ink2); }
        .lt-val { font-family: 'DM Mono', monospace; font-weight: 700; font-size: 1rem; color: var(--ink); }
        .lt-ok { color: var(--green); }
        .lt-err { color: var(--red); }

        .btn-save {
            height: 38px; padding: 0 1.5rem; border-radius: var(--r);
            background: var(--accent); border: none; color: white;
            font-family: 'DM Sans', sans-serif; font-size: 0.85rem; font-weight: 700;
            cursor: pointer; transition: 0.15s; display: inline-flex; align-items: center; gap: 6px;
            box-shadow: 0 2px 4px rgba(37,99,235,0.2);
        }
        .btn-save:hover { background: #1d4ed8; transform: translateY(-1px); box-shadow: 0 4px 6px rgba(37,99,235,0.3); }
        .btn-cancel {
            height: 38px; padding: 0 1.2rem; border-radius: var(--r);
            background: var(--panel); border: 1px solid var(--border2); color: var(--ink2);
            font-family: 'DM Sans', sans-serif; font-size: 0.85rem; font-weight: 600;
            cursor: pointer; transition: 0.15s;
        }
        .btn-cancel:hover { background: var(--bg3); color: var(--ink); border-color: #94a3b8; }

        /* ─── MISC ─── */
        @keyframes fadeIn { from { opacity:0; transform: translateY(8px); } to { opacity:1; transform: none; } }
        .fade-in { animation: fadeIn 0.3s ease; }
        @keyframes spin { to { transform: rotate(360deg); } }
        .spin { animation: spin 0.8s linear infinite; display: inline-block; }

        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border2); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }</style>
</head>
<body>

<!-- ─── TOPBAR ─── -->
<div class="topbar">
    <div class="tb-brand">
        <div class="tb-logo"><i class="fas fa-book-open"></i></div>
        <div>
            <div class="tb-title">Libro Diario</div>
            <div class="tb-sub">Asientos Contables · <?= date('Y') ?></div>
        </div>
    </div>
    <div class="tb-actions">
        <button class="tb-btn tb-btn-green" onclick="abrirImportador()">
            <i class="fas fa-file-import"></i> Importar Movimientos
        </button>
        <button class="tb-btn" onclick="abrirCierre()">
            <i class="fas fa-calendar-check"></i> Cierre Mensual
        </button>
        <button class="tb-btn tb-btn-accent" onclick="abrirModalNuevo()">
            <i class="fas fa-plus"></i> Nuevo Asiento
        </button>
    </div>
</div>

<!-- ─── PAGE ─── -->
<div class="page">

    <!-- STATS -->
    <div class="stats-grid" id="statsGrid">
        <?php for($i=0;$i<6;$i++): ?>
        <div class="stat-card" style="--card-accent: #5b8af5; --card-icon-bg: rgba(91,138,245,0.1);">
            <div class="sc-icon"><i class="fas fa-circle-notch spin" style="font-size:0.7rem;"></i></div>
            <div class="sc-lbl">Cargando...</div>
            <div class="sc-val">—</div>
        </div>
        <?php endfor; ?>
    </div>

    <!-- MAIN GRID -->
    <div class="main-grid">

        <!-- TABLA PRINCIPAL -->
        <div>
            <div class="card">
                <!-- Filtros -->
                <div class="filter-bar">
                    <label>Desde</label>
                    <input type="date" id="fDesde" oninput="aplicarFiltros()">
                    <label>Hasta</label>
                    <input type="date" id="fHasta" oninput="aplicarFiltros()">
                    <label>Mes</label>
                    <select id="fMes" onchange="filtrarPorMes(this.value)" style="min-width:120px;">
                        <option value="">Todos</option>
                        <?php
                        $meses = ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
                        foreach($meses as $i => $m) {
                            $sel = (date('n')==$i+1) ? 'selected' : '';
                            echo "<option value='".($i+1)."' $sel>$m</option>";
                        }
                        ?>
                    </select>
                    <label>Estado</label>
                    <select id="fEstado" onchange="aplicarFiltros()" style="min-width:110px;">
                        <option value="">Todos</option>
                        <option value="ACTIVO">Activo</option>
                        <option value="CERRADO">Cerrado</option>
                        <option value="ANULADO">Anulado</option>
                    </select>
                    <button class="tb-btn" onclick="limpiarFiltros()" style="margin-left:auto;">
                        <i class="fas fa-times"></i> Limpiar
                    </button>
                </div>

                <div class="card-head">
                    <div class="card-head-l">
                        <div class="ch-icon chi-blue"><i class="fas fa-list"></i></div>
                        <div>
                            <h6>Asientos Registrados</h6>
                            <small id="tbl_count">Cargando...</small>
                        </div>
                    </div>
                    <div style="display:flex;gap:0.4rem;align-items:center;">
                        <button class="tb-btn" id="btnExcel" onclick="exportarExcel()">
                            <i class="fas fa-file-excel"></i> Excel
                        </button>
                        <button class="tb-btn" onclick="recargarTabla()">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                </div>

                <div class="tbl-wrap">
                    <table id="tblAsientos">
                        <thead>
                            <tr>
                                <th style="width:50px;">ID</th>
                                <th>Fecha</th>
                                <th>Concepto</th>
                                <th>Origen</th>
                                <th class="r">Total Débito</th>
                                <th class="r">Total Crédito</th>
                                <th>Estado</th>
                                <th style="width:90px;"></th>
                            </tr>
                        </thead>
                        <tbody id="tblBody">
                            <tr>
                                <td colspan="8" style="text-align:center;padding:3rem;color:var(--ink2);">
                                    <i class="fas fa-circle-notch spin"></i> Cargando asientos...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Paginación manual -->
                <div style="display:flex;align-items:center;justify-content:space-between;padding:0.75rem 1.1rem;border-top:1px solid var(--border);">
                    <span style="font-size:0.75rem;color:var(--ink2);" id="pag_info">—</span>
                    <div style="display:flex;gap:0.3rem;" id="pag_btns"></div>
                </div>
            </div>
        </div>

        <!-- SIDE -->
        <div class="side">

            <!-- Balance del período -->
            <div class="card">
                <div class="card-head">
                    <div class="card-head-l">
                        <div class="ch-icon chi-blue"><i class="fas fa-balance-scale"></i></div>
                        <h6>Balance del Período</h6>
                    </div>
                    <span class="pill p-blue" id="lbl_periodo">Cargando...</span>
                </div>
                <div class="cb">
                    <!-- Mini chart barras mensuales -->
                    <div style="margin-bottom:1rem;">
                        <div style="font-size:0.68rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--ink2);margin-bottom:0.6rem;">
                            Débitos vs Créditos (últimos 6 meses)
                        </div>
                        <div class="chart-bars" id="chartBars">
                            <div style="color:var(--ink3);font-size:0.75rem;margin:auto;"><i class="fas fa-circle-notch spin"></i></div>
                        </div>
                        <div style="display:flex;gap:1rem;margin-top:0.4rem;">
                            <span style="font-size:0.68rem;color:var(--accent);"><span style="display:inline-block;width:8px;height:8px;border-radius:2px;background:var(--accent);margin-right:4px;"></span>Débitos</span>
                            <span style="font-size:0.68rem;color:var(--green);"><span style="display:inline-block;width:8px;height:8px;border-radius:2px;background:var(--green);margin-right:4px;"></span>Créditos</span>
                        </div>
                    </div>

                    <div class="balance-block">
                        <div class="bal-row">
                            <span class="bal-lbl">Total Débitos</span>
                            <span class="bal-val" style="color:var(--accent);" id="bal_debito">$0</span>
                        </div>
                        <div class="bal-row">
                            <span class="bal-lbl">Total Créditos</span>
                            <span class="bal-val" style="color:var(--green);" id="bal_credito">$0</span>
                        </div>
                        <div class="bal-row">
                            <span class="bal-lbl">Asientos del mes</span>
                            <span class="bal-val" id="bal_count">0</span>
                        </div>
                        <div class="bal-row">
                            <span class="bal-lbl">Asientos cerrados</span>
                            <span class="bal-val" id="bal_cerrados">0</span>
                        </div>
                    </div>
                    <div class="bal-final">
                        <span class="bf-lbl">DIFERENCIA</span>
                        <span class="bf-val" id="bal_diff">$0</span>
                    </div>
                    <div id="bal_alerta" style="margin-top:0.6rem;font-size:0.75rem;"></div>
                </div>
            </div>

            <!-- Movimientos sin contabilizar -->
            <div class="card">
                <div class="card-head">
                    <div class="card-head-l">
                        <div class="ch-icon chi-amber"><i class="fas fa-exclamation-triangle"></i></div>
                        <div>
                            <h6>Sin Contabilizar</h6>
                            <small>Movimientos pendientes de asiento</small>
                        </div>
                    </div>
                    <button class="tb-btn" onclick="cargarPendientes()" style="font-size:0.72rem;height:28px;padding:0 8px;">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
                <div class="cb" id="pendientes_wrap">
                    <div style="text-align:center;padding:1.5rem;color:var(--ink2);font-size:0.8rem;">
                        <i class="fas fa-circle-notch spin"></i> Buscando...
                    </div>
                </div>
                <div style="padding:0 1.1rem 1rem;" id="pendientes_footer" style="display:none;">
                    <button class="tb-btn tb-btn-green" style="width:100%;" onclick="importarTodos()">
                        <i class="fas fa-file-import"></i> Importar todos
                    </button>
                </div>
            </div>

            <!-- Cierre mensual rápido -->
            <div class="card">
                <div class="card-head">
                    <div class="card-head-l">
                        <div class="ch-icon chi-purple"><i class="fas fa-lock"></i></div>
                        <div>
                            <h6>Cierres Mensuales</h6>
                            <small>Estado de cada período</small>
                        </div>
                    </div>
                </div>
                <div class="cb" id="cierres_wrap">
                    <div style="text-align:center;padding:1rem;color:var(--ink2);font-size:0.8rem;">
                        <i class="fas fa-circle-notch spin"></i>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- ─── DRAWER DETALLE ASIENTO ─── -->
<div class="drawer-overlay" id="drawerOverlay" onclick="cerrarDrawer()"></div>
<div class="drawer" id="drawer">
    <div class="drawer-head">
        <div>
            <h6 id="drawer_title">Asiento #—</h6>
            <div style="font-size:0.72rem;color:var(--ink2);" id="drawer_sub">—</div>
        </div>
        <div style="display:flex;gap:0.4rem;align-items:center;">
            <button class="tb-btn" id="drawer_edit_btn" onclick="" style="font-size:0.72rem;height:28px;padding:0 10px;">
                <i class="fas fa-edit"></i> Editar
            </button>
            <button class="drawer-close" onclick="cerrarDrawer()"><i class="fas fa-times"></i></button>
        </div>
    </div>
    <div class="drawer-body" id="drawer_body">
        <div style="text-align:center;padding:3rem;color:var(--ink2);"><i class="fas fa-circle-notch spin"></i></div>
    </div>
</div>

<!-- ─── MODAL NUEVO / EDITAR ASIENTO ─── -->
<div class="modal fade" id="modalAsiento" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal_title">Nuevo Asiento Contable</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="m_id">
                <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:0.75rem;margin-bottom:0.75rem;">
                    <div class="field">
                        <label>Fecha <span style="color:var(--red);">*</span></label>
                        <input type="date" id="m_fecha">
                    </div>
                    <div class="field" style="grid-column:span 2;">
                        <label>Concepto <span style="color:var(--red);">*</span></label>
                        <input type="text" id="m_concepto" placeholder="Descripción del asiento...">
                    </div>
                    <div class="field">
                        <label>Movimiento Relacionado</label>
                        <input type="number" id="m_movimiento_id" placeholder="ID de movimiento">
                    </div>
                    <div class="field">
                        <label>Estado</label>
                        <select id="m_estado">
                            <option value="ACTIVO">Activo</option>
                            <option value="CERRADO">Cerrado</option>
                            <option value="ANULADO">Anulado</option>
                        </select>
                    </div>
                    <div class="field">
                        <label>Empresa</label>
                        <input type="number" id="m_empresa_id" value="1">
                    </div>
                </div>

                <!-- Líneas del asiento -->
                <div style="font-size:0.72rem;font-weight:800;text-transform:uppercase;letter-spacing:0.08em;color:var(--ink2);margin-bottom:0.5rem;">
                    Líneas del Asiento (Partida doble)
                </div>
                <div class="lineas-tbl-wrap">
                    <table class="lineas-tbl">
                        <thead>
                            <tr>
                                <th style="width:130px;">Cuenta PUC</th>
                                <th>Nombre cuenta</th>
                                <th style="width:130px;">Tercero</th>
                                <th class="r" style="width:110px;">Débito</th>
                                <th class="r" style="width:110px;">Crédito</th>
                                <th style="width:110px;">Base Grav.</th>
                                <th style="width:30px;"></th>
                            </tr>
                        </thead>
                        <tbody id="lineas_body"></tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" style="color:var(--ink2);font-size:0.75rem;">TOTALES</td>
                                <td class="r" id="tot_debito" style="color:var(--accent);">$0</td>
                                <td class="r" id="tot_credito" style="color:var(--green);">$0</td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    </table>
                    <div class="lineas-totals">
                        <div class="lt-item">
                            <span class="lt-lbl">Diferencia</span>
                            <span class="lt-val" id="tot_diff">$0</span>
                        </div>
                        <div class="lt-item" id="balance_status">
                            <span class="lt-lbl">Balance</span>
                            <span class="lt-val lt-ok"><i class="fas fa-check-circle"></i> OK</span>
                        </div>
                    </div>
                </div>
                <button class="add-linea-btn" onclick="agregarLinea()">
                    <i class="fas fa-plus"></i> Agregar línea contable
                </button>

                <!-- Cargar PUC helper -->
                <div id="pucList" style="display:none;"></div>
            </div>
            <div class="modal-footer">
                <button class="btn-cancel" data-bs-dismiss="modal">Cancelar</button>
                <button class="btn-save" onclick="guardarAsiento()">
                    <i class="fas fa-save"></i> Guardar Asiento
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ─── MODAL IMPORTAR MOVIMIENTOS ─── -->
<div class="modal fade" id="modalImport" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-file-import me-2"></i> Importar Movimientos sin Contabilizar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="importBody">
                <div style="text-align:center;padding:2rem;color:var(--ink2);"><i class="fas fa-circle-notch spin"></i> Buscando movimientos...</div>
            </div>
            <div class="modal-footer">
                <button class="btn-cancel" data-bs-dismiss="modal">Cerrar</button>
                <button class="btn-save" id="btnImportarSelec" onclick="importarSeleccionados()" disabled>
                    <i class="fas fa-file-import"></i> Importar seleccionados
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ─── MODAL CIERRE ─── -->
<div class="modal fade" id="modalCierre" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-calendar-check me-2"></i> Cierre Mensual</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="field">
                    <label>Año</label>
                    <input type="number" id="c_anio" value="<?= date('Y') ?>" min="2000" max="2099">
                </div>
                <div class="field">
                    <label>Mes</label>
                    <select id="c_mes">
                        <?php foreach($meses as $i => $m): ?>
                        <option value="<?= $i+1 ?>" <?= date('n')==$i+1?'selected':'' ?>><?= $m ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div id="cierre_preview" style="margin-top:1rem;"></div>
            </div>
            <div class="modal-footer">
                <button class="btn-cancel" data-bs-dismiss="modal">Cancelar</button>
                <button class="btn-save" onclick="ejecutarCierre()" style="background:var(--accent2);">
                    <i class="fas fa-lock"></i> Ejecutar Cierre
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ─── SCRIPTS ─── -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const API  = 'Asientos_contablesController.php';
const AMOV = 'MovimientosController.php';
const APUC = 'PucController.php';

let modalAsiento, modalImport, modalCierre;
let paginaActual = 1;
let totalPags = 1;
let porPagina = 20;
let dataFiltros = {};
let pucData = [];
let tercerosData = [];
let lineaCount = 0;
let editingId = null;

// ─── INIT ─────────────────────────────────────────────────────────
$(document).ready(async () => {
    modalAsiento = new bootstrap.Modal('#modalAsiento');
    modalImport  = new bootstrap.Modal('#modalImport');
    modalCierre  = new bootstrap.Modal('#modalCierre');

    // Filtro por mes actual por defecto
    const hoy = new Date();
    const y = hoy.getFullYear();
    const m = String(hoy.getMonth()+1).padStart(2,'0');
    document.getElementById('fDesde').value = `${y}-${m}-01`;
    document.getElementById('fHasta').value = `${y}-${m}-${new Date(y,hoy.getMonth()+1,0).getDate().toString().padStart(2,'0')}`;

    await Promise.all([
        cargarStats(),
        cargarTabla(),
        cargarPendientes(),
        cargarCierres(),
        cargarPUC(),
        cargarTerceros(),
    ]);
});

// ─── STATS ────────────────────────────────────────────────────────
async function cargarStats() {
    try {
        const res  = await fetch(API, { method:'POST', body:JSON.stringify({action:'stats_contable'}) });
        const json = await res.json();
        if (!json.success) return;
        const d = json.data;

        const configs = [
            { lbl:'Total Asientos',    val: fmtInt(d.total),      sub:'En el sistema',   icon:'fa-book',          accent:'#5b8af5', bg:'rgba(91,138,245,0.1)' },
            { lbl:'Asientos del Mes',  val: fmtInt(d.mes_actual), sub:'Mes en curso',    icon:'fa-calendar-day',  accent:'#10d98a', bg:'rgba(16,217,138,0.1)' },
            { lbl:'Total Débitos',     val: fmtNum(d.sum_debito), sub:'Período actual',  icon:'fa-arrow-up',      accent:'#5b8af5', bg:'rgba(91,138,245,0.1)' },
            { lbl:'Total Créditos',    val: fmtNum(d.sum_credito),sub:'Período actual',  icon:'fa-arrow-down',    accent:'#10d98a', bg:'rgba(16,217,138,0.1)' },
            { lbl:'Sin Cuadrar',       val: fmtInt(d.descuadrados||0), sub:'Débito ≠ Crédito', icon:'fa-exclamation-triangle', accent:'#f6c90e', bg:'rgba(246,201,14,0.1)' },
            { lbl:'Períodos Cerrados', val: fmtInt(d.cerrados||0),sub:'Cierres ejecutados', icon:'fa-lock',        accent:'#a78bfa', bg:'rgba(167,139,250,0.1)' },
        ];

        document.getElementById('statsGrid').innerHTML = configs.map(c => `
            <div class="stat-card fade-in" style="--card-accent:${c.accent};--card-icon-bg:${c.bg};">
                <div class="sc-icon"><i class="fas ${c.icon}"></i></div>
                <div class="sc-lbl">${c.lbl}</div>
                <div class="sc-val">${c.val}</div>
                <div class="sc-sub">${c.sub}</div>
            </div>
        `).join('');

        // Balance side
        document.getElementById('bal_debito').textContent  = fmtNum(d.sum_debito  || 0);
        document.getElementById('bal_credito').textContent = fmtNum(d.sum_credito || 0);
        document.getElementById('bal_count').textContent   = fmtInt(d.mes_actual  || 0);
        document.getElementById('bal_cerrados').textContent= fmtInt(d.cerrados    || 0);
        const diff = (parseFloat(d.sum_debito)||0) - (parseFloat(d.sum_credito)||0);
        document.getElementById('bal_diff').textContent = fmtNum(Math.abs(diff));
        document.getElementById('bal_diff').style.color = Math.abs(diff) < 0.01 ? 'var(--green)' : 'var(--amber)';
        document.getElementById('bal_alerta').innerHTML = Math.abs(diff) < 0.01
            ? `<div style="color:var(--green);font-size:0.75rem;"><i class="fas fa-check-circle me-1"></i>Libro cuadrado</div>`
            : `<div style="color:var(--amber);font-size:0.75rem;"><i class="fas fa-exclamation-triangle me-1"></i>Diferencia de ${fmtNum(Math.abs(diff))}</div>`;

        // Período label
        const mesActual = new Date().toLocaleString('es-CO',{month:'long',year:'numeric'});
        document.getElementById('lbl_periodo').textContent = mesActual.charAt(0).toUpperCase()+mesActual.slice(1);

        // Chart barras
        renderChart(json.historico || []);

    } catch(e) { console.error(e); }
}

function renderChart(hist) {
    const wrap = document.getElementById('chartBars');
    if (!hist.length) { wrap.innerHTML = '<span style="color:var(--ink3);font-size:0.75rem;margin:auto;">Sin datos</span>'; return; }
    const maxVal = Math.max(...hist.map(h => Math.max(parseFloat(h.db)||0, parseFloat(h.cr)||0)), 1);
    wrap.innerHTML = hist.map(h => {
        const db = (parseFloat(h.db)||0); const cr = (parseFloat(h.cr)||0);
        const hDb = Math.max((db/maxVal)*72, 4); const hCr = Math.max((cr/maxVal)*72, 4);
        return `
            <div class="bar-wrap" title="${h.mes}: Déb ${fmtNum(db)} / Cré ${fmtNum(cr)}">
                <div style="flex:1;display:flex;align-items:flex-end;gap:2px;width:100%;">
                    <div class="bar-inner bar-db" style="height:${hDb}px;flex:1;"></div>
                    <div class="bar-inner bar-cr" style="height:${hCr}px;flex:1;"></div>
                </div>
                <span class="bar-lbl">${(h.mes||'').substring(0,3)}</span>
            </div>`;
    }).join('');
}

// ─── TABLA PRINCIPAL ──────────────────────────────────────────────
async function cargarTabla(pag = 1) {
    paginaActual = pag;
    document.getElementById('tblBody').innerHTML = `<tr><td colspan="8" style="text-align:center;padding:2rem;color:var(--ink2);"><i class="fas fa-circle-notch spin"></i> Cargando...</td></tr>`;

    const payload = {
        action:  'list_filtrado',
        start:   (pag - 1) * porPagina,
        length:  porPagina,
        desde:   document.getElementById('fDesde').value,
        hasta:   document.getElementById('fHasta').value,
        estado:  document.getElementById('fEstado').value,
    };

    try {
        const res  = await fetch(API, { method:'POST', body:JSON.stringify(payload) });
        const json = await res.json();
        if (!json.success) throw new Error(json.error);

        const rows = json.data || [];
        totalPags  = Math.ceil((json.total||0) / porPagina) || 1;

        document.getElementById('tbl_count').textContent = `${json.total||0} asientos encontrados`;

        if (!rows.length) {
            document.getElementById('tblBody').innerHTML = `<tr><td colspan="8"><div style="text-align:center;padding:3rem;color:var(--ink2);"><i class="fas fa-inbox fa-2x" style="opacity:0.2;display:block;margin-bottom:0.5rem;"></i>Sin asientos en este período</div></td></tr>`;
            renderPaginacion(0, 0);
            return;
        }

        document.getElementById('tblBody').innerHTML = rows.map(r => {
            const db = parseFloat(r.total_debito)||0;
            const cr = parseFloat(r.total_credito)||0;
            const cuadra = Math.abs(db-cr) < 0.01;
            const estPill = r.estado==='CERRADO' ? 'p-purple' : r.estado==='ANULADO' ? 'p-red' : 'p-green';
            const origen = r.movimiento_id
                ? `<span class="pill p-blue">Mov. #${r.movimiento_id}</span>`
                : r.nomina_id
                    ? `<span class="pill p-amber">Nóm. #${r.nomina_id}</span>`
                    : `<span class="pill p-slate">Manual</span>`;
            return `
                <tr class="fade-in" style="cursor:pointer;" onclick="verAsiento(${r.id})">
                    <td><span class="mono" style="color:var(--ink2);font-size:0.78rem;">#${r.id}</span></td>
                    <td><span class="mono" style="font-size:0.82rem;">${r.fecha||'—'}</span></td>
                    <td>
                        <div style="font-weight:600;max-width:280px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">${r.concepto||'—'}</div>
                    </td>
                    <td>${origen}</td>
                    <td class="r"><span class="mono" style="color:var(--accent);">${fmtNum(db)}</span></td>
                    <td class="r"><span class="mono" style="color:var(--green);">${fmtNum(cr)}</span></td>
                    <td>
                        <span class="pill ${estPill}">${r.estado||'—'}</span>
                        ${!cuadra ? '<span class="pill p-amber" style="margin-left:4px;"><i class="fas fa-exclamation"></i></span>' : ''}
                    </td>
                    <td onclick="event.stopPropagation()">
                        <div style="display:flex;gap:0.3rem;justify-content:flex-end;">
                            <button onclick="editarAsiento(${r.id})" style="width:26px;height:26px;border-radius:5px;border:1px solid var(--border);background:transparent;color:var(--ink2);cursor:pointer;font-size:0.7rem;transition:0.15s;" title="Editar" onmouseover="this.style.background='rgba(91,138,245,0.15)';this.style.color='var(--accent)'" onmouseout="this.style.background='transparent';this.style.color='var(--ink2)'"><i class="fas fa-edit"></i></button>
                            <button onclick="eliminarAsiento(${r.id})" style="width:26px;height:26px;border-radius:5px;border:1px solid var(--border);background:transparent;color:var(--ink2);cursor:pointer;font-size:0.7rem;transition:0.15s;" title="Eliminar" onmouseover="this.style.background='rgba(245,101,101,0.15)';this.style.color='var(--red)'" onmouseout="this.style.background='transparent';this.style.color='var(--ink2)'"><i class="fas fa-trash"></i></button>
                        </div>
                    </td>
                </tr>`;
        }).join('');

        renderPaginacion(json.total||0, rows.length);

    } catch(e) {
        document.getElementById('tblBody').innerHTML = `<tr><td colspan="8" style="text-align:center;padding:2rem;color:var(--red);">Error: ${e.message}</td></tr>`;
    }
}

function renderPaginacion(total, count) {
    const inicio = (paginaActual - 1) * porPagina + 1;
    const fin    = Math.min(paginaActual * porPagina, total);
    document.getElementById('pag_info').textContent = total > 0 ? `Mostrando ${inicio}–${fin} de ${total}` : 'Sin resultados';

    let btns = '';
    const maxBtns = 5;
    let start = Math.max(1, paginaActual - 2);
    let end   = Math.min(totalPags, start + maxBtns - 1);
    if (start > 1) btns += `<button onclick="cargarTabla(1)" style="padding:3px 9px;border-radius:5px;border:1px solid var(--border);background:var(--bg3);color:var(--ink2);cursor:pointer;font-size:0.75rem;">1</button><span style="color:var(--ink3);padding:0 2px;">…</span>`;
    for (let i = start; i <= end; i++) {
        btns += `<button onclick="cargarTabla(${i})" style="padding:3px 9px;border-radius:5px;border:1px solid ${i===paginaActual?'var(--accent)':'var(--border)'};background:${i===paginaActual?'var(--accent)':'var(--bg3)'};color:${i===paginaActual?'white':'var(--ink2)'};cursor:pointer;font-size:0.75rem;">${i}</button>`;
    }
    if (end < totalPags) btns += `<span style="color:var(--ink3);padding:0 2px;">…</span><button onclick="cargarTabla(${totalPags})" style="padding:3px 9px;border-radius:5px;border:1px solid var(--border);background:var(--bg3);color:var(--ink2);cursor:pointer;font-size:0.75rem;">${totalPags}</button>`;
    document.getElementById('pag_btns').innerHTML = btns;
}

function aplicarFiltros() { cargarTabla(1); }
function recargarTabla()  { cargarTabla(paginaActual); cargarStats(); cargarPendientes(); }

function filtrarPorMes(mes) {
    if (!mes) { document.getElementById('fDesde').value=''; document.getElementById('fHasta').value=''; cargarTabla(1); return; }
    const y = parseInt(document.getElementById('c_anio')?.value || new Date().getFullYear());
    const m = parseInt(mes);
    document.getElementById('fDesde').value = `${y}-${String(m).padStart(2,'0')}-01`;
    document.getElementById('fHasta').value = `${y}-${String(m).padStart(2,'0')}-${new Date(y,m,0).getDate().toString().padStart(2,'0')}`;
    cargarTabla(1);
}

function limpiarFiltros() {
    document.getElementById('fDesde').value='';
    document.getElementById('fHasta').value='';
    document.getElementById('fEstado').value='';
    document.getElementById('fMes').value='';
    cargarTabla(1);
}

// ─── DRAWER VER ASIENTO ───────────────────────────────────────────
async function verAsiento(id) {
    document.getElementById('drawerOverlay').classList.add('open');
    document.getElementById('drawer').classList.add('open');
    document.getElementById('drawer_title').textContent = `Asiento #${id}`;
    document.getElementById('drawer_sub').textContent = 'Cargando...';
    document.getElementById('drawer_edit_btn').onclick = () => editarAsiento(id);
    document.getElementById('drawer_body').innerHTML = `<div style="text-align:center;padding:3rem;color:var(--ink2);"><i class="fas fa-circle-notch spin"></i></div>`;

    try {
        const res  = await fetch(API, { method:'POST', body:JSON.stringify({action:'get_with_detalles', id}) });
        const json = await res.json();
        if (!json.success) throw new Error(json.error);
        const a = json.asiento;
        const d = json.detalles || [];

        document.getElementById('drawer_title').textContent = `Asiento #${a.id}`;
        document.getElementById('drawer_sub').textContent   = `${a.fecha} · ${a.estado}`;

        const db = parseFloat(a.total_debito)||0;
        const cr = parseFloat(a.total_credito)||0;
        const cuadra = Math.abs(db-cr)<0.01;

        document.getElementById('drawer_body').innerHTML = `
            <div style="margin-bottom:1.25rem;">
                <div class="info-row"><span class="ir-key">Fecha</span><span class="ir-val mono">${a.fecha||'—'}</span></div>
                <div class="info-row"><span class="ir-key">Concepto</span><span class="ir-val">${a.concepto||'—'}</span></div>
                <div class="info-row"><span class="ir-key">Origen</span><span class="ir-val">${a.movimiento_id?'Movimiento #'+a.movimiento_id:a.nomina_id?'Nómina #'+a.nomina_id:'Manual'}</span></div>
                <div class="info-row"><span class="ir-key">Estado</span><span class="ir-val"><span class="pill ${a.estado==='CERRADO'?'p-purple':a.estado==='ANULADO'?'p-red':'p-green'}">${a.estado||'—'}</span></span></div>
                <div class="info-row">
                    <span class="ir-key">Balance</span>
                    <span class="ir-val" style="color:${cuadra?'var(--green)':'var(--amber)'};">
                        <i class="fas ${cuadra?'fa-check-circle':'fa-exclamation-triangle'}"></i>
                        ${cuadra?'Cuadrado':'Descuadrado ('+fmtNum(Math.abs(db-cr))+')'}
                    </span>
                </div>
            </div>

            <div style="font-size:0.7rem;font-weight:800;text-transform:uppercase;letter-spacing:0.08em;color:var(--ink2);margin-bottom:0.5rem;">
                Partidas (${d.length} líneas)
            </div>
            <table class="asiento-tbl">
                <thead>
                    <tr>
                        <th>Cuenta</th>
                        <th>Tercero</th>
                        <th class="r">Débito</th>
                        <th class="r">Crédito</th>
                    </tr>
                </thead>
                <tbody>
                    ${d.map(l => `
                        <tr>
                            <td>
                                <div style="font-weight:700;font-size:0.82rem;color:var(--accent);">${l.puc_codigo||'—'}</div>
                                <div style="font-size:0.72rem;color:var(--ink2);">${l.puc_nombre||''}</div>
                            </td>
                            <td style="font-size:0.78rem;">${l.tercero_nombre||'—'}</td>
                            <td class="r" style="color:var(--accent);">${parseFloat(l.debito)>0?fmtNum(l.debito):'—'}</td>
                            <td class="r" style="color:var(--green);">${parseFloat(l.credito)>0?fmtNum(l.credito):'—'}</td>
                        </tr>`).join('')}
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2" style="color:var(--ink2);font-size:0.75rem;">TOTALES</td>
                        <td class="r" style="color:var(--accent);">${fmtNum(db)}</td>
                        <td class="r" style="color:var(--green);">${fmtNum(cr)}</td>
                    </tr>
                </tfoot>
            </table>
        `;

    } catch(e) {
        document.getElementById('drawer_body').innerHTML = `<div style="color:var(--red);padding:1rem;">Error: ${e.message}</div>`;
    }
}

function cerrarDrawer() {
    document.getElementById('drawerOverlay').classList.remove('open');
    document.getElementById('drawer').classList.remove('open');
}

// ─── PUC Y TERCEROS ───────────────────────────────────────────────
async function cargarPUC() {
    try {
        const res  = await fetch(APUC, { method:'POST', body:JSON.stringify({action:'list',start:0,length:9999}) });
        const json = await res.json();
        pucData = json.data || [];
    } catch(e) {}
}

async function cargarTerceros() {
    try {
        const res  = await fetch('TercerosController.php', { method:'POST', body:JSON.stringify({action:'list',start:0,length:9999}) });
        const json = await res.json();
        tercerosData = json.data || [];
    } catch(e) {}
}

function pucOptions(selectedId) {
    return `<option value="">— Buscar —</option>` + pucData.map(p =>
        `<option value="${p.id}" ${p.id==selectedId?'selected':''}>[${p.codigo}] ${p.nombre}</option>`
    ).join('');
}
function terceroOptions(selectedId) {
    return `<option value="">— Ninguno —</option>` + tercerosData.map(t => {
        const nom = t.razon_social || `${t.primer_nombre||''} ${t.primer_apellido||''}`.trim();
        return `<option value="${t.id}" ${t.id==selectedId?'selected':''}>${nom}</option>`;
    }).join('');
}

// ─── MODAL NUEVO / EDITAR ─────────────────────────────────────────
function abrirModalNuevo() {
    editingId = null;
    document.getElementById('modal_title').textContent = 'Nuevo Asiento Contable';
    document.getElementById('m_id').value       = '';
    document.getElementById('m_fecha').value    = new Date().toISOString().substring(0,10);
    document.getElementById('m_concepto').value = '';
    document.getElementById('m_movimiento_id').value = '';
    document.getElementById('m_estado').value   = 'ACTIVO';
    document.getElementById('m_empresa_id').value = '1';
    document.getElementById('lineas_body').innerHTML = '';
    lineaCount = 0;
    agregarLinea(); agregarLinea();
    recalcTotales();
    modalAsiento.show();
}

async function editarAsiento(id) {
    editingId = id;
    document.getElementById('modal_title').textContent = `Editar Asiento #${id}`;
    cerrarDrawer();

    try {
        Swal.fire({ title:'Cargando...', allowOutsideClick:false, didOpen:()=>Swal.showLoading() });
        const res  = await fetch(API, { method:'POST', body:JSON.stringify({action:'get_with_detalles', id}) });
        const json = await res.json();
        if (!json.success) throw new Error(json.error);
        const a = json.asiento;
        const d = json.detalles || [];
        Swal.close();

        document.getElementById('m_id').value             = a.id;
        document.getElementById('m_fecha').value          = a.fecha||'';
        document.getElementById('m_concepto').value       = a.concepto||'';
        document.getElementById('m_movimiento_id').value  = a.movimiento_id||'';
        document.getElementById('m_estado').value         = a.estado||'ACTIVO';
        document.getElementById('m_empresa_id').value     = a.empresa_id||'1';

        document.getElementById('lineas_body').innerHTML = '';
        lineaCount = 0;
        d.forEach(l => agregarLinea(l));
        if (!d.length) { agregarLinea(); agregarLinea(); }
        recalcTotales();
        modalAsiento.show();
    } catch(e) { Swal.fire('Error', e.message, 'error'); }
}

function agregarLinea(data = {}) {
    lineaCount++;
    const id = lineaCount;
    const tr = document.createElement('tr');
    tr.id = `linea_${id}`;
    tr.innerHTML = `
        <td><select onchange="recalcTotales()" id="lp_${id}" style="background:var(--bg3);border:1px solid transparent;color:var(--ink);border-radius:5px;padding:3px 4px;font-size:0.78rem;width:100%;min-width:120px;">${pucOptions(data.puc_id||'')}</select></td>
        <td style="font-size:0.75rem;color:var(--ink2);" id="lp_nombre_${id}">${data.puc_nombre||'—'}</td>
        <td><select id="lt_${id}" style="background:var(--bg3);border:1px solid transparent;color:var(--ink);border-radius:5px;padding:3px 4px;font-size:0.78rem;width:100%;min-width:100px;">${terceroOptions(data.tercero_id||'')}</select></td>
        <td class="r"><input type="number" id="ld_${id}" value="${data.debito||0}" min="0" step="0.01" oninput="recalcTotales()" style="text-align:right;"></td>
        <td class="r"><input type="number" id="lc_${id}" value="${data.credito||0}" min="0" step="0.01" oninput="recalcTotales()" style="text-align:right;"></td>
        <td><input type="number" id="lb_${id}" value="${data.base_gravable||0}" min="0" step="0.01" oninput="recalcTotales()"></td>
        <td><button class="rm-linea" onclick="rmLinea(${id})" title="Quitar"><i class="fas fa-times"></i></button></td>
    `;
    document.getElementById('lineas_body').appendChild(tr);

    // Al cambiar cuenta PUC, mostrar nombre
    document.getElementById(`lp_${id}`).addEventListener('change', function() {
        const puc = pucData.find(p => p.id == this.value);
        document.getElementById(`lp_nombre_${id}`).textContent = puc ? puc.nombre : '—';
    });
}

function rmLinea(id) {
    const el = document.getElementById(`linea_${id}`);
    if (el) el.remove();
    recalcTotales();
}

function recalcTotales() {
    let db = 0, cr = 0;
    document.querySelectorAll('#lineas_body tr').forEach(tr => {
        const n = tr.id.replace('linea_','');
        db += parseFloat(document.getElementById(`ld_${n}`)?.value||0);
        cr += parseFloat(document.getElementById(`lc_${n}`)?.value||0);
    });
    document.getElementById('tot_debito').textContent  = fmtNum(db);
    document.getElementById('tot_credito').textContent = fmtNum(cr);
    const diff = db - cr;
    const diffEl = document.getElementById('tot_diff');
    const statEl = document.getElementById('balance_status');
    diffEl.textContent = fmtNum(Math.abs(diff));
    diffEl.style.color = Math.abs(diff)<0.01 ? 'var(--green)' : 'var(--amber)';
    statEl.innerHTML = `<span class="lt-lbl">Balance</span><span class="lt-val ${Math.abs(diff)<0.01?'lt-ok':'lt-err'}"><i class="fas ${Math.abs(diff)<0.01?'fa-check-circle':'fa-times-circle'}"></i> ${Math.abs(diff)<0.01?'OK':'Descuadrado'}</span>`;
}

async function guardarAsiento() {
    const lineas = [];
    document.querySelectorAll('#lineas_body tr').forEach(tr => {
        const n = tr.id.replace('linea_','');
        const pucId = document.getElementById(`lp_${n}`)?.value;
        if (!pucId) return;
        lineas.push({
            puc_id:        pucId,
            tercero_id:    document.getElementById(`lt_${n}`)?.value || null,
            debito:        parseFloat(document.getElementById(`ld_${n}`)?.value)||0,
            credito:       parseFloat(document.getElementById(`lc_${n}`)?.value)||0,
            base_gravable: parseFloat(document.getElementById(`lb_${n}`)?.value)||0,
        });
    });

    if (!document.getElementById('m_fecha').value) return toast('Falta la fecha','warning');
    if (!document.getElementById('m_concepto').value) return toast('Falta el concepto','warning');
    if (!lineas.length) return toast('Agrega al menos una línea contable','warning');

    const totDb = lineas.reduce((s,l)=>s+l.debito, 0);
    const totCr = lineas.reduce((s,l)=>s+l.credito, 0);

    const payload = {
        action: document.getElementById('m_id').value ? 'update_full' : 'create_full',
        asiento: {
            id:           document.getElementById('m_id').value || undefined,
            empresa_id:   document.getElementById('m_empresa_id').value,
            movimiento_id:document.getElementById('m_movimiento_id').value || null,
            fecha:        document.getElementById('m_fecha').value,
            concepto:     document.getElementById('m_concepto').value,
            total_debito: totDb.toFixed(2),
            total_credito:totCr.toFixed(2),
            estado:       document.getElementById('m_estado').value,
        },
        lineas,
    };

    try {
        Swal.fire({ title:'Guardando...', allowOutsideClick:false, didOpen:()=>Swal.showLoading() });
        const res  = await fetch(API, { method:'POST', body:JSON.stringify(payload) });
        const json = await res.json();
        if (!json.success) throw new Error(json.error);
        Swal.fire({ icon:'success', title:'¡Guardado!', timer:1500, showConfirmButton:false });
        modalAsiento.hide();
        recargarTabla();
    } catch(e) { Swal.fire('Error', e.message, 'error'); }
}

async function eliminarAsiento(id) {
    const r = await Swal.fire({ title:'¿Eliminar asiento #'+id+'?', text:'Esta acción no se puede deshacer.', icon:'warning', showCancelButton:true, confirmButtonText:'Eliminar', confirmButtonColor:'#f56565', cancelButtonText:'Cancelar' });
    if (!r.isConfirmed) return;
    const res  = await fetch(API, { method:'POST', body:JSON.stringify({action:'delete', id}) });
    const json = await res.json();
    if (json.success) { toast('Asiento eliminado'); recargarTabla(); }
    else Swal.fire('Error', json.error, 'error');
}

// ─── PENDIENTES (sin contabilizar) ───────────────────────────────
async function cargarPendientes() {
    document.getElementById('pendientes_wrap').innerHTML = `<div style="text-align:center;padding:1rem;color:var(--ink2);font-size:0.8rem;"><i class="fas fa-circle-notch spin"></i></div>`;
    try {
        const res  = await fetch(AMOV, { method:'POST', body:JSON.stringify({action:'sin_asiento', start:0, length:20}) });
        const json = await res.json();
        const rows = json.data || [];

        if (!rows.length) {
            document.getElementById('pendientes_wrap').innerHTML = `<div style="text-align:center;padding:1.5rem;color:var(--green);font-size:0.8rem;"><i class="fas fa-check-circle me-1"></i>Todo contabilizado</div>`;
            document.getElementById('pendientes_footer').style.display = 'none';
            return;
        }

        document.getElementById('pendientes_wrap').innerHTML = rows.slice(0,8).map(r => {
            const nom = r.tercero_nombre || '—';
            return `
                <div class="import-row">
                    <div class="ir-info">
                        <div class="ir-title">${r.tipo_nombre||'Movimiento'} #${r.id}</div>
                        <div class="ir-sub">${r.fecha_emision||'—'} · ${nom}</div>
                    </div>
                    <div class="ir-amt">${fmtNum(r.total_pagar||0)}</div>
                    <button class="ir-btn" onclick="importarUno(${r.id}, event)">
                        <i class="fas fa-file-import"></i> Importar
                    </button>
                </div>`;
        }).join('') + (rows.length > 8 ? `<div style="text-align:center;font-size:0.75rem;color:var(--ink2);padding:0.5rem 0;">... y ${rows.length-8} más</div>` : '');

        document.getElementById('pendientes_footer').style.display = 'block';

    } catch(e) {
        document.getElementById('pendientes_wrap').innerHTML = `<div style="color:var(--red);font-size:0.78rem;padding:0.75rem;">${e.message}</div>`;
    }
}

async function importarUno(movId, event) {
    const btn = event.target.closest('button');
    btn.disabled = true; btn.innerHTML = '<i class="fas fa-circle-notch spin"></i>';
    try {
        const res  = await fetch(API, { method:'POST', body:JSON.stringify({action:'importar_movimiento', movimiento_id: movId}) });
        const json = await res.json();
        if (!json.success) throw new Error(json.error);
        toast('Asiento generado');
        cargarPendientes(); recargarTabla();
    } catch(e) {
        Swal.fire('Error', e.message, 'error');
        btn.disabled = false; btn.innerHTML = '<i class="fas fa-file-import"></i> Importar';
    }
}

async function importarTodos() {
    const r = await Swal.fire({ title:'¿Importar todos los pendientes?', text:'Se generará un asiento contable por cada movimiento sin contabilizar.', icon:'question', showCancelButton:true, confirmButtonText:'Importar todos', confirmButtonColor:'var(--green)' });
    if (!r.isConfirmed) return;
    Swal.fire({ title:'Importando...', allowOutsideClick:false, didOpen:()=>Swal.showLoading() });
    try {
        const res  = await fetch(API, { method:'POST', body:JSON.stringify({action:'importar_todos'}) });
        const json = await res.json();
        Swal.fire({ icon:'success', title:`${json.importados||0} asientos generados`, timer:2000, showConfirmButton:false });
        cargarPendientes(); recargarTabla();
    } catch(e) { Swal.fire('Error', e.message, 'error'); }
}

// ─── IMPORTADOR MODAL ─────────────────────────────────────────────
async function abrirImportador() {
    modalImport.show();
    document.getElementById('importBody').innerHTML = `<div style="text-align:center;padding:2rem;color:var(--ink2);"><i class="fas fa-circle-notch spin"></i> Buscando...</div>`;
    try {
        const res  = await fetch(AMOV, { method:'POST', body:JSON.stringify({action:'sin_asiento', start:0, length:200}) });
        const json = await res.json();
        const rows = json.data || [];

        if (!rows.length) {
            document.getElementById('importBody').innerHTML = `<div style="text-align:center;padding:2rem;color:var(--green);"><i class="fas fa-check-circle fa-2x" style="opacity:0.5;display:block;margin-bottom:0.5rem;"></i>Todos los movimientos ya están contabilizados</div>`;
            document.getElementById('btnImportarSelec').disabled = true;
            return;
        }

        document.getElementById('importBody').innerHTML = `
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.75rem;">
                <span style="font-size:0.78rem;color:var(--ink2);">${rows.length} movimientos sin asiento contable</span>
                <label style="font-size:0.78rem;color:var(--ink2);cursor:pointer;display:flex;align-items:center;gap:5px;">
                    <input type="checkbox" id="chkAll" onchange="toggleAll(this.checked)" style="accent-color:var(--accent);"> Seleccionar todos
                </label>
            </div>
            <table style="width:100%;border-collapse:collapse;font-size:0.82rem;">
                <thead>
                    <tr>
                        <th style="padding:0.4rem 0.6rem;text-align:left;font-size:0.65rem;font-weight:800;text-transform:uppercase;color:var(--ink2);border-bottom:1px solid var(--border);"></th>
                        <th style="padding:0.4rem 0.6rem;text-align:left;font-size:0.65rem;font-weight:800;text-transform:uppercase;color:var(--ink2);border-bottom:1px solid var(--border);">ID</th>
                        <th style="padding:0.4rem 0.6rem;text-align:left;font-size:0.65rem;font-weight:800;text-transform:uppercase;color:var(--ink2);border-bottom:1px solid var(--border);">Tipo</th>
                        <th style="padding:0.4rem 0.6rem;text-align:left;font-size:0.65rem;font-weight:800;text-transform:uppercase;color:var(--ink2);border-bottom:1px solid var(--border);">Tercero</th>
                        <th style="padding:0.4rem 0.6rem;text-align:left;font-size:0.65rem;font-weight:800;text-transform:uppercase;color:var(--ink2);border-bottom:1px solid var(--border);">Fecha</th>
                        <th style="padding:0.4rem 0.6rem;text-align:right;font-size:0.65rem;font-weight:800;text-transform:uppercase;color:var(--ink2);border-bottom:1px solid var(--border);">Total</th>
                        <th style="padding:0.4rem 0.6rem;text-align:center;font-size:0.65rem;font-weight:800;text-transform:uppercase;color:var(--ink2);border-bottom:1px solid var(--border);">Nat.</th>
                    </tr>
                </thead>
                <tbody>
                    ${rows.map(r => `
                        <tr style="border-bottom:1px solid var(--border);">
                            <td style="padding:0.4rem 0.6rem;"><input type="checkbox" class="import-chk" value="${r.id}" style="accent-color:var(--accent);" onchange="checkImportBtn()"></td>
                            <td style="padding:0.4rem 0.6rem;"><span class="mono" style="color:var(--ink2);font-size:0.78rem;">#${r.id}</span></td>
                            <td style="padding:0.4rem 0.6rem;">${r.tipo_nombre||'—'}</td>
                            <td style="padding:0.4rem 0.6rem;max-width:150px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">${r.tercero_nombre||'—'}</td>
                            <td style="padding:0.4rem 0.6rem;" class="mono">${r.fecha_emision||'—'}</td>
                            <td style="padding:0.4rem 0.6rem;text-align:right;" class="mono">${fmtNum(r.total_pagar||0)}</td>
                            <td style="padding:0.4rem 0.6rem;text-align:center;"><span class="pill ${r.naturaleza_stock==='ENTRADA'?'p-green':r.naturaleza_stock==='SALIDA'?'p-red':'p-amber'}">${r.naturaleza_stock||'N'}</span></td>
                        </tr>`).join('')}
                </tbody>
            </table>`;
        document.getElementById('btnImportarSelec').disabled = false;
    } catch(e) {
        document.getElementById('importBody').innerHTML = `<div style="color:var(--red);padding:1rem;">Error: ${e.message}</div>`;
    }
}

function toggleAll(val) {
    document.querySelectorAll('.import-chk').forEach(c => c.checked = val);
    checkImportBtn();
}
function checkImportBtn() {
    const selec = document.querySelectorAll('.import-chk:checked').length;
    const btn = document.getElementById('btnImportarSelec');
    btn.disabled = selec === 0;
    btn.innerHTML = `<i class="fas fa-file-import"></i> Importar ${selec||''} seleccionados`;
}

async function importarSeleccionados() {
    const ids = [...document.querySelectorAll('.import-chk:checked')].map(c => c.value);
    if (!ids.length) return;
    Swal.fire({ title:`Importando ${ids.length} asientos...`, allowOutsideClick:false, didOpen:()=>Swal.showLoading() });
    try {
        const res  = await fetch(API, { method:'POST', body:JSON.stringify({action:'importar_movimientos', ids}) });
        const json = await res.json();
        if (!json.success) throw new Error(json.error);
        Swal.fire({ icon:'success', title:`${json.importados||ids.length} asientos generados`, timer:2000, showConfirmButton:false });
        modalImport.hide();
        recargarTabla(); cargarPendientes();
    } catch(e) { Swal.fire('Error', e.message, 'error'); }
}

// ─── CIERRE MENSUAL ───────────────────────────────────────────────
async function cargarCierres() {
    document.getElementById('cierres_wrap').innerHTML = `<div style="text-align:center;padding:1rem;color:var(--ink2);font-size:0.8rem;"><i class="fas fa-circle-notch spin"></i></div>`;
    try {
        const res  = await fetch(API, { method:'POST', body:JSON.stringify({action:'get_cierres'}) });
        const json = await res.json();
        const meses_data = json.data || [];

        if (!meses_data.length) {
            document.getElementById('cierres_wrap').innerHTML = `<div style="text-align:center;padding:1rem;color:var(--ink2);font-size:0.78rem;">Sin datos de cierres</div>`;
            return;
        }

        document.getElementById('cierres_wrap').innerHTML = `<div style="display:flex;flex-direction:column;gap:0;">` +
            meses_data.map(m => `
                <div class="cierre-month">
                    <div class="cm-period">
                        <div class="cm-name">${m.periodo}</div>
                        <div class="cm-count">${m.total_asientos} asientos</div>
                    </div>
                    <div class="cm-actions">
                        <span class="cm-total">${fmtNum(m.total_debito||0)}</span>
                        <span class="pill ${m.cerrado?'p-purple':'p-slate'}">${m.cerrado?'Cerrado':'Abierto'}</span>
                        ${!m.cerrado ? `<button onclick="cerrarMes('${m.anio}','${m.mes}')" style="width:24px;height:24px;border-radius:4px;border:1px solid rgba(167,139,250,0.3);background:rgba(167,139,250,0.1);color:#a78bfa;cursor:pointer;font-size:0.68rem;transition:0.15s;" title="Cerrar período"><i class="fas fa-lock"></i></button>` : ''}
                    </div>
                </div>`).join('') + `</div>`;

    } catch(e) {
        document.getElementById('cierres_wrap').innerHTML = `<div style="color:var(--ink2);font-size:0.78rem;padding:0.75rem;">Sin datos</div>`;
    }
}

function abrirCierre() { modalCierre.show(); }

async function cerrarMes(anio, mes) {
    const r = await Swal.fire({
        title: `¿Cerrar ${mes}/${anio}?`,
        text: 'Los asientos de este período quedarán como CERRADO y no podrán modificarse.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-lock"></i> Ejecutar Cierre',
        confirmButtonColor: '#7c3aed',
        cancelButtonText: 'Cancelar',
    });
    if (!r.isConfirmed) return;
    await ejecutarCierreMes(anio, mes);
}

async function ejecutarCierre() {
    const anio = document.getElementById('c_anio').value;
    const mes  = document.getElementById('c_mes').value;
    await ejecutarCierreMes(anio, mes);
    modalCierre.hide();
}

async function ejecutarCierreMes(anio, mes) {
    Swal.fire({ title:'Ejecutando cierre...', allowOutsideClick:false, didOpen:()=>Swal.showLoading() });
    try {
        const res  = await fetch(API, { method:'POST', body:JSON.stringify({action:'cierre_mensual', anio, mes}) });
        const json = await res.json();
        if (!json.success) throw new Error(json.error);
        Swal.fire({ icon:'success', title:`Cierre ejecutado`, html:`${json.cerrados||0} asientos cerrados en ${mes}/${anio}`, timer:2500, showConfirmButton:false });
        recargarTabla(); cargarCierres();
    } catch(e) { Swal.fire('Error', e.message, 'error'); }
}

// ─── EXPORT ───────────────────────────────────────────────────────
async function exportarExcel() {
    const payload = {
        action: 'export_excel',
        desde: document.getElementById('fDesde').value,
        hasta: document.getElementById('fHasta').value,
        estado: document.getElementById('fEstado').value,
    };
    try {
        const res = await fetch(API, { method:'POST', body:JSON.stringify(payload) });
        if (res.headers.get('content-type')?.includes('json')) {
            const json = await res.json(); throw new Error(json.error||'Error');
        }
        const blob = await res.blob();
        const url  = URL.createObjectURL(blob);
        const a    = document.createElement('a');
        a.href = url; a.download = `asientos_${Date.now()}.xlsx`; a.click();
        URL.revokeObjectURL(url);
    } catch(e) { toast('Exportación no disponible en este servidor', 'info'); }
}

// ─── UTILS ────────────────────────────────────────────────────────
function fmtNum(n) { return '$'+(parseFloat(n)||0).toLocaleString('es-CO',{minimumFractionDigits:0,maximumFractionDigits:0}); }
function fmtInt(n) { return (parseInt(n)||0).toLocaleString('es-CO'); }
function toast(title, icon='success') {
    Swal.fire({ toast:true, position:'top-end', icon, title, showConfirmButton:false, timer:2000 });
}
</script>
</body>
</html>