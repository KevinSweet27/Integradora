<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    session_destroy();
    header("Location: inicio de sesion.php?error=Debes iniciar sesión primero");
    exit();
}
$conn = new mysqli("localhost", "root", "", "pediatalk");

// 1. Manejo de Sesión (Seguridad + Fallback)
if (isset($_SESSION['id_usuario'])) {
    $usuario_actual_id = $_SESSION['id_usuario'];
} elseif (isset($_SESSION['id'])) {
    $usuario_actual_id = $_SESSION['id'];
} else {
    // ID de prueba si no hay login real aun
    $usuario_actual_id = 1; 
}

// 2. Procesar el envío de datos
$mensaje = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tipo = $_POST['tipo'];
    $calificacion = intval($_POST['calificacion']);
    $texto_comentario = $conn->real_escape_string($_POST['comentario']);

    if ($tipo == 'APP') {
        $aspecto = $conn->real_escape_string($_POST['aspecto']);
        $comentario_final = "[$aspecto] - " . $texto_comentario;
        
        $sql = "INSERT INTO comentarios (usuario_id, tipo, calificacion, comentario) 
                VALUES ($usuario_actual_id, 'APP', $calificacion, '$comentario_final')";
    } else {
        $pediatra_cedula = $conn->real_escape_string($_POST['pediatra_id']);
        $sql = "INSERT INTO comentarios (usuario_id, pediatra_id, tipo, calificacion, comentario) 
                VALUES ($usuario_actual_id, '$pediatra_cedula', 'PEDIATRA', $calificacion, '$texto_comentario')";
    }

    if($conn->query($sql)){
        $mensaje = "<div class='alert-success'>¡Gracias! Tu comentario ha sido enviado.</div>";
    } else {
        $mensaje = "<div class='alert-error'>Error: " . $conn->error . "</div>";
    }
}

// 3. Cargar Pediatras
$pediatras = $conn->query("SELECT cedula, nombre FROM pediatras");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comentarios y Reseñas</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        /* ESTILOS */
        body { font-family: 'Poppins', sans-serif; background-color: #f0f8ff; margin: 0; padding: 0; color: #333; }
        
        /* HEADER CON LOGO */
        .header { background: white; padding: 10px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05); height: 70px; box-sizing: border-box; }
        
        .logo { display: flex; align-items: center; gap: 10px; text-decoration: none; color: #0077b6; font-weight: 700; font-size: 20px; }
        .logo img { width: 40px; height: auto; } /* Estilo para la imagen del logo */

        .btn-volver { background: #eee; padding: 8px 15px; border-radius: 20px; text-decoration: none; color: #555; font-size: 14px; transition: 0.3s; }
        .btn-volver:hover { background: #e0e0e0; color: #333; }

        .container { max-width: 1000px; margin: 40px auto; padding: 0 20px; }
        .page-title { text-align: center; color: #0077b6; margin-bottom: 30px; }

        .grid-forms { display: flex; gap: 30px; flex-wrap: wrap; }
        
        .form-card {
            flex: 1;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            min-width: 300px;
        }

        .form-card h2 { margin-top: 0; font-size: 20px; border-bottom: 2px solid #f0f0f0; padding-bottom: 10px; margin-bottom: 20px; }
        .pediatra-title { color: #0077b6; }
        .app-title { color: #6f42c1; } 

        label { display: block; margin-bottom: 5px; font-weight: 600; font-size: 14px; color: #555; }
        select, textarea, input { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-family: inherit; }
        textarea { resize: vertical; height: 100px; }

        button { width: 100%; padding: 12px; border: none; border-radius: 8px; color: white; font-weight: bold; cursor: pointer; transition: 0.3s; font-size: 16px; }
        
        .btn-pediatra { background-color: #0077b6; }
        .btn-pediatra:hover { background-color: #005f8c; }
        
        .btn-app { background-color: #6f42c1; }
        .btn-app:hover { background-color: #5a32a3; }

        .alert-success { background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; }

    </style>
</head>
<body>

    <div class="header">
        <a href="inicio.php" class="logo">
            <img src="../assets/logo.png" alt="logo" onerror="this.src='https://img.icons8.com/color/48/heart-health.png'">
            <span>Pediatalk</span>
        </a>

        <a href="Perfiles Usuarios.php" class="btn-volver">← Volver al Perfil</a>
    </div>

    <div class="container">
        
        <?php echo $mensaje; ?>

        <h1 class="page-title">Tu opinión nos ayuda a mejorar</h1>

        <div class="grid-forms">

            <div class="form-card">
                <h2 class="pediatra-title">🩺 Calificar a un Pediatra</h2>
                <form method="POST">
                    <input type="hidden" name="tipo" value="PEDIATRA">
                    
                    <label>Selecciona al Médico:</label>
                    <select name="pediatra_id" required>
                        <option value="">-- Buscar doctor --</option>
                        <?php 
                        if ($pediatras) {
                            $pediatras->data_seek(0);
                            while($p = $pediatras->fetch_assoc()): 
                        ?>
                            <option value="<?php echo $p['cedula']; ?>"><?php echo $p['nombre']; ?></option>
                        <?php 
                            endwhile; 
                        }
                        ?>
                    </select>

                    <label>Calificación:</label>
                    <select name="calificacion">
                        <option value="5">⭐⭐⭐⭐⭐ Excelente</option>
                        <option value="4">⭐⭐⭐⭐ Muy Bueno</option>
                        <option value="3">⭐⭐⭐ Regular</option>
                        <option value="2">⭐⭐ Malo</option>
                        <option value="1">⭐ Pésimo</option>
                    </select>

                    <label>Comentarios sobre la consulta:</label>
                    <textarea name="comentario" placeholder="¿Fue puntual? ¿Fue amable? ¿Explicó bien el tratamiento?" required></textarea>

                    <button type="submit" class="btn-pediatra">Enviar Reseña al Doctor</button>
                </form>
            </div>

            <div class="form-card">
                <h2 class="app-title">📱 Calificar PediataLk Web</h2>
                <form method="POST">
                    <input type="hidden" name="tipo" value="APP">

                    <label>¿Qué aspecto quieres evaluar?</label>
                    <select name="aspecto" required>
                        <option value="Servicio General">Servicio General</option>
                        <option value="Diseño Web">Diseño de la página</option>
                        <option value="Agilidad/Velocidad">Agilidad y Velocidad</option>
                        <option value="Soporte">Atención al Cliente</option>
                    </select>

                    <label>Calificación:</label>
                    <select name="calificacion">
                        <option value="5">⭐⭐⭐⭐⭐ Excelente</option>
                        <option value="4">⭐⭐⭐⭐ Buena</option>
                        <option value="3">⭐⭐⭐ Regular</option>
                        <option value="2">⭐⭐ Mala</option>
                        <option value="1">⭐ Pésima</option>
                    </select>

                    <label>¿Qué podemos mejorar?</label>
                    <textarea name="comentario" placeholder="Ej: La página es un poco lenta, me gustaría que..." required></textarea>

                    <button type="submit" class="btn-app">Enviar Sugerencia a la App</button>
                </form>
            </div>

        </div>
    </div>

</body>
</html>