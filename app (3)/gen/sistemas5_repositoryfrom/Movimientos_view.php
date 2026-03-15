<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movimientos — Gestión</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    
    <style>
        :root {
            --ink: #0f172a; --ink-2: #334155; --ink-3: #64748b; --ink-4: #94a3b8;
            --surface: #fff; --surface-2: #f8fafc; --surface-3: #f1f5f9;
            --border: #e2e8f0; --border-2: #cbd5e1;
            --accent: #4f46e5; --accent-dark: #3730a3; --accent-light: #eef2ff;
            --green: #059669; --green-light: #d1fae5;
            --red: #dc2626; --red-light: #fee2e2;
            --amber: #d97706; --amber-light: #fef3c7;
            --blue: #0284c7; --blue-light: #e0f2fe;
            --orange: #ea580c; --orange-light: #ffedd5;
            --radius: 10px; --radius-lg: 16px;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { background: var(--surface-2); font-family: 'DM Sans', sans-serif; color: var(--ink); font-size: 14px; }

        /* ── TOPBAR ── */
        .topbar { background: var(--ink); padding: 0 1.5rem; display: flex; align-items: center; height: 56px; gap: 1rem; border-bottom: 1px solid rgba(255,255,255,0.08); }
        .topbar-brand { display: flex; align-items: center; gap: 10px; color: white; font-weight: 800; font-size: 1rem; text-decoration: none; }
        .brand-icon { width: 32px; height: 32px; background: var(--accent); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 0.82rem; }
        .topbar-sep { width: 1px; height: 28px; background: rgba(255,255,255,0.12); }
        .topbar-title { color: rgba(255,255,255,0.6); font-size: 0.85rem; }
        .topbar-right { margin-left: auto; display: flex; gap: 0.5rem; align-items: center; }
        .btn-tbar { height: 34px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.15); background: rgba(255,255,255,0.07); color: rgba(255,255,255,0.8); font-size: 0.82rem; font-weight: 500; cursor: pointer; padding: 0 0.9rem; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s; font-family: 'DM Sans', sans-serif; text-decoration: none; }
        .btn-tbar:hover { background: rgba(255,255,255,0.14); color: white; }
        .btn-tbar-primary { background: var(--accent); border-color: var(--accent-dark); color: white; font-weight: 700; }
        .btn-tbar-primary:hover { background: var(--accent-dark); color: white; }

        /* ── LAYOUT ── */
        .page-wrap { padding: 1.25rem 1.5rem; display: flex; flex-direction: column; gap: 1rem; }

        /* ── STATS ROW ── */
        .stats-row { display: grid; grid-template-columns: repeat(5, 1fr); gap: 0.75rem; }
        @media (max-width: 1000px) { .stats-row { grid-template-columns: repeat(3, 1fr); } }
        @media (max-width: 600px) { .stats-row { grid-template-columns: 1fr 1fr; } }
        .stat-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 1rem 1.25rem; display: flex; align-items: center; gap: 0.9rem; cursor: pointer; transition: all 0.15s; }
        .stat-card:hover { border-color: var(--accent); box-shadow: 0 4px 16px rgba(79,70,229,0.1); transform: translateY(-1px); }
        .stat-card.active { border-color: var(--accent); background: var(--accent-light); }
        .stat-icon { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1rem; flex-shrink: 0; }
        .stat-info { flex: 1; min-width: 0; }
        .stat-val { font-size: 1.4rem; font-weight: 800; font-family: 'DM Mono', monospace; line-height: 1; }
        .stat-lbl { font-size: 0.75rem; color: var(--ink-3); font-weight: 500; margin-top: 2px; }
        .s-all      { background: var(--surface-3); color: var(--ink-3); }
        .s-comp     { background: var(--green-light); color: var(--green); }
        .s-borra    { background: var(--amber-light); color: var(--amber); }
        .s-anula    { background: var(--red-light);   color: var(--red); }
        .s-hoy      { background: var(--blue-light);  color: var(--blue); }

        /* ── FILTROS ── */
        .filters-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 1rem 1.25rem; }
        .filters-head { display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 0.75rem; }
        .filters-head h6 { font-size: 0.85rem; font-weight: 700; color: var(--ink); display: flex; align-items: center; gap: 6px; margin: 0; }
        .filters-grid { display: grid; grid-template-columns: 1.5fr 1fr 1.5fr 1fr 1fr 1fr auto; gap: 0.6rem; align-items: end; }
        @media (max-width: 1200px) { .filters-grid { grid-template-columns: 1fr 1fr 1fr 1fr; } }
        @media (max-width: 700px)  { .filters-grid { grid-template-columns: 1fr 1fr; } }
        .fld { display: flex; flex-direction: column; gap: 3px; }
        .fld label { font-size: 0.72rem; font-weight: 600; color: var(--ink-3); text-transform: uppercase; letter-spacing: 0.04em; }
        .fld input, .fld select { border: 1px solid var(--border); border-radius: 8px; padding: 7px 10px; font-size: 0.85rem; font-family: 'DM Sans', sans-serif; color: var(--ink); background: var(--surface); transition: all 0.15s; height: 35px; }
        .fld input:focus, .fld select:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px rgba(79,70,229,0.1); }
        .btn-filter { height: 35px; border-radius: 8px; border: none; background: var(--accent); color: white; font-family: 'DM Sans', sans-serif; font-size: 0.85rem; font-weight: 700; cursor: pointer; padding: 0 1rem; display: flex; align-items: center; gap: 6px; transition: all 0.15s; white-space: nowrap; }
        .btn-filter:hover { background: var(--accent-dark); }
        .btn-filter-clear { background: var(--surface-3); color: var(--ink-3); border: 1px solid var(--border); }
        .btn-filter-clear:hover { background: var(--border); color: var(--ink); }

        /* ── SELECT2 OVERRIDES ── */
        .select2-container .select2-selection--single {
            height: 35px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 0.85rem;
            font-family: 'DM Sans', sans-serif;
            display: flex;
            align-items: center;
            background-color: var(--surface);
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: var(--ink);
            line-height: normal;
            padding-left: 10px;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow { height: 33px; }
        .select2-dropdown {
            border: 1px solid var(--accent);
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            font-size: 0.85rem;
            font-family: 'DM Sans', sans-serif;
        }
        .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
            background-color: var(--accent);
        }

        /* ── FILTRO ACTIVO BADGE ── */
        .active-filters { display: flex; flex-wrap: wrap; gap: 0.4rem; margin-top: 0.6rem; }
        .af-badge { display: inline-flex; align-items: center; gap: 6px; background: var(--accent-light); color: var(--accent); border: 1px solid rgba(79,70,229,0.2); border-radius: 20px; padding: 3px 10px; font-size: 0.75rem; font-weight: 600; }
        .af-badge button { background: none; border: none; cursor: pointer; color: inherit; padding: 0; font-size: 0.7rem; display: flex; align-items: center; }

        /* ── MAIN CARD ── */
        .main-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; }
        .main-card-head { padding: 1rem 1.25rem; border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: 1rem; flex-wrap: wrap; }
        .main-card-head-left { display: flex; align-items: center; gap: 0.7rem; flex: 1; }
        .card-icon { width: 34px; height: 34px; border-radius: 9px; display: flex; align-items: center; justify-content: center; font-size: 0.85rem; }
        .ci-accent { background: var(--accent-light); color: var(--accent); }
        .main-card-head h5 { font-size: 0.95rem; font-weight: 800; margin: 0; }
        .result-count { font-size: 0.78rem; color: var(--ink-3); background: var(--surface-3); border-radius: 20px; padding: 2px 10px; }
        .main-card-head-right { display: flex; align-items: center; gap: 0.5rem; }

        /* ── DATATABLE OVERRIDE ── */
        #table_wrapper .dataTables_filter { display: none; }
        #table_wrapper .dataTables_length label { font-size: 0.82rem; color: var(--ink-3); }
        #table_wrapper .dataTables_length select { border: 1px solid var(--border); border-radius: 6px; padding: 2px 6px; font-size: 0.82rem; }
        #table_wrapper .dataTables_info { font-size: 0.8rem; color: var(--ink-3); }
        #table_wrapper .paginate_button { border-radius: 6px !important; font-size: 0.82rem !important; }
        #table_wrapper .paginate_button.current { background: var(--accent) !important; border-color: var(--accent) !important; color: white !important; }
        #table_wrapper .paginate_button:hover:not(.current) { background: var(--surface-3) !important; border-color: var(--border) !important; color: var(--ink) !important; }
        #table thead th { font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--ink-3); background: var(--surface-3); border-bottom: 1px solid var(--border); white-space: nowrap; padding: 0.65rem 1rem; }
        #table tbody td { padding: 0.7rem 1rem; border-bottom: 1px solid var(--border); vertical-align: middle; font-size: 0.85rem; }
        #table tbody tr:hover td { background: var(--surface-2); }
        #table tbody tr:last-child td { border-bottom: none; }
        .dt-buttons { display: flex; gap: 0.4rem; }
        .dt-buttons .btn { font-size: 0.78rem; padding: 5px 12px; border-radius: 7px; }
        #table_wrapper { padding: 1rem 1.25rem; }
        #table_wrapper .d-flex { align-items: center; }

        /* ── PILLS / BADGES ── */
        .pill { display: inline-block; padding: 2px 10px; border-radius: 20px; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; white-space: nowrap; }
        .pill-green  { background: var(--green-light);  color: var(--green); }
        .pill-red    { background: var(--red-light);    color: var(--red); }
        .pill-amber  { background: var(--amber-light);  color: var(--amber); }
        .pill-accent { background: var(--accent-light); color: var(--accent); }
        .pill-blue   { background: var(--blue-light);   color: var(--blue); }
        .pill-slate  { background: var(--surface-3);    color: var(--ink-3); }
        .pill-orange { background: var(--orange-light); color: var(--orange); }

        /* ── ACTION BUTTONS ── */
        .act-btn { width: 30px; height: 30px; border-radius: 7px; border: 1px solid var(--border); background: transparent; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; font-size: 0.78rem; color: var(--ink-3); transition: all 0.15s; text-decoration: none; }
        .act-btn:hover { border-color: var(--accent); color: var(--accent); background: var(--accent-light); }
        .act-btn.danger:hover { border-color: var(--red); color: var(--red); background: var(--red-light); }
        .act-btn.success:hover { border-color: var(--green); color: var(--green); background: var(--green-light); }
        .act-btn.warn:hover { border-color: var(--amber); color: var(--amber); background: var(--amber-light); }
        .act-group { display: flex; gap: 4px; justify-content: flex-end; }

        /* ── MONO ── */
        .mono { font-family: 'DM Mono', monospace; font-size: 0.83rem; }

        /* ── ALERTA BORRADORES ── */
        .draft-alert { background: linear-gradient(135deg, #fef3c7, #fde68a); border: 1px solid #fcd34d; border-radius: var(--radius-lg); padding: 0.9rem 1.25rem; display: flex; align-items: center; gap: 0.9rem; }
        .draft-alert.hidden { display: none; }
        .draft-icon { width: 36px; height: 36px; background: var(--amber); border-radius: 9px; display: flex; align-items: center; justify-content: center; color: white; font-size: 0.9rem; flex-shrink: 0; }
        .draft-text strong { font-weight: 700; color: #92400e; display: block; font-size: 0.88rem; }
        .draft-text span { font-size: 0.8rem; color: #a16207; }
        .draft-btn { margin-left: auto; background: var(--amber); border: none; color: white; border-radius: 8px; padding: 6px 14px; font-size: 0.82rem; font-weight: 700; cursor: pointer; font-family: 'DM Sans', sans-serif; transition: background 0.15s; white-space: nowrap; }
        .draft-btn:hover { background: #b45309; }

        /* ── MODAL ── */
        .modal-content { border-radius: var(--radius-lg); border: none; box-shadow: 0 25px 60px rgba(0,0,0,0.2); }
        .modal-header { background: var(--ink); color: white; border-radius: var(--radius-lg) var(--radius-lg) 0 0; padding: 1rem 1.25rem; border: none; }
        .modal-header .btn-close { filter: invert(1); }

        /* ── DETAIL MODAL ── */
        .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0; border: 1px solid var(--border); border-radius: var(--radius); overflow: hidden; }
        .detail-cell { padding: 0.6rem 0.9rem; border-bottom: 1px solid var(--border); font-size: 0.84rem; }
        .detail-cell:nth-child(odd) { background: var(--surface-3); color: var(--ink-3); font-weight: 600; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.04em; }
        .detail-cell:last-child, .detail-cell:nth-last-child(2) { border-bottom: none; }
        .det-table { width: 100%; border-collapse: collapse; font-size: 0.83rem; }
        .det-table th { background: var(--surface-3); padding: 0.5rem 0.75rem; font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--ink-3); border-bottom: 1px solid var(--border); text-align: left; }
        .det-table td { padding: 0.55rem 0.75rem; border-bottom: 1px solid var(--border); }
        .det-table tr:last-child td { border-bottom: none; }
        .det-total { display: flex; justify-content: space-between; padding: 0.6rem 0.75rem; border-top: 2px solid var(--ink); margin-top: 0.5rem; font-weight: 800; font-family: 'DM Mono', monospace; }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-thumb { background: var(--border-2); border-radius: 3px; }

        /* ── SPIN ── */
        .spin { animation: spin 1s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* ── EMPTY ── */
        .empty-dt { padding: 3rem 1rem; text-align: center; color: var(--ink-4); }
        .empty-dt i { font-size: 2.5rem; margin-bottom: 0.75rem; display: block; opacity: 0.25; }
    </style>
</head>
<body>

<div class="topbar">
    <a href="Tipos_movimiento_view.php" class="topbar-brand">
        <div class="brand-icon"><i class="fas fa-layer-group"></i></div>
        Inventario POS
    </a>
    <div class="topbar-sep"></div>
    <span class="topbar-title">Movimientos</span>
    <div class="topbar-right">
        <a href="Tipos_movimiento_view.php" class="btn-tbar"><i class="fas fa-arrow-left"></i> Tipos</a>
        <button class="btn-tbar btn-tbar-primary" onclick="nuevoMovimiento()">
            <i class="fas fa-plus"></i> Nuevo movimiento
        </button>
    </div>
</div>

<div class="page-wrap">

    <div class="draft-alert hidden" id="draft_alert">
        <div class="draft-icon"><i class="fas fa-clock"></i></div>
        <div class="draft-text">
            <strong id="draft_count_txt">Tienes borradores pendientes</strong>
            <span>Documentos guardados como incompletos que requieren finalización</span>
        </div>
        <button class="draft-btn" onclick="filtrarPorEstado('BORRADOR')">
            <i class="fas fa-search me-1"></i> Ver borradores
        </button>
    </div>

    <div class="stats-row">
        <div class="stat-card" id="stat_all" onclick="filtrarPorEstado('')">
            <div class="stat-icon s-all"><i class="fas fa-layer-group"></i></div>
            <div class="stat-info">
                <div class="stat-val" id="cnt_all">—</div>
                <div class="stat-lbl">Total</div>
            </div>
        </div>
        <div class="stat-card" id="stat_comp" onclick="filtrarPorEstado('COMPLETADO')">
            <div class="stat-icon s-comp"><i class="fas fa-check-circle"></i></div>
            <div class="stat-info">
                <div class="stat-val" id="cnt_comp">—</div>
                <div class="stat-lbl">Completados</div>
            </div>
        </div>
        <div class="stat-card" id="stat_borra" onclick="filtrarPorEstado('BORRADOR')">
            <div class="stat-icon s-borra"><i class="fas fa-clock"></i></div>
            <div class="stat-info">
                <div class="stat-val" id="cnt_borra">—</div>
                <div class="stat-lbl">Borradores</div>
            </div>
        </div>
        <div class="stat-card" id="stat_anula" onclick="filtrarPorEstado('ANULADO')">
            <div class="stat-icon s-anula"><i class="fas fa-ban"></i></div>
            <div class="stat-info">
                <div class="stat-val" id="cnt_anula">—</div>
                <div class="stat-lbl">Anulados</div>
            </div>
        </div>
        <div class="stat-card" id="stat_hoy" onclick="filtrarHoy()">
            <div class="stat-icon s-hoy"><i class="fas fa-calendar-day"></i></div>
            <div class="stat-info">
                <div class="stat-val" id="cnt_hoy">—</div>
                <div class="stat-lbl">Hoy</div>
            </div>
        </div>
    </div>

    <div class="filters-card">
        <div class="filters-head">
            <h6><i class="fas fa-sliders-h"></i> Filtros avanzados</h6>
            <button onclick="limpiarFiltros()" class="btn-filter btn-filter-clear" style="height:30px;font-size:0.78rem;padding:0 0.75rem;">
                <i class="fas fa-times"></i> Limpiar
            </button>
        </div>
        <div class="filters-grid">
            <div class="fld">
                <label>Buscar (prefijo, obs...)</label>
                <input type="text" id="f_buscar" placeholder="Escribe para buscar..." oninput="debounceFilter()">
            </div>
            <div class="fld">
                <label>Tipo de movimiento</label>
                <select id="f_tipo" onchange="aplicarFiltros()">
                    <option value="">Todos los tipos</option>
                </select>
            </div>
            <div class="fld">
                <label>Tercero</label>
                <select id="f_tercero" style="width: 100%;">
                    <option value="">Todos los terceros</option>
                </select>
            </div>
            <div class="fld">
                <label>Estado</label>
                <select id="f_estado" onchange="aplicarFiltros()">
                    <option value="">Todos</option>
                    <option value="COMPLETADO">Completado</option>
                    <option value="BORRADOR">Borrador</option>
                    <option value="ANULADO">Anulado</option>
                </select>
            </div>
            <div class="fld">
                <label>Desde</label>
                <input type="date" id="f_desde" onchange="aplicarFiltros()">
            </div>
            <div class="fld">
                <label>Hasta</label>
                <input type="date" id="f_hasta" onchange="aplicarFiltros()">
            </div>
            <div class="fld">
                <label>Naturaleza</label>
                <select id="f_naturaleza" onchange="aplicarFiltros()">
                    <option value="">Todas</option>
                    <option value="ENTRADA">Entrada</option>
                    <option value="SALIDA">Salida</option>
                </select>
            </div>
            <div>
                <button class="btn-filter" onclick="aplicarFiltros()" style="margin-top:1px;">
                    <i class="fas fa-search"></i> Buscar
                </button>
            </div>
        </div>
        <div class="active-filters" id="active_filters"></div>
    </div>

    <div class="main-card">
        <div class="main-card-head">
            <div class="main-card-head-left">
                <div class="card-icon ci-accent"><i class="fas fa-file-invoice"></i></div>
                <div>
                    <h5>Movimientos de Inventario</h5>
                </div>
                <span class="result-count" id="result_count">Cargando...</span>
            </div>
            <div class="main-card-head-right">
                <button onclick="exportarExcel()" class="btn-tbar" style="color:var(--ink-3);border-color:var(--border);" title="Exportar Excel">
                    <i class="fas fa-file-excel" style="color:var(--green);"></i> Excel
                </button>
                <button onclick="recargarTabla()" class="btn-tbar" style="color:var(--ink-3);border-color:var(--border);" title="Recargar">
                    <i class="fas fa-sync-alt" id="reload_icon"></i>
                </button>
            </div>
        </div>
        <div id="table_wrap" style="overflow-x:auto;">
            <table id="table" class="table w-100" style="min-width:900px;"></table>
        </div>
        <div style="padding:0.75rem 1.25rem;border-top:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.5rem;" id="paginacion_wrap">
            <div style="font-size:0.8rem;color:var(--ink-3);" id="pag_info"></div>
            <div style="display:flex;gap:4px;" id="pag_btns"></div>
        </div>
    </div>

</div><div class="modal fade" id="modalDetalle" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h6 class="mb-0 fw-bold" id="det_titulo">Detalle del Movimiento</h6>
                    <small style="color:rgba(255,255,255,0.5);" id="det_subtitulo"></small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="det_content">
                    <div class="text-center py-4"><i class="fas fa-spinner spin fa-2x text-muted"></i></div>
                </div>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--border);gap:0.5rem;">
                <button class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button class="btn btn-sm btn-warning" id="det_btn_editar" onclick="">
                    <i class="fas fa-pencil-alt me-1"></i> Editar
                </button>
                <button class="btn btn-sm btn-success" id="det_btn_completar" style="display:none;" onclick="">
                    <i class="fas fa-check me-1"></i> Completar
                </button>
                <button class="btn btn-sm btn-danger" id="det_btn_anular" onclick="">
                    <i class="fas fa-ban me-1"></i> Anular
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
const API   = 'MovimientosController.php';
const API_T = 'Tipos_movimientoController.php';
const API_D = 'Movimientos_detallesController.php';
const API_TERCEROS = 'TercerosController.php'; // Controlador de terceros

let dtTable      = null;
let modalDetalle = null;
let allStats     = { total:0, completado:0, borrador:0, anulado:0, hoy:0 };
let filtrosActivos = {};
let debounceTimer  = null;
let paginaActual   = 1;
let totalPaginas   = 1;
const POR_PAGINA   = 15;

// ════════════════════════════════════════
// INIT
// ════════════════════════════════════════
$(document).ready(async () => {
    modalDetalle = new bootstrap.Modal('#modalDetalle');

    // Inicializar Select2 en el filtro de tercero
    $('#f_tercero').select2({
        placeholder: "Todos los terceros",
        allowClear: true
    }).on('change', aplicarFiltros); // Escuchar cambios para filtrar automáticamente

    await cargarTiposFiltro();
    await cargarTercerosFiltro(); // Cargar data en el Select2
    await cargarStats();
    cargarTabla();
});

// ════════════════════════════════════════
// CARGAR TIPOS Y TERCEROS
// ════════════════════════════════════════
async function cargarTiposFiltro() {
    try {
        const res  = await fetch(API_T, { method:'POST', body: JSON.stringify({ action:'options' }) });
        const json = await res.json();
        const sel  = document.getElementById('f_tipo');
        (json.data || []).forEach(t => {
            sel.innerHTML += `<option value="${t.id}">${t.text}</option>`;
        });
    } catch(e) { console.warn('No se cargaron tipos', e); }
}

async function cargarTercerosFiltro() {
    try {
        const res  = await fetch(API_TERCEROS, { method:'POST', body: JSON.stringify({ action:'options' }) });
        const json = await res.json();
        const sel  = $('#f_tercero');
        (json.data || []).forEach(t => {
            // Añadir option a select2
            sel.append(new Option(t.text, t.id, false, false));
        });
        sel.trigger('change.select2'); 
    } catch(e) { console.warn('No se cargaron terceros', e); }
}

// ════════════════════════════════════════
// STATS
// ════════════════════════════════════════
async function cargarStats() {
    try {
        const res  = await fetch(API, { method:'POST', body: JSON.stringify({ action:'stats' }) });
        const json = await res.json();
        if (!json.success) return;
        const s = json.data;
        allStats = s;

        document.getElementById('cnt_all').textContent   = s.total     || 0;
        document.getElementById('cnt_comp').textContent  = s.completado || 0;
        document.getElementById('cnt_borra').textContent = s.borrador   || 0;
        document.getElementById('cnt_anula').textContent = s.anulado    || 0;
        document.getElementById('cnt_hoy').textContent   = s.hoy        || 0;

        // Mostrar alerta borradores
        if ((s.borrador || 0) > 0) {
            document.getElementById('draft_alert').classList.remove('hidden');
            document.getElementById('draft_count_txt').textContent =
                `Tienes ${s.borrador} borrador${s.borrador > 1 ? 'es' : ''} pendiente${s.borrador > 1 ? 's' : ''}`;
        }
    } catch(e) { console.warn('Stats error', e); }
}

// ════════════════════════════════════════
// CARGAR TABLA
// ════════════════════════════════════════
async function cargarTabla(pagina = 1) {
    paginaActual = pagina;
    const tbody  = document.getElementById('table').querySelector('tbody') || document.createElement('tbody');

    // Mostrar loading
    const tbl = document.getElementById('table');
    tbl.innerHTML = `<thead>
        <tr>
            <th>ID</th><th>Tipo</th><th>Tercero</th><th>Fecha</th>
            <th>Estado</th><th>Total</th><th>Observaciones</th><th class="text-end">Acciones</th>
        </tr>
    </thead>
    <tbody><tr><td colspan="8"><div class="empty-dt"><i class="fas fa-spinner spin"></i><p>Cargando...</p></div></td></tr></tbody>`;

    const payload = {
        action: 'list_filtrado',
        start:  (pagina - 1) * POR_PAGINA,
        length: POR_PAGINA,
        buscar:      filtrosActivos.buscar      || '',
        tipo_id:     filtrosActivos.tipo_id     || '',
        tercero_id:  filtrosActivos.tercero_id  || '', // Filtro nuevo hacia el backend
        estado:      filtrosActivos.estado      || '',
        fecha_desde: filtrosActivos.fecha_desde || '',
        fecha_hasta: filtrosActivos.fecha_hasta || '',
        naturaleza:  filtrosActivos.naturaleza  || '',
    };

    try {
        const res  = await fetch(API, { method:'POST', body: JSON.stringify(payload) });
        const json = await res.json();

        if (!json.success) throw new Error(json.error || 'Error al cargar');

        const rows = json.data || [];
        const total = json.total || rows.length;
        totalPaginas = Math.ceil(total / POR_PAGINA);

        document.getElementById('result_count').textContent = `${total} resultado${total !== 1 ? 's' : ''}`;

        let html = '';
        if (!rows.length) {
            html = `<tr><td colspan="8"><div class="empty-dt">
                <i class="fas fa-search"></i>
                <p>No se encontraron movimientos con los filtros seleccionados.</p>
            </div></td></tr>`;
        } else {
            rows.forEach(row => {
                const estadoPill = estadoBadge(row.estado);
                const natural    = row.naturaleza_stock || '';
                const natBadge   = natural === 'ENTRADA' ? '<span class="pill pill-green">↓ ENT</span>' :
                                   natural === 'SALIDA'  ? '<span class="pill pill-red">↑ SAL</span>' :
                                   '<span class="pill pill-slate">—</span>';
                const total_fmt  = fmtNum(row.total_pagar || 0);
                const esBorrador = row.estado === 'BORRADOR';

                html += `<tr style="${esBorrador ? 'background:rgba(251,191,36,0.05);' : ''}">
                    <td><span class="mono" style="color:var(--ink-3);">#${row.id}</span></td>
                    <td>
                        <div style="font-weight:600;font-size:0.84rem;">${row.tipo_nombre || row.tipo_movimiento_id || '—'}</div>
                        <div>${natBadge}</div>
                    </td>
                    <td style="max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="${row.tercero_nombre || ''}">
                        ${row.tercero_nombre || '<span style="color:var(--ink-4);">Sin tercero</span>'}
                    </td>
                    <td>
                        <div style="font-size:0.83rem;">${fmtFecha(row.fecha_emision)}</div>
                        ${row.prefijo ? `<div style="font-size:0.75rem;color:var(--ink-4);">${row.prefijo}${row.consecutivo ? '-'+row.consecutivo : ''}</div>` : ''}
                    </td>
                    <td>${estadoPill}</td>
                    <td><span class="mono" style="font-weight:700;">${total_fmt}</span></td>
                    <td style="max-width:140px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:0.8rem;color:var(--ink-3);" title="${row.observaciones || ''}">
                        ${row.observaciones || '—'}
                    </td>
                    <td>
                        <div class="act-group">
                            ${esBorrador ? `<button class="act-btn warn" onclick="editarMovimiento(${row.id})" title="Continuar borrador"><i class="fas fa-pencil-alt"></i></button>` : ''}
                            <button class="act-btn" onclick="verDetalle(${row.id})" title="Ver detalle"><i class="fas fa-eye"></i></button>
                            <button class="act-btn" onclick="editarMovimiento(${row.id})" title="Editar"><i class="fas fa-edit"></i></button>
                            <button class="act-btn" onclick="duplicar(${row.id})" title="Duplicar"><i class="fas fa-copy"></i></button>
                            <button class="act-btn danger" onclick="eliminar(${row.id})" title="Eliminar"><i class="fas fa-trash"></i></button>
                        </div>
                    </td>
                </tr>`;
            });
        }

        document.getElementById('table').querySelector('tbody').innerHTML = html;
        renderPaginacion(total, pagina);

    } catch(e) {
        document.getElementById('table').querySelector('tbody').innerHTML =
            `<tr><td colspan="8"><div class="empty-dt"><i class="fas fa-exclamation-circle"></i><p>Error: ${e.message}</p></div></td></tr>`;
    }
}

// ════════════════════════════════════════
// PAGINACIÓN
// ════════════════════════════════════════
function renderPaginacion(total, pagActual) {
    const totalPags = Math.ceil(total / POR_PAGINA);
    const ini = (pagActual - 1) * POR_PAGINA + 1;
    const fin = Math.min(pagActual * POR_PAGINA, total);

    document.getElementById('pag_info').textContent =
        total > 0 ? `Mostrando ${ini}–${fin} de ${total} registros` : 'Sin resultados';

    const wrap = document.getElementById('pag_btns');
    wrap.innerHTML = '';
    if (totalPags <= 1) return;

    const makeBtn = (lbl, pag, disabled, active) => {
        const b = document.createElement('button');
        b.innerHTML = lbl;
        b.disabled  = disabled;
        b.className = `act-btn${active ? ' btn-tbar-primary' : ''}`;
        b.style.cssText = active
            ? 'background:var(--accent);border-color:var(--accent);color:white;width:auto;padding:0 8px;'
            : 'width:auto;padding:0 8px;';
        if (!disabled) b.onclick = () => cargarTabla(pag);
        wrap.appendChild(b);
    };

    makeBtn('<i class="fas fa-chevron-left"></i>', pagActual - 1, pagActual === 1, false);

    const range = [];
    for (let p = Math.max(1, pagActual - 2); p <= Math.min(totalPags, pagActual + 2); p++) range.push(p);
    if (range[0] > 1) { makeBtn('1', 1, false, false); if (range[0] > 2) wrap.insertAdjacentHTML('beforeend', '<span style="padding:0 4px;color:var(--ink-4);">…</span>'); }
    range.forEach(p => makeBtn(p, p, false, p === pagActual));
    if (range[range.length-1] < totalPags) { wrap.insertAdjacentHTML('beforeend', '<span style="padding:0 4px;color:var(--ink-4);">…</span>'); makeBtn(totalPags, totalPags, false, false); }

    makeBtn('<i class="fas fa-chevron-right"></i>', pagActual + 1, pagActual === totalPags, false);
}

// ════════════════════════════════════════
// FILTROS
// ════════════════════════════════════════
function debounceFilter() {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(aplicarFiltros, 400);
}

function aplicarFiltros() {
    filtrosActivos = {
        buscar:      document.getElementById('f_buscar').value.trim(),
        tipo_id:     document.getElementById('f_tipo').value,
        tercero_id:  document.getElementById('f_tercero').value,
        tercero_txt: $('#f_tercero option:selected').text(), // Guardamos el texto para el badge
        estado:      document.getElementById('f_estado').value,
        fecha_desde: document.getElementById('f_desde').value,
        fecha_hasta: document.getElementById('f_hasta').value,
        naturaleza:  document.getElementById('f_naturaleza').value,
    };
    renderBadgesFiltros();
    cargarTabla(1);
    actualizarStatCards();
}

function renderBadgesFiltros() {
    const wrap = document.getElementById('active_filters');
    wrap.innerHTML = '';
    const labels = {
        buscar: '🔍', tipo_id: 'Tipo', estado: 'Estado', tercero_id: 'Tercero',
        fecha_desde: 'Desde', fecha_hasta: 'Hasta', naturaleza: 'Naturaleza'
    };
    
    Object.entries(filtrosActivos).forEach(([k, v]) => {
        if (!v || k === 'tercero_txt') return; // Ignoramos la key del texto
        const badge = document.createElement('span');
        badge.className = 'af-badge';
        
        // Si el filtro es Tercero, mostramos el texto en lugar del ID
        let valorA_Mostrar = (k === 'tercero_id') ? filtrosActivos.tercero_txt : v;
        
        badge.innerHTML = `${labels[k]}: <b>${valorA_Mostrar}</b> <button onclick="quitarFiltro('${k}')"><i class="fas fa-times"></i></button>`;
        wrap.appendChild(badge);
    });
}

function quitarFiltro(key) {
    const map = { buscar:'f_buscar', tipo_id:'f_tipo', estado:'f_estado', fecha_desde:'f_desde', fecha_hasta:'f_hasta', naturaleza:'f_naturaleza' };
    
    if (key === 'tercero_id') {
        $('#f_tercero').val(null).trigger('change'); // Limpiar Select2 
    } else {
        document.getElementById(map[key]).value = '';
        aplicarFiltros();
    }
}

function limpiarFiltros() {
    ['f_buscar','f_tipo','f_estado','f_desde','f_hasta','f_naturaleza'].forEach(id => document.getElementById(id).value = '');
    $('#f_tercero').val(null).trigger('change.select2'); // Limpiar Select2 silenciosamente
    filtrosActivos = {};
    document.getElementById('active_filters').innerHTML = '';
    ['stat_all','stat_comp','stat_borra','stat_anula','stat_hoy'].forEach(id => document.getElementById(id).classList.remove('active'));
    cargarTabla(1);
}

function filtrarPorEstado(estado) {
    document.getElementById('f_estado').value = estado;
    aplicarFiltros();
    // Highlight stat card
    ['stat_all','stat_comp','stat_borra','stat_anula','stat_hoy'].forEach(id => document.getElementById(id).classList.remove('active'));
    const map = { '':'stat_all', 'COMPLETADO':'stat_comp', 'BORRADOR':'stat_borra', 'ANULADO':'stat_anula' };
    if (map[estado]) document.getElementById(map[estado]).classList.add('active');
}

function filtrarHoy() {
    const hoy = new Date().toISOString().split('T')[0];
    document.getElementById('f_desde').value = hoy;
    document.getElementById('f_hasta').value = hoy;
    aplicarFiltros();
    ['stat_all','stat_comp','stat_borra','stat_anula','stat_hoy'].forEach(id => document.getElementById(id).classList.remove('active'));
    document.getElementById('stat_hoy').classList.add('active');
}

function actualizarStatCards() {
    const est = filtrosActivos.estado || '';
    ['stat_all','stat_comp','stat_borra','stat_anula'].forEach(id => document.getElementById(id).classList.remove('active'));
    if (est === '') document.getElementById('stat_all').classList.add('active');
    else if (est === 'COMPLETADO') document.getElementById('stat_comp').classList.add('active');
    else if (est === 'BORRADOR')   document.getElementById('stat_borra').classList.add('active');
    else if (est === 'ANULADO')    document.getElementById('stat_anula').classList.add('active');
}

// ════════════════════════════════════════
// ACCIONES
// ════════════════════════════════════════
function nuevoMovimiento() {
    window.location.href = 'Tipos_movimiento_view.php';
}

function editarMovimiento(id) {
    window.location.href = `Movimientos_Unificado.php?edit_id=${id}`;
}

function duplicar(id) {
    Swal.fire({ title:'¿Duplicar movimiento?', text:`Se creará una copia nueva del movimiento #${id}.`, icon:'question', showCancelButton:true, confirmButtonText:'Duplicar', cancelButtonText:'Cancelar', confirmButtonColor: '#4f46e5' })
        .then(async r => {
            if (!r.isConfirmed) return;
            try {
                const res  = await fetch(API, { method:'POST', body: JSON.stringify({ action:'duplicar', id }) });
                const json = await res.json();
                if (json.success) {
                    Swal.fire({ icon:'success', title:'Duplicado', html:`Nuevo movimiento #${json.id} creado.`, showCancelButton:true, confirmButtonText:'Editarlo ahora', cancelButtonText:'Quedarme aquí', confirmButtonColor:'#059669' })
                        .then(r2 => { if (r2.isConfirmed) editarMovimiento(json.id); else cargarTabla(paginaActual); });
                } else { Swal.fire('Error', json.error, 'error'); }
            } catch(e) { Swal.fire('Error de conexión', '', 'error'); }
        });
}

async function eliminar(id) {
    const r = await Swal.fire({ title:'¿Eliminar movimiento?', html:`Movimiento <b>#${id}</b>. Esta acción no se puede deshacer.`, icon:'warning', showCancelButton:true, confirmButtonText:'Eliminar', cancelButtonText:'Cancelar', confirmButtonColor:'#dc2626' });
    if (!r.isConfirmed) return;
    try {
        const res  = await fetch(API, { method:'POST', body: JSON.stringify({ action:'delete', id }) });
        const json = await res.json();
        if (json.success) {
            Swal.fire({ toast:true, position:'top-end', icon:'success', title:'Eliminado', showConfirmButton:false, timer:2000 });
            cargarTabla(paginaActual);
            cargarStats();
        } else { Swal.fire('Error', json.error, 'error'); }
    } catch(e) { Swal.fire('Error de conexión', '', 'error'); }
}

async function anularMovimiento(id) {
    const r = await Swal.fire({ title:'¿Anular movimiento?', html:`Movimiento <b>#${id}</b>. El kardex será revertido.`, icon:'warning', showCancelButton:true, confirmButtonText:'Anular', cancelButtonText:'Cancelar', confirmButtonColor:'#dc2626' });
    if (!r.isConfirmed) return;
    try {
        const res  = await fetch(API, { method:'POST', body: JSON.stringify({ action:'anular_movimiento', id }) });
        const json = await res.json();
        if (json.success) {
            modalDetalle.hide();
            Swal.fire({ toast:true, position:'top-end', icon:'success', title:'Anulado correctamente', showConfirmButton:false, timer:2000 });
            cargarTabla(paginaActual); cargarStats();
        } else { Swal.fire('Error', json.error, 'error'); }
    } catch(e) { Swal.fire('Error de conexión', '', 'error'); }
}

// ════════════════════════════════════════
// VER DETALLE
// ════════════════════════════════════════
async function verDetalle(id) {
    document.getElementById('det_titulo').textContent    = `Movimiento #${id}`;
    document.getElementById('det_subtitulo').textContent = 'Cargando...';
    document.getElementById('det_content').innerHTML     = '<div class="text-center py-4"><i class="fas fa-spinner spin fa-2x text-muted"></i></div>';
    document.getElementById('det_btn_editar').onclick    = () => editarMovimiento(id);
    document.getElementById('det_btn_anular').onclick    = () => anularMovimiento(id);
    modalDetalle.show();

    try {
        const [resM, resD] = await Promise.all([
            fetch(API, { method:'POST', body: JSON.stringify({ action:'get', id }) }),
            fetch(API_D, { method:'POST', body: JSON.stringify({ action:'list_by_movimiento', movimiento_id: id, start:0, length:200 }) }),
        ]);
        const [jsonM, jsonD] = await Promise.all([resM.json(), resD.json()]);

        if (!jsonM.success || !jsonM.data) throw new Error('No se encontró el movimiento');
        const mov  = jsonM.data;
        const dets = jsonD.success ? (jsonD.data || []) : [];

        document.getElementById('det_subtitulo').textContent = `${mov.tipo_nombre || 'Tipo '+mov.tipo_movimiento_id} · ${fmtFecha(mov.fecha_emision)} · ${estadoTexto(mov.estado)}`;

        const esBorrador = mov.estado === 'BORRADOR';
        document.getElementById('det_btn_completar').style.display = esBorrador ? '' : 'none';
        document.getElementById('det_btn_completar').onclick = () => editarMovimiento(id);

        document.getElementById('det_content').innerHTML = `
            <div style="display:flex;gap:1rem;flex-wrap:wrap;margin-bottom:1rem;align-items:center;">
                ${estadoBadge(mov.estado)}
                ${mov.naturaleza_stock ? `<span class="pill ${mov.naturaleza_stock==='ENTRADA'?'pill-green':'pill-red'}">${mov.naturaleza_stock}</span>` : ''}
                ${esBorrador ? '<span class="pill pill-orange">⚠ Borrador pendiente</span>' : ''}
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.25rem;">
                <div>
                    <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--ink-3);margin-bottom:0.6rem;">Datos generales</div>
                    <div class="detail-grid">
                        <div class="detail-cell">Tipo movimiento</div><div class="detail-cell">${mov.tipo_nombre || mov.tipo_movimiento_id || '—'}</div>
                        <div class="detail-cell">Tercero</div><div class="detail-cell">${mov.tercero_nombre || mov.tercero_id || '—'}</div>
                        <div class="detail-cell">Prefijo / Consec.</div><div class="detail-cell">${mov.prefijo || '—'} / ${mov.consecutivo || '—'}</div>
                        <div class="detail-cell">Resolución DIAN</div><div class="detail-cell">${mov.resolucion_dian_id || '—'}</div>
                        <div class="detail-cell">Observaciones</div><div class="detail-cell">${mov.observaciones || '—'}</div>
                    </div>
                </div>
                <div>
                    <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--ink-3);margin-bottom:0.6rem;">Fechas y financiero</div>
                    <div class="detail-grid">
                        <div class="detail-cell">Fecha emisión</div><div class="detail-cell">${fmtFecha(mov.fecha_emision)}</div>
                        <div class="detail-cell">Fecha vencimiento</div><div class="detail-cell">${fmtFecha(mov.fecha_vencimiento) || '—'}</div>
                        <div class="detail-cell">Subtotal</div><div class="detail-cell mono">${fmtNum(mov.subtotal)}</div>
                        <div class="detail-cell">Descuento</div><div class="detail-cell mono" style="color:var(--red);">-${fmtNum(mov.descuento)}</div>
                        <div class="detail-cell">Impuestos</div><div class="detail-cell mono" style="color:var(--accent);">+${fmtNum(mov.impuestos)}</div>
                    </div>
                    <div class="det-total">
                        <span>TOTAL</span>
                        <span style="color:var(--accent);font-size:1.1rem;">${fmtNum(mov.total_pagar)}</span>
                    </div>
                </div>
            </div>

            ${dets.length ? `
            <div>
                <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--ink-3);margin-bottom:0.6rem;">${dets.length} Línea${dets.length!==1?'s':''} de detalle</div>
                <div style="overflow-x:auto;border:1px solid var(--border);border-radius:var(--radius);">
                    <table class="det-table">
                        <thead><tr>
                            <th>#</th><th>Producto</th><th>Bodega</th>
                            <th style="text-align:center;">Cant.</th>
                            <th style="text-align:right;">V. Unit.</th>
                            <th style="text-align:center;">Dcto%</th>
                            <th style="text-align:right;">Total</th>
                        </tr></thead>
                        <tbody>
                            ${dets.map((d,i) => `<tr>
                                <td style="color:var(--ink-4);">${i+1}</td>
                                <td><div style="font-weight:600;">${d.producto_nombre || d.nombre_producto || 'ID:'+d.producto_id}</div></td>
                                <td style="color:var(--ink-3);font-size:0.8rem;">${d.bodega_nombre || d.nombre_bodega || d.bodega_id || '—'}</td>
                                <td style="text-align:center;font-family:'DM Mono',monospace;">${d.cantidad}</td>
                                <td style="text-align:right;font-family:'DM Mono',monospace;">${fmtNum(d.precio_unitario)}</td>
                                <td style="text-align:center;">${d.porcentaje_descuento || 0}%</td>
                                <td style="text-align:right;font-family:'DM Mono',monospace;font-weight:700;">${fmtNum(d.total_linea)}</td>
                            </tr>`).join('')}
                        </tbody>
                    </table>
                </div>
            </div>` : `<div style="text-align:center;padding:1.5rem;color:var(--ink-4);border:1px dashed var(--border);border-radius:var(--radius);">
                <i class="fas fa-box-open" style="font-size:1.5rem;margin-bottom:0.5rem;display:block;opacity:0.3;"></i>
                Sin productos registrados
            </div>`}
        `;

    } catch(e) {
        document.getElementById('det_content').innerHTML = `<div class="empty-dt"><i class="fas fa-exclamation-circle"></i><p>Error: ${e.message}</p></div>`;
    }
}

// ════════════════════════════════════════
// EXPORTAR
// ════════════════════════════════════════
function exportarExcel() {
    const params = new URLSearchParams({
        action: 'exportar_excel',
        buscar:      filtrosActivos.buscar      || '',
        tipo_id:     filtrosActivos.tipo_id     || '',
        tercero_id:  filtrosActivos.tercero_id  || '',
        estado:      filtrosActivos.estado      || '',
        fecha_desde: filtrosActivos.fecha_desde || '',
        fecha_hasta: filtrosActivos.fecha_hasta || '',
        naturaleza:  filtrosActivos.naturaleza  || '',
    });
    window.open(`${API}?${params.toString()}`, '_blank');
}

function recargarTabla() {
    const icon = document.getElementById('reload_icon');
    icon.classList.add('spin');
    cargarStats();
    cargarTabla(paginaActual).then(() => { setTimeout(() => icon.classList.remove('spin'), 600); });
}

// ════════════════════════════════════════
// HELPERS
// ════════════════════════════════════════
function estadoBadge(estado) {
    const map = {
        COMPLETADO: 'pill-green',
        BORRADOR:   'pill-amber',
        ANULADO:    'pill-red',
    };
    return `<span class="pill ${map[estado] || 'pill-slate'}">${estado || '—'}</span>`;
}

function estadoTexto(estado) {
    return { COMPLETADO:'Completado', BORRADOR:'Borrador', ANULADO:'Anulado' }[estado] || estado || '—';
}

function fmtNum(n) {
    return '$' + (parseFloat(n)||0).toLocaleString('es-CO', { minimumFractionDigits:0, maximumFractionDigits:0 });
}

function fmtFecha(f) {
    if (!f) return '—';
    const d = new Date(f + 'T00:00:00');
    if (isNaN(d)) return f;
    return d.toLocaleDateString('es-CO', { day:'2-digit', month:'short', year:'numeric' });
}
</script>
</body>
</html>