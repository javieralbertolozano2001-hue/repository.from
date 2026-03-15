<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo Virtual</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --ink: #0f172a; --ink-2: #334155; --ink-3: #64748b; 
            --surface: #ffffff; --surface-2: #f8fafc; --surface-3: #f1f5f9;
            --border: #e2e8f0; 
            --accent: #4f46e5; --accent-dark: #3730a3; --accent-light: #eef2ff;
            --radius: 12px; --radius-lg: 20px;
        }
        body { background-color: var(--surface-2); font-family: 'DM Sans', sans-serif; color: var(--ink); }
        
        /* HEADER (HERO SECTION) */
        .hero-header { background: linear-gradient(135deg, var(--ink), #1e293b); padding: 3rem 1.5rem 4rem; color: white; text-align: center; border-radius: 0 0 40px 40px; margin-bottom: -2rem; }
        .hero-title { font-weight: 800; font-size: 2.2rem; margin-bottom: 0.5rem; letter-spacing: -0.02em; }
        .hero-subtitle { color: rgba(255,255,255,0.7); font-size: 1rem; max-width: 600px; margin: 0 auto; }

        /* SEARCH BAR */
        .search-container { max-width: 700px; margin: 0 auto; background: var(--surface); padding: 8px; border-radius: 50px; display: flex; align-items: center; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); position: relative; z-index: 10; }
        .search-container i { color: var(--ink-3); font-size: 1.2rem; padding: 0 1rem; }
        .search-input { border: none; outline: none; width: 100%; font-size: 1.1rem; color: var(--ink); background: transparent; }
        .search-input::placeholder { color: var(--ink-4); }
        .search-btn { background: var(--accent); color: white; border: none; border-radius: 40px; padding: 10px 25px; font-weight: 700; cursor: pointer; transition: 0.2s; }
        .search-btn:hover { background: var(--accent-dark); }

        /* CATALOG GRID */
        .catalog-container { max-width: 1400px; margin: 3rem auto; padding: 0 1.5rem; }
        .empty-state { text-align: center; padding: 4rem 1rem; color: var(--ink-3); }
        .empty-state i { font-size: 4rem; color: var(--border); margin-bottom: 1rem; }

        /* PRODUCT CARD */
        .product-card { background: var(--surface); border-radius: var(--radius-lg); border: 1px solid var(--border); overflow: hidden; transition: all 0.3s ease; height: 100%; display: flex; flex-direction: column; cursor: pointer; position: relative; }
        .product-card:hover { transform: translateY(-8px); box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.1); border-color: var(--accent-light); }
        
        .card-img-wrapper { position: relative; width: 100%; padding-top: 100%; background-color: var(--surface-3); overflow: hidden; }
        
        /* ESTILOS DEL CARRUSEL DENTRO DE LA TARJETA */
        .card-carousel { position: absolute; top: 0; left: 0; width: 100%; height: 100%; }
        .carousel-inner { height: 100%; }
        .carousel-item { height: 100%; position: relative; }
        .carousel-item img, .static-img { position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: contain; padding: 1.5rem; transition: transform 0.4s ease; }
        .product-card:hover .carousel-item img, .product-card:hover .static-img { transform: scale(1.05); }

        /* Ajuste de los botones del carrusel para que se vean bien */
        .carousel-control-prev-icon, .carousel-control-next-icon { background-color: rgba(0,0,0,0.5); border-radius: 50%; width: 2.5rem; height: 2.5rem; background-size: 50%; }
        .carousel-indicators { margin-bottom: 0.5rem; }
        .carousel-indicators [data-bs-target] { background-color: var(--accent); }

        /* ETIQUETAS SOBRE IMAGEN */
        .badge-category { position: absolute; top: 1rem; left: 1rem; background: rgba(255,255,255,0.9); backdrop-filter: blur(4px); color: var(--ink); font-size: 0.7rem; font-weight: 700; padding: 4px 10px; border-radius: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); text-transform: uppercase; z-index: 10; }
        .badge-type { position: absolute; top: 1rem; right: 1rem; background: var(--ink); color: white; font-size: 0.7rem; font-weight: 700; padding: 4px 10px; border-radius: 20px; z-index: 10; }

        .card-body-content { padding: 1.5rem; display: flex; flex-direction: column; flex-grow: 1; }
        .card-title { font-size: 1.1rem; font-weight: 700; color: var(--ink); margin-bottom: 0.5rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.3; }
        .card-desc { font-size: 0.85rem; color: var(--ink-3); margin-bottom: 1rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; flex-grow: 1; }
        
        .card-footer-box { display: flex; justify-content: space-between; align-items: flex-end; margin-top: auto; padding-top: 1rem; border-top: 1px dashed var(--border); }
        .price-label { font-size: 0.7rem; text-transform: uppercase; font-weight: 700; color: var(--ink-4); letter-spacing: 0.05em; display: block; }
        .price-value { font-size: 1.6rem; font-weight: 800; color: var(--accent); line-height: 1; font-family: 'DM Mono', monospace; }
        
        .btn-action { background: var(--surface-2); border: 1px solid var(--border); color: var(--ink); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: 0.2s; }
        .product-card:hover .btn-action { background: var(--accent); color: white; border-color: var(--accent); }

        .skeleton { background: #e2e8f0; border-radius: 8px; animation: pulse 1.5s infinite ease-in-out; }
        @keyframes pulse { 0% { opacity: 1; } 50% { opacity: 0.4; } 100% { opacity: 1; } }
    </style>
</head>
<body>

<div class="hero-header">
    <h1 class="hero-title">Nuestro Catálogo</h1>
    <p class="hero-subtitle">Explora nuestros productos y servicios. Encuentra lo que necesitas fácilmente.</p>
</div>

<div class="search-container">
    <i class="fas fa-search"></i>
    <input type="text" id="searchInput" class="search-input" placeholder="Buscar por nombre, descripción o código..." onkeyup="if(event.key === 'Enter') cargarCatalogo()">
    <button class="search-btn" onclick="cargarCatalogo()">Buscar</button>
</div>

<div class="catalog-container">
    <div id="catalogGrid" class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const API = 'TiendaController.php';

    $(document).ready(() => {
        cargarCatalogo();
    });

    async function cargarCatalogo() {
        const grid = document.getElementById('catalogGrid');
        const buscar = document.getElementById('searchInput').value;
        
        grid.innerHTML = Array(8).fill(`
            <div class="col">
                <div class="product-card" style="pointer-events:none;">
                    <div class="card-img-wrapper skeleton" style="border-radius:12px 12px 0 0;"></div>
                    <div class="card-body-content">
                        <div class="skeleton mb-2" style="height:20px; width:80%;"></div>
                        <div class="skeleton mb-4" style="height:15px; width:50%;"></div>
                        <div class="skeleton mt-auto" style="height:30px; width:40%;"></div>
                    </div>
                </div>
            </div>
        `).join('');

        try {
            const payload = { action: 'get_catalogo', buscar: buscar };
            const res = await fetch(API, { method:'POST', body: JSON.stringify(payload) });
            const json = await res.json();
            
            if (json.success) renderizarProductos(json.data);
            else mostrarVacio("Ocurrió un error al cargar el catálogo.");
        } catch (e) {
            mostrarVacio("Error de conexión. Intenta nuevamente.");
        }
    }

    function renderizarProductos(productos) {
        const grid = document.getElementById('catalogGrid');
        
        if (!productos || productos.length === 0) {
            mostrarVacio("No encontramos ningún producto con esa búsqueda.");
            return;
        }

        let html = '';
        productos.forEach(p => {
            const catNombre = p.categoria_nombre || 'General';
            const precio = fmtNum(p.precio_venta_base);
            const tipoIcon = p.tipo_item === 'Servicio' ? '<i class="fas fa-hand-holding-heart"></i>' : '<i class="fas fa-box"></i>';
            const desc = p.descripcion || 'Sin descripción disponible.';

            // LÓGICA DE IMÁGENES Y CARRUSEL
            let imagenesHtml = '';
            
            if (p.imagenes && p.imagenes.length > 1) {
                // TIENE MULTIPLES FOTOS -> Pintamos Carrusel Bootstrap
                let indicators = '';
                let items = '';
                
                p.imagenes.forEach((imgBase64, index) => {
                    const active = index === 0 ? 'active' : '';
                    indicators += `<button type="button" data-bs-target="#carousel-${p.id}" data-bs-slide-to="${index}" class="${active}"></button>`;
                    items += `<div class="carousel-item ${active}"><img src="${imgBase64}" loading="lazy" alt="Foto ${index+1}"></div>`;
                });

                // NOTA: onclick="event.stopPropagation()" evita que al darle click a las flechas del carrusel, se abra el producto.
                imagenesHtml = `
                    <div id="carousel-${p.id}" class="carousel slide card-carousel" data-bs-interval="false" onclick="event.stopPropagation()">
                        <div class="carousel-indicators">${indicators}</div>
                        <div class="carousel-inner">${items}</div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carousel-${p.id}" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carousel-${p.id}" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>
                `;
            } else if (p.imagenes && p.imagenes.length === 1) {
                // SOLO TIENE 1 FOTO -> Imagen Estática
                imagenesHtml = `<img src="${p.imagenes[0]}" class="static-img" loading="lazy" alt="${p.nombre}">`;
            } else {
                // NO TIENE FOTOS -> Placeholder
                imagenesHtml = `<img src="https://via.placeholder.com/400x400.png?text=Sin+Imagen" class="static-img">`;
            }

            // DIBUJAR TARJETA
            html += `
                <div class="col">
                    <div class="product-card" onclick="verDetalle(${p.id})">
                        <div class="card-img-wrapper">
                            <span class="badge-category">${catNombre}</span>
                            <span class="badge-type" title="Tipo: ${p.tipo_item}">${tipoIcon}</span>
                            ${imagenesHtml}
                        </div>
                        <div class="card-body-content">
                            <h3 class="card-title" title="${p.nombre}">${p.nombre}</h3>
                            <p class="card-desc">${desc}</p>
                            
                            <div class="card-footer-box">
                                <div>
                                    <span class="price-label">Precio Final</span>
                                    <span class="price-value">${precio}</span>
                                </div>
                                <div class="btn-action">
                                    <i class="fas fa-shopping-cart"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });

        grid.innerHTML = html;
    }

    function mostrarVacio(mensaje) {
        document.getElementById('catalogGrid').innerHTML = `
            <div class="col-12">
                <div class="empty-state">
                    <i class="fas fa-search-minus"></i>
                    <h3>¡Ups!</h3>
                    <p>${mensaje}</p>
                    <button class="btn btn-outline-primary mt-3 rounded-pill px-4" onclick="document.getElementById('searchInput').value=''; cargarCatalogo();">Ver todo el catálogo</button>
                </div>
            </div>
        `;
    }

    function verDetalle(id) {
        console.log("Clic en producto ID:", id);
        window.location.href = `Detalle_Producto.php?id=${id}` 
    }

    function fmtNum(n) { 
        return '$' + (parseFloat(n)||0).toLocaleString('es-CO', { minimumFractionDigits: 0, maximumFractionDigits: 0 }); 
    }
</script>
</body>
</html>