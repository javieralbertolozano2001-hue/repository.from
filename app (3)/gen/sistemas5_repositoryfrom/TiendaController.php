<?php
ob_start();
error_reporting(0);
require_once '../../app/SchemaController.php';
$db = new SchemaController();
$db->setDatabase('sistemas5_repositoryfrom');

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) $input = $_REQUEST;
$action = $input['action'] ?? '';

header('Content-Type: application/json; charset=utf-8');
try {
    $res = ['success'=>false, 'error'=>'Sin acción'];
    
    switch($action) {
        
        // ─── 1. LISTAR TODO EL CATÁLOGO ───
        case 'get_catalogo': 
            $buscar = $input['buscar'] ?? '';
            
            $where = "p.estado = 1 AND EXISTS (SELECT 1 FROM multimedia m WHERE m.producto_id = p.id AND UPPER(TRIM(m.estado)) = 'PUBLICADO')";
            
            if ($buscar !== '') {
                $b = addslashes($buscar);
                $where .= " AND (p.nombre LIKE '%$b%' OR p.descripcion LIKE '%$b%' OR p.codigo_estandar_dian LIKE '%$b%')";
            }

            $sql = "SELECT 
                        p.id, p.nombre, p.descripcion, p.precio_venta_base, p.tipo_item, p.codigo_estandar_dian,
                        c.nombre as categoria_nombre
                    FROM productos p
                    LEFT JOIN categorias c ON p.categoria_id = c.id
                    WHERE $where ORDER BY p.id DESC";
            
            $data = $db->executeSQL($sql);
            $productos = $data['data'] ?? [];

            if (!empty($productos)) {
                $ids = array_map(function($p) { return $p['id']; }, $productos);
                $ids_str = implode(',', $ids);
                $sqlImg = "SELECT producto_id, imagen FROM multimedia WHERE producto_id IN ($ids_str) AND UPPER(TRIM(estado)) = 'PUBLICADO' ORDER BY id ASC";
                $imgData = $db->executeSQL($sqlImg);

                $galeria = [];
                if (!empty($imgData['data'])) {
                    foreach ($imgData['data'] as $img) {
                        $galeria[$img['producto_id']][] = $img['imagen'];
                    }
                }
                foreach ($productos as &$p) {
                    $p['imagenes'] = $galeria[$p['id']] ?? [];
                }
            }
            
            $res = ['success' => true, 'data' => $productos];
            break;

        // ─── 2. OBTENER EL DETALLE DE UN SOLO PRODUCTO ───
        case 'get_producto_detalle':
            $id = isset($input['id']) ? (int)$input['id'] : 0;
            if ($id <= 0) throw new Exception("ID de producto no válido.");

            // Traer info general, cruzando con categoría, unidad de medida y empresa (marca)
            $sql = "SELECT 
                        p.*, 
                        c.nombre as categoria_nombre,
                        u.nombre as unidad_nombre,
                        e.nombre_comercial as empresa_nombre
                    FROM productos p
                    LEFT JOIN categorias c ON p.categoria_id = c.id
                    LEFT JOIN unidades_medida u ON p.unidad_medida_id = u.id
                    LEFT JOIN empresas e ON p.empresa_id = e.id
                    WHERE p.id = $id AND p.estado = 1";
            
            $data = $db->executeSQL($sql);
            if (empty($data['data'])) throw new Exception("El producto no existe o fue desactivado.");
            
            $producto = $data['data'][0];

            // Traer Galería de Imágenes
            $sqlImg = "SELECT imagen FROM multimedia WHERE producto_id = $id AND UPPER(TRIM(estado)) = 'PUBLICADO' ORDER BY id ASC";
            $imgData = $db->executeSQL($sqlImg);
            
            $producto['imagenes'] = [];
            if (!empty($imgData['data'])) {
                foreach ($imgData['data'] as $img) {
                    $producto['imagenes'][] = $img['imagen'];
                }
            }

            // Calcular Stock Real (Si es inventariable)
            if ($producto['controlar_stock'] == 1) {
                // Buscamos el último saldo del kardex de TODAS las bodegas sumadas
                $sqlStock = "SELECT SUM(saldo_cantidad) as total_stock 
                             FROM kardex k
                             INNER JOIN (
                                 SELECT bodega_id, MAX(id) as max_id FROM kardex 
                                 WHERE producto_id = $id GROUP BY bodega_id
                             ) ultimos ON k.id = ultimos.max_id";
                $stockData = $db->executeSQL($sqlStock);
                $producto['stock_actual'] = !empty($stockData['data']) ? (float)$stockData['data'][0]['total_stock'] : 0;
            } else {
                $producto['stock_actual'] = 'Ilimitado'; // Es un servicio
            }

            $res = ['success' => true, 'data' => $producto];
            break;
            
        default: 
            $res = ['success'=>false, 'error'=>'Acción no válida'];
    }
    
    ob_clean();
    echo json_encode($res);

} catch(Exception $e) {
    ob_clean();
    echo json_encode(['success'=>false, 'error'=>$e->getMessage()]);
}
exit;