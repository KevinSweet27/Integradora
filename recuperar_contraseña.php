<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperación de Contraseña - Pediatalk</title>
    
    <style>
        /* --- Estilos Generales --- */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f6; /* Un fondo gris muy claro */
            margin: 0;
            padding: 0;
        }

        /* --- Estilos del Header (Barra Superior) --- */
        header {
            background-color: #e0f2f7; /* Azul claro de tu imagen */
            padding: 10px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #cce7f1;
        }
        
        .header-left, .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .logo {
            font-weight: bold;
            font-size: 1.2em;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .contact-info {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #333;
        }
        
        .admin-link {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
        }

        /* --- Estilos del Contenedor Principal --- */
        .main-container {
            display: flex;
            width: 90%;
            max-width: 1000px;
            margin: 50px auto; /* Centrado y con espacio superior */
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        /* --- Panel Izquierdo (Promo) --- */
        .left-panel {
            flex: 1;
            background-color: #5d5de2; /* Azul/morado de tu imagen */
            color: white;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .left-panel h2 {
            font-size: 2em;
            margin-top: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .left-panel ul {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }

        .left-panel li {
            font-size: 1.1em;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .left-panel .promo-image {
            width: 100%;
            border-radius: 8px;
            margin-top: 20px;
        }

        .left-panel .promo-button {
            background-color: #7b2cbf; /* Morado del botón */
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            text-align: center;
            margin-top: 20px;
            text-transform: uppercase;
        }

        /* --- Panel Derecho (Formulario) --- */
        .right-panel {
            flex: 1.2; /* Un poco más ancho que el izquierdo */
            padding: 40px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .right-panel h2 {
            font-size: 2em;
            color: #333;
            margin-top: 0;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1em;
            box-sizing: border-box; /* Para que el padding no afecte el ancho */
        }
        
        .submit-button {
            background-color: #f0f0f0;
            color: #333;
            border: 1px solid #ccc;
            padding: 12px 30px;
            border-radius: 5px;
            font-size: 1em;
            font-weight: bold;
            cursor: pointer;
            align-self: flex-end; /* Alinea el botón a la derecha */
            margin-top: 10px;
    }

    /* --- Estilos para Responsividad (móvil) --- */
    @media (max-width: 800px) {
        header {
            flex-direction: column;
            gap: 10px;
            padding: 20px;
        }
        .main-container {
            flex-direction: column;
            width: 95%;
            margin: 20px auto;
        }
        .right-panel {
            padding: 40px 30px;
        }
    }

    .form-group {
        /* Asegúrate de que el form-group no sea 'static' si el wrapper de abajo no funciona */
        margin-bottom: 20px; /* Añadido para espaciar */
    }
    
    /* Nuevo: Contenedor para el input y el icono */
    .password-wrapper {
        position: relative;
        width: 100%;
    }

    /* Ajusta tu input para que no se sobreponga al icono */
    .password-wrapper input {
        width: 100%;
        padding-right: 40px; /* Espacio para el icono */
        box-sizing: border-box; /* Importante */
    }

    /* Nuevo: Estilo del icono del ojo */
    .toggle-password {
        position: absolute;
        top: 50%;
        right: 10px;
        transform: translateY(-50%);
        cursor: pointer;
        width: 24px; /* Tamaño del icono */
        height: 24px; /* Tamaño del icono */
    }
    body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #ffffff;
        }
        .header {
            background-color: #c6e2f5;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 20px;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .logo img {
            width: 60px;
        }
        .contact-section {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .contact-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 16px;
        }
        .contact-item img {
            width: 24px;
        }
        .admin-section {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .admin-section img {
            width: 24px;
        }
        .admin-section .label {
            font-weight: bold;
        }
        .logout {
            font-size: 12px;
            text-align: center;
        }
        .content {
            display: flex;
            gap: 40px;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            flex-wrap: wrap;
        }
        .promo-section {
            width: 300px;
            text-align: center;
        }
        .promo-section img {
            width: 100%;
            border-radius: 10px;
        }
        .promo-section h3 {
            margin: 10px 0;
        }
        .promo-section h2 {
            color: #0077b6;
        }
        .login-section {
            max-width: 350px;
            width: 100%;
        }
        .login-section h2 {
            margin-bottom: 20px;
            color: #0077b6;
        }
        .login-section input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 16px;
        }
        .login-section button {
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            background-color: #0077b6;
            color: white;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
            width: 100%;
            transition: background-color 0.3s;
        }
        .login-section button:hover {
            background-color: #005f8c;
        }
        .login-section a {
            font-size: 14px;
            text-decoration: none;
            color: #0077b6;
            display: block;
            margin-top: 10px;
            text-align: center;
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
        .error img {
            width: 20px;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        a {
            text-decoration: none;
            color: #0077b6;
            font-weight: bold;
        }
        @media screen and (max-width: 768px) {
            .content {
                flex-direction: column;
            }
        }
</style>
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">
            <a href="inicio.php"><img src="../assets/logo.png" alt="Logo"></a>
            <span style="font-size: 20px; font-weight: bold;">Pediatalk</span>
        </div>
        <div class="contact-section">
            <div class="contact-item">
                <a href="https://mail.google.com/mail/u/0/?ogbl#inbox" target="_blank">
                    <img src="https://img.icons8.com/ios-filled/50/send-mass-email.png" alt="correo">
                </a>
                <span>Pediatalk@gmail.co</span>
            </div>
            <div class="contact-item">
                <img src="https://img.icons8.com/fluency/48/marker.png" alt="ubicación">
                <a href="Ubicacion sin login.html">Ubicación</a>
            </div>
            <div class="contact-item">
                <a href="https://web.whatsapp.com/" target="_blank">
                    <img src="https://img.icons8.com/ios-filled/50/whatsapp.png" alt="WhatsApp">
                </a>
                <span>442-679-9313</span>
            </div>
        </div>
        <div class="admin-section"></div>
    </div>

    <main class="main-container">

        <div class="left-panel">
            <ul>
                <img src="../assets/publicidad4.png">
            </ul>
        </div>

<form action="conexionBD_recuperar.php" method="POST" id="recovery-form">
    <div class="right-panel">
        <h2>Recuperación de contraseña</h2>
        
        <div class="error" id="js-error" style="display:none; color: red; margin-bottom: 15px;"></div>

        <div class="form-group">
            <label for="usuario">Ingresa el usuario</label>
            <input type="text" name="Usuario" placeholder="Usuario" required>
        </div>
        
        <div class="form-group">
            <label for="contraseña">Ingresa su nueva contraseña</label>
            <div class="password-wrapper">
                <input type="password" id="contraseña" name="contraseña" required>
                
                <img src="https://img.icons8.com/material-outlined/24/000000/invisible.png" 
                     class="toggle-password" 
                     alt="Mostrar contraseña">
            </div>
        </div>

        <div class="form-group">
            <label for="password_confirmar">Confirma tu contraseña</label>
            <div class="password-wrapper">
                <input type="password" id="password_confirmar" name="password_confirmar" required>

                <img src="https://img.icons8.com/material-outlined/24/000000/invisible.png" 
                     class="toggle-password" 
                     alt="Mostrar contraseña">
            </div>
        </div>

        <button type="submit" style="padding: 10px 20px; font-size: 16px;">Ingresar</button>
        <p><a href="inicio de sesion.php">¿Recuerdas tu contraseña? Inicia sesión</a></p>
    </div>
</form>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        
        // --- FUNCIONALIDAD 1: VERIFICAR CONTRASEÑAS ---
        const form = document.getElementById('recovery-form');
        const pass1 = document.getElementById('contraseña');
        const pass2 = document.getElementById('password_confirmar');
        const jsErrorDiv = document.getElementById('js-error');
        
        form.addEventListener('submit', function(event) {
            jsErrorDiv.style.display = 'none';

            if (pass1.value !== pass2.value) {
                event.preventDefault(); 
                jsErrorDiv.textContent = 'Las contraseñas no coinciden. Por favor, inténtalo de nuevo.';
                jsErrorDiv.style.display = 'block';
                
                const successMsg = document.getElementById('success-message');
                if (successMsg) {
                    successMsg.style.display = 'none';
                }
            }
        });


        // --- FUNCIONALIDAD 2: MOSTRAR/OCULTAR CONTRASEÑA (LÓGICA CORREGIDA) ---
        const toggleIcons = document.querySelectorAll('.toggle-password');
        
        // Estas son las URL de tus iconos
        const iconShow = "https://img.icons8.com/material-outlined/24/000000/visible.png"; // Ojo abierto
        const iconHide = "https://img.icons8.com/material-outlined/24/000000/invisible.png"; // Ojo tachado

        toggleIcons.forEach(icon => {
            icon.addEventListener('click', function() {
                const input = this.previousElementSibling; 
                
                if (input.type === 'password') {
                    // Si está OCULTO (password), mostrarlo (text)
                    input.type = 'text';
                    // CAMBIO AQUÍ: Mostrar el icono de "ojo abierto"
                    this.src = iconShow; 
                    this.alt = "Ocultar contraseña";
                } else {
                    // Si está VISIBLE (text), ocultarlo (password)
                    input.type = 'password';
                    // CAMBIO AQUÍ: Mostrar el icono de "ojo tachado"
                    this.src = iconHide; 
                    this.alt = "Mostrar contraseña";
                }
            });
        });

    });
</script>
        </div>

    </main>

</body>
</html>