<?php
session_start();
if (isset($_SESSION['id_usuario'])) {
    header("Location:Perfiles Usuarios.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pediatalk | Iniciar Sesión</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* ... (Mismo CSS que ya tienes, no cambia nada) ... */
        :root {
            --primary-color: #0077b6;
            --primary-hover: #005f8c;
            --bg-light: #f0f8ff;
            --text-dark: #333;
            --white: #ffffff;
            --gray-input: #f9f9f9;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* HEADER */
        .header {
            background-color: var(--white);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 40px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            height: 70px;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-sizing: border-box;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--primary-color);
            font-weight: 700;
            font-size: 22px;
        }
        .logo img { width: 45px; }

        .back-link {
            text-decoration: none;
            color: #666;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: color 0.3s;
        }
        .back-link:hover { color: var(--primary-color); }

        /* MAIN CONTAINER */
        .main-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 100px 20px 40px; 
        }

        .login-card {
            background-color: var(--white);
            width: 100%;
            max-width: 900px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
            display: flex;
            min-height: 550px;
        }

        .image-side {
            flex: 1;
            background-color: #e3f2fd;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .image-side img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }
        
        .image-side:hover img { transform: scale(1.03); }

        .form-side {
            flex: 1;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header { text-align: center; margin-bottom: 30px; }
        .form-header h2 { color: var(--primary-color); font-size: 28px; margin: 0; }
        .form-header p { color: #888; font-size: 14px; margin-top: 10px; }

        /* INPUTS */
        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; margin-bottom: 8px; font-weight: 500; font-size: 14px; color: #555; }
        .input-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: var(--gray-input);
            font-size: 14px;
            box-sizing: border-box;
            transition: all 0.3s;
        }
        .input-group input:focus {
            background-color: #fff;
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 119, 182, 0.1);
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
            margin-top: 10px;
        }
        .btn-submit:hover { background-color: var(--primary-hover); transform: translateY(-2px); }

        .extra-links {
            margin-top: 20px;
            text-align: center;
            font-size: 13px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .extra-links a { color: var(--primary-color); text-decoration: none; font-weight: 500; }
        .extra-links a:hover { text-decoration: underline; }

        /* ALERTS */
        .alert { padding: 12px 15px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; display: flex; align-items: center; gap: 10px; animation: fadeIn 0.5s forwards; }
        .alert img { width: 20px; height: 20px; }
        .alert-error { background-color: #ffebee; color: #c62828; border: 1px solid #ffcdd2; }
        .alert-success { background-color: #e8f5e9; color: #2e7d32; border: 1px solid #c8e6c9; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }

        @media (max-width: 768px) {
            .login-card { flex-direction: column; max-width: 400px; }
            .image-side { height: 200px; }
            .form-side { padding: 30px; }
        }
    </style>
</head>
<body>

    <div class="header">
        <a href="inicio.php" class="logo">
            <img src="../assets/logo.png" alt="Logo" onerror="this.src='https://img.icons8.com/color/48/heart-health.png'">
            <span>Pediatalk</span>
        </a>
        <a href="inicio.php" class="back-link">&#8592; Volver al inicio</a>
    </div>

    <div class="main-container">
        <div class="login-card">
            <div class="image-side">
                <img src="../assets/publicidad2.png" alt="Bienvenido" onerror="this.style.display='none'; this.parentElement.style.backgroundColor='#c6e2f5'">
            </div>

            <div class="form-side">
                <div class="form-header">
                    <h2>¡Bienvenido de nuevo!</h2>
                    <p>Ingresa tus credenciales para acceder.</p>
                </div>

                <div id="alert-container">
                    <?php if (isset($_GET['error'])) { ?>
                        <div class="alert alert-error">
                            <img src="https://img.icons8.com/ios-filled/50/error.png" alt="x">
                            <span><?php echo htmlspecialchars($_GET['error']); ?></span>
                        </div>
                    <?php } ?>
                    <?php if (isset($_GET['success'])) { ?>
                        <div class="alert alert-success">
                            <img src="https://img.icons8.com/ios-filled/50/checked.png" alt="ok">
                            <span><?php echo htmlspecialchars($_GET['success']); ?></span>
                        </div>
                    <?php } ?>
                </div>

                <form action="validar_login.php" method="POST">
                    <div class="input-group">
                        <label for="Usuario">Nombre de Usuario</label>
                        <input type="text" name="Usuario" id="Usuario" placeholder="Ej. usuario123" required>
                    </div>

                    <div class="input-group">
                        <label for="contraseña">Contraseña</label>
                        <input type="password" name="contrasena" id="contraseña" placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="btn-submit">Ingresar</button>

                    <div class="extra-links">
                        <a href="recuperar_contraseña.php">¿Olvidaste tu contraseña?</a>
                        <span>¿Aún no tienes cuenta? <a href="registro.php">Regístrate aquí</a></span>
                        <a href="../Admin/Inicio_sesion_admin.php" style="font-size: 11px; color:#999; margin-top:10px;">Acceso Administrativo</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const alertContainer = document.getElementById('alert-container');
        if (alertContainer && alertContainer.children.length > 0) {
            setTimeout(() => {
                alertContainer.style.transition = "opacity 0.5s ease";
                alertContainer.style.opacity = "0";
                setTimeout(() => alertContainer.remove(), 500);
            }, 5000);
        }
    </script>
</body>
</html>