<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro | Pediatalk - Administrador</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #ffffff;
            margin: 0;
        }
        .register-section {
            max-width: 400px;
            margin: 50px auto;
            padding: 30px;
            border: 1px solid #ccc;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .register-section h2 {
            color: #0077b6;
            margin-bottom: 20px;
        }
        .register-section input {
            width: 100%;
            padding: 10px;
            margin: 8px 0 16px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 16px;
        }
        .register-section button {
            padding: 12px;
            background-color: #0077b6;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s;
        }
        .register-section button:hover {
            background-color: #005f8c;
        }
        .error {
            background-color: #ffe6e6;
            color: #d32f2f;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            opacity: 0;
            animation: fadeIn 0.5s forwards;
        }
        .success {
            background-color: #e6ffed;
            color: #2e7d32;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            opacity: 0;
            animation: fadeIn 0.5s forwards;
        }
        .error img, .success img {
            width: 20px;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeOut {
            from { opacity: 1; transform: translateY(0); }
            to { opacity: 0; transform: translateY(-10px); }
        }
        a {
            text-decoration: none;
            color: #0077b6;
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="register-section">
        <h2>Registro - Administrador</h2>
        <?php if (isset($_GET['error'])) { ?>
            <div class="error" id="error-message">
                <img src="https://img.icons8.com/ios-filled/50/error.png" alt="Error">
                <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php } ?>
        <?php if (isset($_GET['success'])) { ?>
            <div class="success" id="success-message">
                <img src="https://img.icons8.com/ios-filled/50/checked.png" alt="Success">
                <?php echo htmlspecialchars($_GET['success']); ?>
            </div>
        <?php } ?>
        <form action="procesar_registro_admin.php" method="POST">
            <label for="Usuario">Usuario</label>
            <input type="text" name="Usuario" placeholder="Usuario" required>
            <label for="contrasena">Contraseña</label>
            <input type="password" name="contrasena" placeholder="Contraseña" required>
            <label for="Nombre">Nombre</label>
            <input type="text" name="Nombre" placeholder="Nombre" required>
            <button type="submit">Registrar</button>
            <a href="inicio_sesion_admin.php">¿Ya tienes cuenta? Inicia sesión</a>
        </form>
    </div>
    <script>
        // Ocultar mensajes de error o éxito después de 5 segundos
        const errorMessage = document.getElementById('error-message');
        const successMessage = document.getElementById('success-message');
        if (errorMessage) {
            setTimeout(() => {
                errorMessage.style.animation = 'fadeOut 0.5s forwards';
                setTimeout(() => errorMessage.remove(), 500);
            }, 5000);
        }
        if (successMessage) {
            setTimeout(() => {
                successMessage.style.animation = 'fadeOut 0.5s forwards';
                setTimeout(() => successMessage.remove(), 500);
            }, 5000);
        }
    </script>
</body>
</html>