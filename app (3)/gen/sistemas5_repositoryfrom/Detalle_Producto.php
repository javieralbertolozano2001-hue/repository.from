<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del Producto</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;700;800&family=DM+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --ink: #0f172a; --ink-2: #334155; --ink-3: #64748b; 
            --surface: #ffffff; --surface-2: #f8fafc; --surface-3: #f1f5f9;
            --border: #e2e8f0; 
            --accent: #4f46e5; --accent-dark: #3730a3; --accent-light: #eef2ff;
            --green: #059669; --green-light: #d1fae5;
            --red: #dc2626; --red-light: #fee2e2;
            --radius-lg: 20px; --radius: 12px;
        }
        body { background-color: var(--surface-2); font-family: 'DM Sans', sans-serif; color: var(--ink); }
        
        /* NAVBAR */
        .navbar-top { background: var(--surface); padding: 1rem 2rem; box-shadow: 0 4px 12px rgba(0,0,0,0.03); position: sticky; top: 0; z-index: 100; display: flex; align-items: center; justify-content: space-between; }
        .back-link { text-decoration: none; color: var(--ink-3); font-weight: 700; display: inline-flex; align-items: center; gap: 8px; transition: 0.2s; }
        .back-link:hover { color: var(--accent); }
        
        /* E-COMMERCE LAYOUT */
        .product-container { max-width: 1200px; margin: 3rem auto; padding: 0 1.5rem; }
        .product-card { background: var(--surface); border-radius: var(--radius-lg); border: 1px solid var(--border); padding: 2.5rem; display: flex; gap: 3rem; box-shadow: 0 10px 30px -10px rgba(0,0,0,0.05); }
        
        @media (max-width: 992px) {
            .product-card { flex-direction: column; padding: 1.5rem; gap: 2rem; }
        }

        /* GALERÍA IZQUIERDA */
        .gallery-wrapper { flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 1rem; }
        .main-img-box { width: 100%; aspect-ratio: 1/1; background: var(--surface-3); border-radius: var(--radius); overflow: hidden; display: flex; align-items: center; justify-content: center; border: 1px solid var(--border); }
        .main-img-box img { width: 100%; height: 100%; object-fit: contain; padding: 1.5rem; transition: 0.3s; }
        
        .thumbnails { display: flex; gap: 0.8rem; overflow-x: auto; padding-bottom: 0.5rem; }
        .thumbnails::-webkit-scrollbar { height: 6px; }
        .thumbnails::-webkit-scrollbar-thumb { background: var(--border); border-radius: 4px; }
        .thumb-box { width: 80px; min-width: 80px; height: 80px; border-radius: 8px; border: 2px solid transparent; background: var(--surface-3); cursor: pointer; overflow: hidden; transition: 0.2s; opacity: 0.6; }
        .thumb-box img { width: 100%; height: 100%; object-fit: contain; padding: 5px; }
        .thumb-box.active, .thumb-box:hover { opacity: 1; border-color: var(--accent); }

        /* INFO DERECHA */
        .info-wrapper { flex: 1; min-width: 0; display: flex; flex-direction: column; }
        
        .cat-badge { font-size: 0.75rem; font-weight: 800; color: var(--accent); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem; display: inline-block; }
        .product-title { font-size: 2.2rem; font-weight: 800; line-height: 1.2; margin-bottom: 0.5rem; color: var(--ink); }
        
        .stock-badge { display: inline-flex; align-items: center; gap: 6px; padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 700; margin-bottom: 1.5rem; }
        .stock-in { background: var(--green-light); color: var(--green); }
        .stock-out { background: var(--red-light); color: var(--red); }
        
        .price-box { margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 1px dashed var(--border); }
        .price-val { font-size: 2.8rem; font-weight: 800; color: var(--ink); font-family: 'DM Mono', monospace; line-height: 1; }
        .price-tax { font-size: 0.85rem; color: var(--ink-3); margin-top: 5px; display: block; }
        
        .desc-title { font-size: 0.9rem; font-weight: 700; color: var(--ink); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem; }
        .product-desc { font-size: 1rem; color: var(--ink-2); line-height: 1.6; margin-bottom: 2rem; }

        .specs-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 2rem; background: var(--surface-2); padding: 1.5rem; border-radius: var(--radius); }
        .spec-item span { display: block; font-size: 0.75rem; color: var(--ink-3); text-transform: uppercase; font-weight: 700; }
        .spec-item strong { font-size: 1rem; color: var(--ink); }

        .btn-buy { width: 100%; background: var(--accent); color: white; border: none; padding: 1rem; border-radius: var(--radius-lg); font-size: 1.1rem; font-weight: 700; display: flex; align-items: center; justify-content: center; gap: 10px; transition: 0.3s; cursor: pointer; }
        .btn-buy:hover { background: var(--accent-dark); transform: translateY(-3px); box-shadow: 0 10px 20px -5px rgba(79,70,229,0.4); }
        .btn-buy:disabled { background: var(--ink-4); cursor: not-allowed; transform: none; box-shadow: none; }
    </style>
</head>
<body>

<div class="navbar-top">
    <a href="Tienda_view.php" class="back-link">
        <i class="fas fa-arrow-left"></i> Volver al Catálogo
    </a>
    <div class="fw-bold fs-5 text-ink"><i class="fas fa-store text-primary me-2"></i> Mi Tienda</div>
</div>

<div class="product-container" id="contentBox">
    <div class="text-center py-5 text-muted">
        <i class="fas fa-spinner fa-spin fa-3x mb-3"></i>
        <h5>Cargando detalle del producto...</h5>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<script>
    const API = 'TiendaController.php';

    $(document).ready(() => {
        const urlParams = new URLSearchParams(window.location.search);
        const prodId = urlParams.get('id');

        if (!prodId) {
            document.getElementById('contentBox').innerHTML = `<div class="alert alert-danger text-center mx-auto" style="max-width:500px;">No se especificó ningún producto.</div>`;
            return;
        }

        cargarDetalle(prodId);
    });

    async function cargarDetalle(id) {
        try {
            const payload = { action: 'get_producto_detalle', id: id };
            const res = await fetch(API, { method: 'POST', body: JSON.stringify(payload) });
            const json = await res.json();
            
            if (json.success) {
                renderizarPantalla(json.data);
            } else {
                document.getElementById('contentBox').innerHTML = `<div class="alert alert-danger text-center mx-auto" style="max-width:500px;">${json.error}</div>`;
            }
        } catch (e) {
            document.getElementById('contentBox').innerHTML = `<div class="alert alert-danger text-center mx-auto" style="max-width:500px;">Error de red al consultar el producto.</div>`;
        }
    }

    function renderizarPantalla(p) {
        const catNombre = p.categoria_nombre || 'General';
        const precio = fmtNum(p.precio_venta_base);
        const desc = p.descripcion || 'Este producto no cuenta con una descripción detallada en este momento.';
        
        // ── Lógica de Stock ──
        let stockHtml = '';
        let btnDisabled = '';
        let btnText = 'Solicitar Producto';

        if (p.controlar_stock == 1) {
            if (p.stock_actual > 0) {
                stockHtml = `<div class="stock-badge stock-in"><i class="fas fa-check-circle"></i> Disponible (${p.stock_actual} uds)</div>`;
            } else {
                stockHtml = `<div class="stock-badge stock-out"><i class="fas fa-times-circle"></i> Agotado Temporalmente</div>`;
                btnDisabled = 'disabled';
                btnText = 'Agotado';
            }
        } else {
            stockHtml = `<div class="stock-badge stock-in"><i class="fas fa-bolt"></i> Servicio Activo</div>`;
        }

        // ── Lógica de Imágenes (Galería) ──
        let mainImg = 'https://via.placeholder.com/600x600.png?text=Sin+Imagen';
        let thumbsHtml = '';

        if (p.imagenes && p.imagenes.length > 0) {
            mainImg = p.imagenes[0]; // La primera es la principal
            
            // Si hay más de una, dibujamos las miniaturas abajo
            if (p.imagenes.length > 1) {
                p.imagenes.forEach((img, idx) => {
                    const activeClass = idx === 0 ? 'active' : '';
                    thumbsHtml += `
                        <div class="thumb-box ${activeClass}" onclick="cambiarImagen(this, '${img}')">
                            <img src="${img}" alt="Thumb ${idx}">
                        </div>
                    `;
                });
            }
        }

        // ── HTML DEL DETALLE ──
        const html = `
            <div class="product-card">
                
                <div class="gallery-wrapper">
                    <div class="main-img-box">
                        <img src="${mainImg}" id="imgMain" alt="${p.nombre}">
                    </div>
                    ${thumbsHtml ? `<div class="thumbnails" id="thumbContainer">${thumbsHtml}</div>` : ''}
                </div>

                <div class="info-wrapper">
                    <span class="cat-badge">${catNombre}</span>
                    <h1 class="product-title">${p.nombre}</h1>
                    
                    ${stockHtml}

                    <div class="price-box">
                        <div class="price-val">${precio}</div>
                        <span class="price-tax">Los precios están sujetos a términos y condiciones.</span>
                    </div>

                    <div class="desc-title">Descripción del Producto</div>
                    <p class="product-desc">${desc}</p>

                    <div class="specs-grid">
                        <div class="spec-item">
                            <span>Código Referencia</span>
                            <strong>${p.codigo_estandar_dian || 'N/A'}</strong>
                        </div>
                        <div class="spec-item">
                            <span>Unidad de Medida</span>
                            <strong>${p.unidad_nombre || 'Unidad'}</strong>
                        </div>
                        ${p.color ? `
                        <div class="spec-item">
                            <span>Color</span>
                            <strong>${p.color}</strong>
                        </div>` : ''}
                        ${p.talla ? `
                        <div class="spec-item">
                            <span>Talla / Dimensión</span>
                            <strong>${p.talla}</strong>
                        </div>` : ''}
                    </div>

                    <button class="btn-buy" ${btnDisabled} onclick="alert('Funcionalidad de carrito o cotización en desarrollo.')">
                        <i class="fas fa-shopping-cart"></i> ${btnText}
                    </button>
                </div>
            </div>
        `;

        document.getElementById('contentBox').innerHTML = html;
    }

    // Cambiar foto principal al dar clic en miniatura
    function cambiarImagen(elementoThumb, urlImg) {
        // Cambiar src de la grande
        document.getElementById('imgMain').src = urlImg;
        
        // Quitar clase 'active' de todos los thumbs y ponérsela al que hice clic
        const thumbs = document.querySelectorAll('.thumb-box');
        thumbs.forEach(t => t.classList.remove('active'));
        elementoThumb.classList.add('active');
    }

    function fmtNum(n) { 
        return '$' + (parseFloat(n)||0).toLocaleString('es-CO', { minimumFractionDigits: 0, maximumFractionDigits: 0 }); 
    }
</script>
</body>
</html>