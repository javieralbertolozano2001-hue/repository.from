<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard bd</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { height: 100vh; overflow: hidden; display: flex; font-family: 'Segoe UI', sans-serif; }
        .sidebar { width: 260px; background: #111827; color: #fff; display: flex; flex-direction: column; flex-shrink: 0; }
        .brand { padding: 20px; font-weight: bold; font-size: 1.2rem; border-bottom: 1px solid #374151; display:flex; align-items:center; gap:10px; }
        .menu { flex: 1; padding: 15px; overflow-y: auto; }
        .nav-link:hover, .nav-link:focus { background: #374151; }
        .footer { padding: 15px; border-top: 1px solid #374151; }
        .content { flex: 1; background: #f3f4f6; position: relative; }
        iframe { width: 100%; height: 100%; border: none; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="brand"><i class="fas fa-database text-primary"></i> bd</div>
        <ul class="nav flex-column menu">
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Campos_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Campos
                </a>
            </li></ul>
        <div class="footer">
            <a href="../../views/admin.php" class="btn btn-outline-secondary btn-sm w-100"><i class="fas fa-arrow-left"></i> Salir</a>
        </div>
    </div>
    <div class="content">
        <iframe name="contentFrame" src="Campos_view.php"></iframe>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>