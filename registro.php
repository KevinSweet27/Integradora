<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro | Pediatalk</title>
    <style>
        /* --- Estilos Generales del Cuerpo --- */
body {
    font-family: 'Arial', sans-serif;
    /* Un fondo con un degradado suave */
    background: linear-gradient(120deg, #ffffffff 0%, #ffffffff 100%);
    /* Centramos todo el contenido */
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh; /* Alto mínimo para centrar verticalmente */
    margin: 0;
}

/* --- Contenedor Principal del Formulario --- */
.register-container {
    background-color: #ffffff;
    padding: 2.5rem; /* Espaciado interno */
    border-radius: 15px; /* Esquinas redondeadas */
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.6); /* Sombra suave */
    max-width: 400px; /* Ancho máximo */
    width: 100%;
    box-sizing: border-box; /* Para que el padding no afecte el ancho */
}

/* --- Título "Registro" --- */
.register-container h2 {
    text-align: center;
    color: #333;
    margin-top: 0;
    margin-bottom: 2rem;
    font-size: 2rem; /* Tamaño de fuente más grande */
}

/* --- Grupo de Label + Input --- */
/* (Recomiendo agrupar cada label y su input en un div) */
.input-group {
    margin-bottom: 1.5rem;
    position: relative;
}

/* --- Estilos de las Etiquetas (Usuario, Correo, etc.) --- */
.input-group label {
    display: block;
    margin-bottom: 0.5rem;
    color: #555;
    font-weight: 600;
}

/* --- Estilos de los Campos de Texto --- */
.input-group input {
    width: 100%;
    padding: 0.8rem;
    border: 1px solid #ddd;
    border-radius: 8px;
    box-sizing: border-box; /* Importante para el padding */
    font-size: 1rem;
    transition: border-color 0.3s, box-shadow 0.3s;
}

/* Efecto al hacer clic (focus) en un campo */
.input-group input:focus {
    outline: none; /* Quita el borde azul feo de Chrome */
    border-color: #4789f4ff; /* Color del borde al seleccionar */
    box-shadow: 0 0 5px rgba(133, 133, 253, 0.5); /* Sombra suave */
}

/* --- Estilo del Botón "Registrar" --- */
.register-btn {
    width: 100%;
    padding: 0.9rem;
    border: none;
    border-radius: 8px;
    background: linear-gradient(120deg, #0177b6 100%);
    color: white;
    font-size: 1.1rem;
    font-weight: bold;
    cursor: pointer;
    transition: transform 0.2s, box-shadow 0.2s;
}

/* Efecto al pasar el mouse sobre el botón */
.register-btn:hover {
    transform: translateY(-2px); /* Eleva el botón ligeramente */
    box-shadow: 0 5px 15px rgba(51, 89, 194, 0.4);
}

/* --- Enlace inferior "Ya tienes cuenta" --- */
.login-link {
    text-align: center;
    margin-top: 1.5rem;
    color: #777;
}

.login-link a {
    color: #377affff;
    text-decoration: none;
    font-weight: bold;
}

.login-link a:hover {
    text-decoration: underline;
}
    </style>
</head>
<body>
    <div class="register-section">
        

            
           

            
        </form>
    </div>
</body>
<body>

    <div class="register-container">
        <h2>Registro</h2>
        <?php if (isset($_GET['error'])) { ?>
            <p class="error"><?php echo htmlspecialchars($_GET['error']); ?></p>
        <?php } ?>
        <?php if (isset($_GET['success'])) { ?>
            <p class="success"><?php echo htmlspecialchars($_GET['success']); ?></p>
        <?php } ?>
        <form action="procesar_registro.php" method="POST">

            <div class="input-group">
            <label for="Usuario">Usuario</label>
            <input type="text" name="Usuario" placeholder="Usuario" required>
            </div>
            
            <div class="input-group">
            <label for="Usuario">Correo</label>
            <input type="email" name="Correo" placeholder="Correo electronico" required>
            </div>
            
            <div class="input-group">
            <label for="contrasena">Contraseña</label>
            <input type="password" name="contrasena" placeholder="Contraseña" required>
            </div>
            
            <div class="input-group">
            <label for="Nombre">Nombre</label>
            <input type="text" name="Nombre" placeholder="Nombre" required>
            </div>
            
           <button type="submit" class="register-btn">Registrar</button>
           <p class="login-link">¿Ya tienes cuenta? <a  href="inicio de sesion.php"> Inicia sesión</a></p>
            
        </form>
    
    </div>

</body>
</html>