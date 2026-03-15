<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            background: linear-gradient(135deg, #f0ebf8 0%, #e0d4f5 100%); 
            font-family: 'Inter', sans-serif; 
            height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
        }
        .login-card { 
            background: white; 
            border-radius: 20px; 
            box-shadow: 0 15px 35px rgba(103, 58, 183, 0.1); 
            overflow: hidden; 
            width: 100%; 
            max-width: 400px; 
            padding: 40px; 
        }
        .brand-icon { 
            width: 60px; 
            height: 60px; 
            background: #673ab7; 
            color: white; 
            border-radius: 15px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 28px; 
            margin: 0 auto 20px; 
        }
        .form-control { 
            background-color: #f8f9fa; 
            border: 1px solid #e9ecef; 
            padding: 12px 15px; 
            border-radius: 10px; 
        }
        .form-control:focus { 
            border-color: #673ab7; 
            box-shadow: 0 0 0 3px rgba(103, 58, 183, 0.1); 
            background-color: white; 
        }
        .btn-primary { 
            background-color: #673ab7; 
            border: none; 
            padding: 12px; 
            border-radius: 10px; 
            font-weight: 600; 
            transition: all 0.3s ease; 
        }
        .btn-primary:hover { 
            background-color: #5e35b1; 
            transform: translateY(-2px); 
            box-shadow: 0 5px 15px rgba(103, 58, 183, 0.3); 
        }
    </style>
</head>
<body>

<div class="login-card text-center">
    <div class="brand-icon">
        <i class="fas fa-clipboard-check"></i>
    </div>
    <h3 class="fw-bold mb-1 text-dark">Bienvenido</h3>
    <p class="text-muted mb-4 small">Ingresa tus datos para continuar</p>

    <form id="loginForm" onsubmit="realizarLogin(event)">
        <div class="mb-3 text-start">
            <label class="form-label fw-semibold text-secondary small">Número de Documento</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="fas fa-id-card text-muted"></i></span>
                <input type="text" class="form-control border-start-0" id="documento" required placeholder="Ej. 123456789">
            </div>
        </div>

        <div class="mb-4 text-start">
            <label class="form-label fw-semibold text-secondary small">Contraseña</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                <input type="password" class="form-control border-start-0" id="password" required placeholder="••••••••">
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 mb-3" id="btnLogin">
            Ingresar <i class="fas fa-arrow-right ms-2"></i>
        </button>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    async function realizarLogin(e) {
        e.preventDefault();
        
        const btn = $('#btnLogin');
        const originalText = btn.html();
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Verificando...');

        const data = {
            action: 'login',
            documento: $('#documento').val(),
            password: $('#password').val()
        };

        try {
            const res = await fetch('auth.php', { // Apunta al controlador que creamos arriba
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            
            const json = await res.json();

            if (json.success) {
                Swal.fire({
                    icon: 'success',
                    title: json.mensaje,
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    // Redirigir a la página correspondiente según su rol
                    window.location.href = json.redirect;
                });
            } else {
                Swal.fire('Error', json.error, 'error');
                btn.prop('disabled', false).html(originalText);
            }
        } catch (error) {
            Swal.fire('Error', 'No se pudo conectar al servidor.', 'error');
            btn.prop('disabled', false).html(originalText);
        }
    }
</script>

</body>
</html>