<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    session_destroy();
    header("Location: inicio de sesion.php?error=Debes iniciar sesión primero");
    exit();
}
// Opcional: verificar sesión
if (!isset($_SESSION['Usuario'])) {
    // header("Location: inicio_sesion.php"); 
    // exit();
}

$mensaje = "";
$tipoMensaje = ""; // 'success' o 'error'

// Procesar el formulario cuando se envía
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Conexión a la base de datos
    $conn = new mysqli("localhost", "root", "", "pediatalk");

    if ($conn->connect_error) {
        die("Conexión fallida: " . $conn->connect_error);
    }

    // Recibir y limpiar datos
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $apellidos = $conn->real_escape_string($_POST['apellidos']);
    $curp = strtoupper($conn->real_escape_string($_POST['curp'])); // Forzar mayúsculas
    $edad = $conn->real_escape_string($_POST['edad']);
    $sexo = $conn->real_escape_string($_POST['sexo']);
    $estado = $conn->real_escape_string($_POST['estado']);

    // Validar que no estén vacíos (validación básica PHP)
    if (!empty($nombre) && !empty($curp)) {
        
        $sql = "INSERT INTO ninos (curp, nombre, apellidos, edad, sexo, estado) 
                VALUES ('$curp', '$nombre', '$apellidos', '$edad', '$sexo', '$estado')";

        if ($conn->query($sql) === TRUE) {
            $mensaje = "¡Niño registrado correctamente!";
            $tipoMensaje = "success";
        } else {
            $mensaje = "Error al registrar: " . $conn->error;
            $tipoMensaje = "error";
        }
    } else {
        $mensaje = "Por favor completa todos los campos obligatorios.";
        $tipoMensaje = "error";
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pediatalk | Registrar Niño</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #0077b6;
            --primary-hover: #005f8c;
            --bg-light: #f4f7f6;
            --text-dark: #333;
            --white: #ffffff;
            --success: #d4edda;
            --success-text: #155724;
            --error: #f8d7da;
            --error-text: #721c24;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-light);
            margin: 0;
            padding-top: 80px;
            color: var(--text-dark);
        }

        /* --- HEADER (Igual a los anteriores) --- */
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
            color: var(--primary);
            font-weight: 700;
            font-size: 20px;
        }
        .logo img { width: 45px; }

        .btn-close {
            text-decoration: none;
            color: #666;
            font-size: 24px;
            transition: color 0.3s;
        }
        .btn-close:hover { color: var(--text-dark); }


        /* --- CONTENEDOR DEL FORMULARIO --- */
        .main-container {
            max-width: 600px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .form-card {
            background-color: var(--white);
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        .form-title {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-title h2 {
            color: var(--primary);
            margin: 0;
            font-size: 26px;
        }
        .form-title p { color: #888; font-size: 14px; margin-top: 5px; }

        /* Estilos de Inputs */
        .form-group { margin-bottom: 20px; }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 14px;
            color: #555;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            box-sizing: border-box;
            background-color: #fafafa;
            transition: all 0.3s;
        }

        .form-group input:focus, .form-group select:focus {
            background-color: #fff;
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 119, 182, 0.1);
        }

        /* Botones */
        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            flex: 1;
            padding: 14px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
            text-decoration: none;
        }

        .btn-submit {
            background-color: var(--primary);
            color: white;
        }
        .btn-submit:hover { background-color: var(--primary-hover); transform: translateY(-2px); }

        .btn-cancel {
            background-color: #fff;
            color: #666;
            border: 1px solid #ddd;
        }
        .btn-cancel:hover { background-color: #f5f5f5; color: #333; }

        /* Alertas */
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 14px;
        }
        .alert-success { background-color: var(--success); color: var(--success-text); border: 1px solid #c3e6cb; }
        .alert-error { background-color: var(--error); color: var(--error-text); border: 1px solid #f5c6cb; }

    </style>
</head>
<body>

    <div class="header">
        <a href="inicio.php" class="logo">
            <img src="../assets/logo.png" alt="Logo">
            <span>Pediatalk</span>
        </a>
        <a href="perfil_niños_usuario.php" class="btn-close" title="Cancelar">&times;</a>
    </div>

    <div class="main-container">
        
        <div class="form-card">
            
            <div class="form-title">
                <h2>Registrar Nuevo Niño</h2>
                <p>Ingresa los datos del paciente pediátrico</p>
            </div>

            <?php if (!empty($mensaje)) { ?>
                <div class="alert <?php echo ($tipoMensaje == 'success') ? 'alert-success' : 'alert-error'; ?>">
                    <?php echo $mensaje; ?>
                    <?php if ($tipoMensaje == 'success') { ?>
                        <br><br>
                        <a href="perfil_niños_usuario.php" style="color: inherit; font-weight: bold;">← Volver a la lista</a>
                    <?php } ?>
                </div>
            <?php } ?>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                
                <div class="form-group">
                    <label for="curp">CURP</label>
                    <input type="text" id="curp" name="curp" placeholder="Ingresa la CURP" maxlength="18" required style="text-transform: uppercase;">
                </div>

                <div class="form-group">
                    <label for="nombre">Nombre(s)</label>
                    <input type="text" id="nombre" name="nombre" placeholder="Ej. Ana Sofía" required>
                </div>

                <div class="form-group">
                    <label for="apellidos">Apellidos</label>
                    <input type="text" id="apellidos" name="apellidos" placeholder="Ej. López Pérez" required>
                </div>

                <div style="display: flex; gap: 20px;">
                    <div class="form-group" style="flex: 1;">
                        <label for="edad">Edad</label>
                        <input type="number" id="edad" name="edad" placeholder="Años" min="0" max="17" required>
                    </div>

                    <div class="form-group" style="flex: 1;">
                        <label for="sexo">Sexo</label>
                        <select id="sexo" name="sexo" required>
                            <option value="" disabled selected>Selecciona</option>
                            <option value="Femenino">Femenino</option>
                            <option value="Masculino">Masculino</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="estado">Estado de la cuenta</label>
                    <select id="estado" name="estado">
                        <option value="Activa" selected>Activa</option>
                        <option value="Desactivada">Desactivada</option>
                    </select>
                </div>

                <div class="btn-group">
                    <a href="perfil_niños_usuario.php" class="btn btn-cancel">Cancelar</a>
                    <button type="submit" class="btn btn-submit">Guardar Registro</button>
                </div>

            </form>
        </div>
    </div>

</body>
</html>