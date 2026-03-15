<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kardex y Patrones de Inventario</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --ink: #0f172a; --ink-3: #64748b; --ink-4: #94a3b8;
            --surface: #fff; --surface-2: #f8fafc; --surface-3: #f1f5f9;
            --border: #e2e8f0; 
            --accent: #4f46e5; --accent-light: #eef2ff;
            --green: #059669; --green-light: #d1fae5;
            --red: #dc2626; --red-light: #fee2e2;
            --amber: #d97706; --amber-light: #fef3c7;
            --blue: #0284c7; --blue-light: #e0f2fe;
            --radius-lg: 16px;
        }
        body { background-color: var(--surface-2); font-family: 'DM Sans', sans-serif; color: var(--ink); font-size: 14px; }
        
        /* HEADER Y TARJETAS */
        .page-header { background: var(--ink); padding: 1.5rem; color: white; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 1.5rem; }
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-top: 1rem; }
        @media (max-width: 992px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 576px) { .stats-grid { grid-template-columns: 1fr; } }
        
        .stat-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 1.25rem; display: flex; align-items: center; gap: 1rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; }
        .sc-in { background: var(--green-light); color: var(--green); }
        .sc-out { background: var(--red-light); color: var(--red); }
        .sc-stock { background: var(--blue-light); color: var(--blue); }
        .sc-money { background: var(--amber-light); color: var(--amber); }
        
        .stat-info { flex: 1; }
        .stat-lbl { font-size: 0.75rem; color: var(--ink-3); font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; }
        .stat-val { font-size: 1.5rem; font-weight: 800; font-family: 'DM Mono', monospace; line-height: 1.2; color: var(--ink); margin-top: 4px; }

        /* BARRA DE SALUD DE STOCK */
        .health-card { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.15); border-radius: var(--radius-lg); padding: 1.25rem; margin-top: 1rem; display: none; }
        .health-bar-container { background: rgba(255,255,255,0.1); border-radius: 10px; height: 12px; margin-top: 8px; overflow: hidden; position: relative; }
        .health-bar-fill { height: 100%; transition: width 0.5s ease-in-out, background-color 0.5s ease; border-radius: 10px; }
        .marker { position: absolute; top: -2px; bottom: -2px; width: 2px; background: white; z-index: 10; }
        
        /* FILTROS Y GRÁFICA */
        .filter-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 1.25rem; margin-bottom: 1.5rem; }
        .filter-grid { display: grid; grid-template-columns: 2fr 2fr 1fr 1fr auto; gap: 1rem; align-items: end; }
        @media (max-width: 992px) { .filter-grid { grid-template-columns: 1fr 1fr; } }
        .form-label { font-size: 0.75rem; font-weight: 700; color: var(--ink-3); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.3rem; }
        
        .chart-container { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 1.5rem; margin-bottom: 1.5rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); }
        
        /* TABLA Y BADGES */
        .main-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 1.5rem; overflow-x: auto; }
        table.dataTable { font-size: 0.85rem; width: 100% !important; border-collapse: collapse !important; }
        table.dataTable thead th { background: var(--surface-3); font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: var(--ink-3); border-bottom: 1px solid var(--border); padding: 0.8rem 1rem; white-space: nowrap; }
        table.dataTable tbody td { vertical-align: middle; padding: 0.8rem 1rem; border-bottom: 1px solid var(--border); }
        .mono { font-family: 'DM Mono', monospace; }
        
        .pill { display: inline-flex; align-items: center; justify-content: center; padding: 4px 10px; border-radius: 20px; font-size: 0.7rem; font-weight: 700; letter-spacing: 0.04em; }
        .pill-in { background: var(--green-light); color: var(--green); }
        .pill-out { background: var(--red-light); color: var(--red); }
        .pill-gray { background: var(--surface-3); color: var(--ink-3); }
        
        .doc-link { color: var(--accent); font-weight: 600; text-decoration: none; display: inline-block; margin-top: 4px; }
        .doc-link:hover { text-decoration: underline; color: var(--accent-dark); }
    </style>
</head>
<body>

<div class="page-header">
    <div class="container-fluid">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-white bg-opacity-10 p-3 rounded-3"><i class="fas fa-cubes fa-2x"></i></div>
            <div>
                <h3 class="mb-0 fw-bold">Auditoría y Patrones (Kardex)</h3>
                <p class="mb-0 text-white-50">Consulta de movimientos, saldos exactos y estado de stock.</p>
            </div>
        </div>

        <div id="health_card" class="health-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0 fw-bold"><i class="fas fa-heartbeat me-2 text-warning"></i> Salud del Inventario</h6>
                    <small class="text-white-50" id="lbl_health_detail">Mínimo: 0 | Máximo: 0 | Actual: 0</small>
                </div>
                <div>
                    <span id="badge_health" class="badge rounded-pill px-3 py-2" style="font-size:0.8rem;">Analizando...</span>
                </div>
            </div>
            <div class="health-bar-container">
                <div class="marker" id="marker_min" style="left: 0%;" title="Nivel Mínimo"></div>
                <div class="marker" id="marker_max" style="left: 100%;" title="Nivel Máximo"></div>
                <div id="bar_health" class="health-bar-fill" style="width: 0%; background-color: var(--green);"></div>
            </div>
            <small class="text-white-50 mt-1 d-block text-end" id="lbl_health_percent">0%</small>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon sc-in"><i class="fas fa-arrow-down"></i></div>
                <div class="stat-info">
                    <div class="stat-lbl">Total Entradas</div>
                    <div class="stat-val" id="st_entradas">0</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon sc-out"><i class="fas fa-arrow-up"></i></div>
                <div class="stat-info">
                    <div class="stat-lbl">Total Salidas</div>
                    <div class="stat-val" id="st_salidas">0</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon sc-stock"><i class="fas fa-box"></i></div>
                <div class="stat-info">
                    <div class="stat-lbl">Stock Real Actual</div>
                    <div class="stat-val" id="st_saldo" style="color: var(--accent);">0</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon sc-money"><i class="fas fa-dollar-sign"></i></div>
                <div class="stat-info">
                    <div class="stat-lbl">Valor Inventario Actual</div>
                    <div class="stat-val" id="st_valor">$0</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    
    <div class="filter-card">
        <div class="filter-grid">
            <div>
                <label class="form-label">Producto</label>
                <select id="f_producto" class="form-control select2-full"></select>
            </div>
            <div>
                <label class="form-label">Bodega (Opcional)</label>
                <select id="f_bodega" class="form-control select2-full"></select>
            </div>
            <div>
                <label class="form-label">Desde</label>
                <input type="date" id="f_desde" class="form-control">
            </div>
            <div>
                <label class="form-label">Hasta</label>
                <input type="date" id="f_hasta" class="form-control">
            </div>
            <div>
                <button class="btn btn-primary h-100 px-4 fw-bold w-100" onclick="aplicarFiltros()">
                    <i class="fas fa-search me-2"></i> Consultar
                </button>
            </div>
        </div>
    </div>

    <div class="chart-container">
        <h6 class="fw-bold mb-3" style="color: var(--ink); text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.85rem;">
            <i class="fas fa-chart-area text-primary me-2"></i> Patrón de Movimientos en el Tiempo
        </h6>
        <div style="height: 300px; width: 100%;">
            <canvas id="kardexChart"></canvas>
        </div>
    </div>

    <div class="main-card">
        <h6 class="fw-bold mb-3" style="color: var(--ink); text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.85rem;">
            <i class="fas fa-list text-secondary me-2"></i> Detalle Histórico de Registros
        </h6>
        <table id="tableKardex" class="table table-hover">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Documento / Origen</th>
                    <th>Producto / Bodega</th>
                    <th>Lote & Vence</th>
                    <th class="text-center">Acción</th>
                    <th class="text-end">Cant.</th>
                    <th class="text-end">V. Unit.</th>
                    <th class="text-end bg-light">Saldo Cant.</th>
                    <th class="text-end bg-light">Saldo Valor</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const API = 'KardexController.php';
    let dtTable;
    let myChart = null; 

    $(document).ready(async () => {
        $('#f_producto').select2({ theme: 'bootstrap-5', placeholder: 'Todos los productos...', allowClear: true });
        $('#f_bodega').select2({ theme: 'bootstrap-5', placeholder: 'Todas las bodegas...', allowClear: true });

        await cargarCombos();

        dtTable = $('#tableKardex').DataTable({
            processing: true, 
            serverSide: true, 
            responsive: false, 
            pageLength: 15,
            lengthChange: false,
            ordering: false,
            ajax: { 
                url: API, 
                type: 'POST', 
                data: function(d) {
                    d.action = 'list_filtrado';
                    d.producto_id = $('#f_producto').val() || '';
                    d.bodega_id   = $('#f_bodega').val() || '';
                    d.fecha_desde = $('#f_desde').val() || '';
                    d.fecha_hasta = $('#f_hasta').val() || '';
                    return JSON.stringify(d);
                },
                contentType: "application/json; charset=utf-8"
            },
            columns: [
                { data: 'fecha', render: data => data ? `<span class="mono">${data.split('-').reverse().join('/')}</span>` : '—' },
                { 
                    data: null, 
                    render: row => {
                        const tipo = row.tipo_movimiento || 'Ajuste Manual';
                        const doc = row.prefijo ? `${row.prefijo}-${row.consecutivo}` : `#${row.movimiento_id || 'N/A'}`;
                        const link = row.movimiento_id 
                                     ? `<a href="Generar_Movimiento.php?edit_id=${row.movimiento_id}" class="doc-link" target="_blank"><i class="fas fa-external-link-alt me-1"></i>${doc}</a>` 
                                     : `<span class="text-muted"><i class="fas fa-file me-1"></i>${doc}</span>`;
                        return `<div class="fw-bold" style="font-size:0.8rem; color:var(--ink-3); text-transform:uppercase;">${tipo}</div>${link}`;
                    }
                },
                { 
                    data: null, 
                    render: row => {
                        const nombre = row.producto_nombre || 'Producto ID: ' + row.producto_id;
                        const bodega = row.bodega_nombre || 'Bodega ID: ' + row.bodega_id;
                        return `<div class="fw-bold text-truncate" style="max-width:250px; color:var(--ink);" title="${nombre}">${nombre}</div>
                                <div style="font-size:0.75rem; color:var(--ink-4); margin-top:2px;"><i class="fas fa-warehouse me-1"></i> ${bodega}</div>`;
                    }
                },
                {
                    data: null,
                    render: row => {
                        if(!row.lote && !row.fecha_vencimiento) return '<span class="text-muted">—</span>';
                        return `<div class="mono" style="font-size:0.8rem; color:var(--ink-2);">
                                    <div><span class="text-muted">Lote:</span> <b>${row.lote || '—'}</b></div>
                                    <div><span class="text-muted">Vence:</span> ${row.fecha_vencimiento || '—'}</div>
                                </div>`;
                    }
                },
                { 
                    data: 'tipo_accion', 
                    className: 'text-center',
                    render: data => {
                        if(data === 'ENTRADA') return '<span class="pill pill-in"><i class="fas fa-arrow-down me-1"></i> ENT</span>';
                        if(data === 'SALIDA')  return '<span class="pill pill-out"><i class="fas fa-arrow-up me-1"></i> SAL</span>';
                        return `<span class="pill pill-gray">${data || '—'}</span>`;
                    }
                },
                { 
                    data: 'cantidad_mov', 
                    className: 'text-end mono fw-bold',
                    render: (data, type, row) => {
                        const cant = parseFloat(data) || 0;
                        const color = row.tipo_accion === 'ENTRADA' ? 'var(--green)' : 'var(--red)';
                        const signo = row.tipo_accion === 'ENTRADA' ? '+' : '-';
                        return `<span style="color:${color}">${signo}${cant.toFixed(2)}</span>`;
                    }
                },
                { data: 'costo_unitario_mov', className: 'text-end mono text-muted', render: data => fmtNum(data) },
                { data: 'saldo_cantidad', className: 'text-end mono fw-bold bg-light', render: data => parseFloat(data || 0).toFixed(2) },
                { data: 'saldo_total_valor', className: 'text-end mono fw-bold bg-light', render: data => `<span style="color:var(--accent)">${fmtNum(data)}</span>` }
            ],
            language: { 
                url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json",
                infoEmpty: "No hay movimientos registrados",
                zeroRecords: "No se encontraron movimientos con esos filtros"
            }
        });

        actualizarEstadisticas();
        actualizarGrafica();
    });

    function aplicarFiltros() {
        dtTable.ajax.reload();
        actualizarEstadisticas();
        actualizarGrafica();
    }

    async function cargarCombos() {
        try {
            const resP = await fetch('ProductosController.php', { method:'POST', body: JSON.stringify({action:'list', start:0, length:9999}) });
            const jsonP = await resP.json();
            let htmlP = '<option value=""></option>';
            if(jsonP.success) {
                (jsonP.data || []).forEach(p => { htmlP += `<option value="${p.id}">${p.codigo_estandar_dian ? p.codigo_estandar_dian+' - ' : ''}${p.nombre}</option>`; });
                $('#f_producto').html(htmlP);
            }

            const resB = await fetch('BodegasController.php', { method:'POST', body: JSON.stringify({action:'list', start:0, length:999}) });
            const jsonB = await resB.json();
            let htmlB = '<option value=""></option>';
            if(jsonB.success) {
                (jsonB.data || []).forEach(b => { htmlB += `<option value="${b.id}">${b.nombre}</option>`; });
                $('#f_bodega').html(htmlB);
            }
        } catch(e) {}
    }

    async function actualizarEstadisticas() {
        const prodId = $('#f_producto').val() || '';
        const payload = { action: 'stats', producto_id: prodId, bodega_id: $('#f_bodega').val() || '' };
        
        try {
            const res = await fetch(API, { method:'POST', body: JSON.stringify(payload) });
            const json = await res.json();
            
            if(json.success && json.data) {
                const s = json.data;
                document.getElementById('st_entradas').textContent = parseFloat(s.entradas).toFixed(2);
                document.getElementById('st_salidas').textContent = parseFloat(s.salidas).toFixed(2);
                document.getElementById('st_saldo').textContent = parseFloat(s.saldo_actual).toFixed(2);
                document.getElementById('st_valor').textContent = fmtNum(s.valor_inventario);

                // --- LÓGICA DE SALUD DE STOCK ---
                const hc = document.getElementById('health_card');
                if (prodId !== '') {
                    hc.style.display = 'block';
                    const min = parseFloat(s.stock_minimo) || 0;
                    const max = parseFloat(s.stock_maximo) || 0;
                    const cur = parseFloat(s.saldo_actual) || 0;

                    document.getElementById('lbl_health_detail').innerHTML = `Mínimo: <b>${min}</b> &nbsp;|&nbsp; Máximo: <b>${max}</b> &nbsp;|&nbsp; Actual: <b>${cur}</b>`;

                    let pct = 0;
                    let color = '#94a3b8'; // Gris por defecto
                    let estado = 'CONFIGURAR TOPES';

                    if (max > 0) {
                        pct = (cur / max) * 100;
                    } else if (cur > 0) {
                        pct = 100; 
                    }

                    // Logica de colores y estados
                    if (min > 0 || max > 0) {
                        if (cur < min) {
                            color = '#dc2626'; // Rojo
                            estado = '<i class="fas fa-exclamation-triangle"></i> CRÍTICO (Bajo mínimo)';
                        } else if (max > 0 && cur > max) {
                            color = '#f59e0b'; // Naranja
                            estado = '<i class="fas fa-exclamation-circle"></i> EXCESO (Sobre máximo)';
                        } else {
                            color = '#10b981'; // Verde
                            estado = '<i class="fas fa-check-circle"></i> ÓPTIMO / PASABLE';
                        }
                    }

                    // Limite visual de la barra a 100% para que no se desborde
                    const pctVisual = pct > 100 ? 100 : pct;

                    document.getElementById('bar_health').style.width = pctVisual + '%';
                    document.getElementById('bar_health').style.backgroundColor = color;
                    
                    document.getElementById('badge_health').innerHTML = estado;
                    document.getElementById('badge_health').style.backgroundColor = color;
                    document.getElementById('lbl_health_percent').textContent = pct.toFixed(1) + '% de capacidad';

                    // Colocar marcadores visuales en la barra
                    if(max > 0 && min > 0) {
                        const pctMin = (min / max) * 100;
                        document.getElementById('marker_min').style.left = pctMin + '%';
                        document.getElementById('marker_min').style.display = 'block';
                    } else {
                        document.getElementById('marker_min').style.display = 'none';
                    }

                } else {
                    hc.style.display = 'none';
                }
            }
        } catch (e) { console.error('Error stats', e); }
    }

    async function actualizarGrafica() {
        const payload = { action: 'chart_data', producto_id: $('#f_producto').val() || '', bodega_id: $('#f_bodega').val() || '', fecha_desde: $('#f_desde').val() || '', fecha_hasta: $('#f_hasta').val() || '' };
        try {
            const res = await fetch(API, { method:'POST', body: JSON.stringify(payload) });
            const json = await res.json();
            if(json.success) procesarDatosGrafica(json.data);
        } catch (e) { console.error('Error gráfica', e); }
    }

    function procesarDatosGrafica(data) {
        const fechasSet = new Set();
        data.forEach(d => fechasSet.add(d.fecha));
        const labelsFechas = Array.from(fechasSet).sort();

        const dataEntradas = [];
        const dataSalidas = [];

        labelsFechas.forEach(fecha => {
            const ent = data.find(d => d.fecha === fecha && d.tipo_accion === 'ENTRADA');
            const sal = data.find(d => d.fecha === fecha && d.tipo_accion === 'SALIDA');
            dataEntradas.push(ent ? parseFloat(ent.total_cantidad) : 0);
            dataSalidas.push(sal ? parseFloat(sal.total_cantidad) : 0);
        });

        const labelsBonitos = labelsFechas.map(f => {
            const partes = f.split('-');
            return partes.length === 3 ? `${partes[2]}/${partes[1]}` : f;
        });

        if (myChart) myChart.destroy();

        const ctx = document.getElementById('kardexChart').getContext('2d');
        myChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labelsBonitos,
                datasets: [
                    {
                        label: 'Entradas (Uds)', data: dataEntradas,
                        borderColor: '#059669', backgroundColor: 'rgba(5, 150, 105, 0.15)',
                        borderWidth: 2, fill: true, tension: 0.3, pointBackgroundColor: '#059669', pointRadius: 4
                    },
                    {
                        label: 'Salidas (Uds)', data: dataSalidas,
                        borderColor: '#dc2626', backgroundColor: 'rgba(220, 38, 38, 0.15)',
                        borderWidth: 2, fill: true, tension: 0.3, pointBackgroundColor: '#dc2626', pointRadius: 4
                    }
                ]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                scales: { y: { beginAtZero: true }, x: { display: true } },
                plugins: { legend: { position: 'top' } }
            }
        });
    }

    function fmtNum(n) { return '$' + (parseFloat(n)||0).toLocaleString('es-CO', { minimumFractionDigits: 0, maximumFractionDigits: 0 }); }
</script>
</body>
</html>