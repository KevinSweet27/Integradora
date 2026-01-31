<?php
session_start();
if (isset($_SESSION['admin_id'])) {
    header("Location: Menu Admin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pediatalk | Admin Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #023e8a;
            --primary-light: #0077b6;
            --bg-color: #f0f4f8;
            --white: #ffffff;
            --text-dark: #333;
            --error-bg: #ffebee;
            --error-text: #c62828;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-dark);
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* HEADER */
        .header {
            background-color: var(--white);
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 40px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 100;
            box-sizing: border-box;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--primary-light);
            font-weight: 700;
            font-size: 20px;
        }
        .logo img { width: 45px; }

        .btn-home {
            text-decoration: none;
            color: #666;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: color 0.3s;
        }
        .btn-home:hover { color: var(--primary); }

        /* CONTENT */
        .content {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 100px 20px 20px;
        }

        .login-card {
            background-color: var(--white);
            width: 100%;
            max-width: 400px;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            text-align: center;
            border-top: 5px solid var(--primary);
        }

        .admin-icon {
            width: 70px;
            height: 70px;
            background-color: #e3f2fd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        .admin-icon img { width: 35px; }

        .login-card h2 { margin: 0 0 10px; color: var(--primary); font-size: 24px; }
        .login-card p { margin: 0 0 30px; color: #888; font-size: 14px; }

        .form-group { margin-bottom: 20px; text-align: left; }
        .form-group label { display: block; margin-bottom: 8px; font-size: 13px; font-weight: 500; color: #555; }
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            box-sizing: border-box;
            background-color: #f9f9f9;
            transition: all 0.3s;
        }
        .form-group input:focus {
            background-color: #fff;
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(2, 62, 138, 0.1);
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background-color: var(--primary);
            color: white;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
            margin-top: 10px;
        }
        button:hover { background-color: #002855; transform: translateY(-2px); }

        .back-link { display: block; margin-top: 25px; font-size: 13px; color: #666; text-decoration: none; }
        .back-link:hover { color: var(--primary); text-decoration: underline; }

        /* ALERTS */
        .alert { padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; display: flex; align-items: center; gap: 10px; text-align: left; animation: fadeIn 0.4s ease; }
        .error { background-color: var(--error-bg); color: var(--error-text); border: 1px solid #ffcdd2; }
        .success { background-color: #e8f5e9; color: #2e7d32; border: 1px solid #c8e6c9; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

    <div class="header">
        <a href="../Cliente/inicio.php" class="logo">
            <img src="../assets/logo.png" alt="Logo" onerror="this.src='https://img.icons8.com/color/48/heart-health.png'">
            <span>Pediatalk</span>
        </a>
        <a href="../cliente/inicio.php" class="btn-home">
            <img src="https://img.icons8.com/ios-filled/50/home.png" style="width: 18px; opacity: 0.6;">
            Volver al inicio
        </a>
    </div>

    <div class="content">
        <div class="login-card">
            <div class="admin-icon">
                <img src="https://img.icons8.com/fluency/96/security-shield-green.png" alt="Admin Shield">
            </div>

            <h2>Administrador</h2>
            <p>Acceso restringido al panel de control</p>

            <div id="alert-container">
                <?php if (isset($_GET['error'])) { ?>
                    <div class="alert error">
                        <img src="https://img.icons8.com/ios-filled/50/error.png" style="width:16px;">
                        <span><?php echo htmlspecialchars($_GET['error']); ?></span>
                    </div>
                <?php } ?>
                <?php if (isset($_GET['success'])) { ?>
                    <div class="alert success">
                        <img src="https://img.icons8.com/ios-filled/50/checked.png" style="width:16px;">
                        <span><?php echo htmlspecialchars($_GET['success']); ?></span>
                    </div>
                <?php } ?>
            </div>

            <form action="validar_admin.php" method="POST">
                <div class="form-group">
                    <label for="Usuario">Usuario Administrativo</label>
                    <input type="text" id="Usuario" name="Usuario" placeholder="Ej. admin_gerente" required>
                </div>

                <div class="form-group">
                    <label for="contraseña">Contraseña</label>
                    <input type="password" id="contraseña" name="contrasena" placeholder="••••••••" required>
                </div>

                <button type="submit">Ingresar al Panel</button>
            </form>

            <a href="../Cliente/Inicio de sesion.php" class="back-link">
                ¿No eres administrador? Inicia sesión como usuario
            </a>
        </div>
    </div>

    <script>
        const alertContainer = document.getElementById('alert-container');
        if (alertContainer && alertContainer.children.length > 0) {
            setTimeout(() => {
                alertContainer.style.transition = "opacity 0.5s ease";
                alertContainer.style.opacity = "0";
                setTimeout(() => alertContainer.innerHTML = "", 500);
            }, 5000);
        }
    </script>
</body>
</html>