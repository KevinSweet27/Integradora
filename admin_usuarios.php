<?php
session_start();
if (!isset($_SESSION['admin_id'])) { 
    session_destroy();
    // Ajusta si tu archivo de login se llama diferente
    header("Location: Inicio_sesion_admin.php?error=Acceso restringido a Administradores");
    exit();
}
// --- CONEXIÓN ---
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pediatalk";

// Desactivamos reportes visuales feos
error_reporting(0); 

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Conexión fallida: " . $conn->connect_error); }

$mensaje = "";
$tipo_mensaje = "";

// --- LÓGICA: GUARDAR NUEVO PEDIATRA ---
if (isset($_POST['accion']) && $_POST['accion'] == 'crear_pediatra') {
    $cedula = $conn->real_escape_string($_POST['cedula']);
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $apellidos = $conn->real_escape_string($_POST['apellidos']);
    $edad = $conn->real_escape_string($_POST['edad']);
    $sexo = $conn->real_escape_string($_POST['sexo']);
    $especialidad = $conn->real_escape_string($_POST['especialidad']);
    $telefono = $conn->real_escape_string($_POST['telefono']);
    
    $sql = "INSERT INTO pediatras (cedula, nombre, apellidos, edad, sexo, especialidad, telefono, estado) 
            VALUES ('$cedula', '$nombre', '$apellidos', '$edad', '$sexo', '$especialidad', '$telefono', 'Disponible')";
            
    if ($conn->query($sql)) {
        $mensaje = "Pediatra registrado correctamente.";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "Error al registrar (Revisa la cédula): " . $conn->error;
        $tipo_mensaje = "error";
    }
}

// --- LÓGICA: ELIMINAR PEDIATRA (NUEVO) ---
if (isset($_POST['accion']) && $_POST['accion'] == 'eliminar_pediatra') {
    $cedula_borrar = $conn->real_escape_string($_POST['id_borrar']);
    
    $sql = "DELETE FROM pediatras WHERE cedula = '$cedula_borrar'";
    
    if ($conn->query($sql)) {
        $mensaje = "Pediatra eliminado exitosamente.";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "Error al eliminar: " . $conn->error;
        $tipo_mensaje = "error";
    }
}

// --- LÓGICA: ACTUALIZAR ESTADO ---
if (isset($_POST['accion']) && $_POST['accion'] == 'actualizar_estado') {
    $tabla = $_POST['tabla']; 
    $id_valor = $_POST['id_valor']; 
    $nuevo_estado = $_POST['nuevo_estado'];
    
    $columna_id = ($tabla == 'ninos') ? "curp" : "cedula";

    $sql = "UPDATE $tabla SET estado = '$nuevo_estado' WHERE $columna_id = '$id_valor'";
    
    if ($conn->query($sql)) {
        $mensaje = "Estado actualizado correctamente.";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "Error al actualizar: " . $conn->error;
        $tipo_mensaje = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios | Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root { --primary: #023e8a; --bg-light: #f4f6f8; --white: #ffffff; --success: #2e7d32; --danger: #c62828; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--bg-light); margin: 0; padding-top: 80px; }
        .header { background-color: var(--white); height: 70px; display: flex; align-items: center; justify-content: space-between; padding: 0 40px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: fixed; width: 100%; top: 0; z-index: 100; box-sizing: border-box; border-bottom: 3px solid var(--primary); }
        .logo { display: flex; align-items: center; gap: 10px; color: var(--primary); font-weight: bold; text-decoration: none; font-size: 20px; }
        .logo img { width: 40px; }
        .btn-back { text-decoration: none; color: #666; font-size: 14px; }
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .tabs { display: flex; gap: 20px; margin-bottom: 20px; border-bottom: 2px solid #ddd; }
        .tab-btn { padding: 10px 20px; cursor: pointer; font-weight: 600; color: #666; border-bottom: 3px solid transparent; margin-bottom: -2px; }
        .tab-btn.active { border-color: var(--primary); color: var(--primary); }
        .tab-content { display: none; }
        .tab-content.active { display: block; animation: fadeIn 0.3s; }
        .card { background: white; border-radius: 10px; padding: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; min-width: 900px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; vertical-align: middle; }
        th { background-color: var(--primary); color: white; }
        .form-status select { padding: 5px; border-radius: 5px; border: 1px solid #ccc; font-family: 'Poppins', sans-serif; cursor: pointer;}
        .status-ok { color: var(--success); font-weight: bold; }
        .status-bad { color: var(--danger); font-weight: bold; }
        .btn-add { background-color: var(--success); color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; margin-bottom: 20px; }
        
        /* Botón Eliminar Estilo */
        .btn-delete {
            background-color: #ffebee;
            color: #c62828;
            border: 1px solid #ffcdd2;
            padding: 6px 10px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-delete:hover { background-color: #c62828; color: white; }

        .actions-cell { display: flex; align-items: center; gap: 10px; }

        #modalPediatra { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 200; justify-content: center; align-items: center; }
        .modal-content { background: white; padding: 30px; border-radius: 10px; width: 450px; max-height: 90vh; overflow-y: auto;}
        .modal-content input, .modal-content select { width: 100%; padding: 10px; margin: 5px 0 15px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box;}
        .close-btn { float: right; cursor: pointer; font-size: 20px; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        .alert { padding: 10px; margin-bottom: 20px; border-radius: 5px; text-align: center; }
        .alert.success { background: #e8f5e9; color: #2e7d32; }
        .alert.error { background: #ffebee; color: #c62828; }
    </style>
</head>
<body>

    <div class="header">
        <a href="Menu Admin.php" class="logo"><img src="../assets/logo.png" alt="logo"> AdminPanel</a>
        <a href="Menu Admin.php" class="btn-back">← Volver al Menú</a>
    </div>

    <div class="container">
        <h1>Gestión de Usuarios</h1>
        
        <?php if($mensaje) echo "<div class='alert $tipo_mensaje'>$mensaje</div>"; ?>

        <div class="tabs">
            <div class="tab-btn active" onclick="openTab('ninos')">🧒 Niños</div>
            <div class="tab-btn" onclick="openTab('pediatras')">👨‍⚕️ Pediatras</div>
        </div>

        <div id="ninos" class="tab-content active">
            <div class="card">
                <h3>Lista de Niños</h3>
                <div style="overflow-x:auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>CURP</th>
                                <th>Edad</th>
                                <th>Estatus</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT * FROM ninos";
                            $res = $conn->query($sql);
                            if($res && $res->num_rows > 0){
                                while($row = $res->fetch_assoc()){
                                    $id = $row['curp'];
                                    $estado = $row['estado'];
                                    $color = (stripos($estado, 'Activa') !== false || stripos($estado, 'Activo') !== false) ? 'status-ok' : 'status-bad';
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['nombre'].' '.$row['apellidos']); ?></td>
                                <td><?php echo htmlspecialchars($row['curp']); ?></td>
                                <td><?php echo htmlspecialchars($row['edad']); ?></td>
                                <td class="<?php echo $color; ?>"><?php echo htmlspecialchars($estado); ?></td>
                                <td>
                                    <form method="POST" class="form-status">
                                        <input type="hidden" name="accion" value="actualizar_estado">
                                        <input type="hidden" name="tabla" value="ninos">
                                        <input type="hidden" name="id_valor" value="<?php echo $id; ?>">
                                        <select name="nuevo_estado" onchange="this.form.submit()">
                                            <option value="" disabled selected>Cambiar...</option>
                                            <option value="Activa">Activa</option>
                                            <option value="Desactivada">Desactivada</option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                            <?php } } else { echo "<tr><td colspan='5'>No hay niños registrados</td></tr>"; } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="pediatras" class="tab-content">
            <button class="btn-add" onclick="document.getElementById('modalPediatra').style.display='flex'">+ Nuevo Pediatra</button>
            <div class="card">
                <h3>Lista de Pediatras</h3>
                <div style="overflow-x:auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Cédula</th>
                                <th>Nombre</th>
                                <th>Especialidad</th>
                                <th>Teléfono</th>
                                <th>Disponibilidad</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT * FROM pediatras";
                            $res = $conn->query($sql);
                            if($res && $res->num_rows > 0){
                                while($row = $res->fetch_assoc()){
                                    $id = $row['cedula'];
                                    $estado = $row['estado'];
                                    $especialidad = isset($row['especialidad']) ? $row['especialidad'] : '---';
                                    $telefono = isset($row['telefono']) ? $row['telefono'] : '---';
                                    $color = (stripos($estado, 'Disponible') !== false) ? 'status-ok' : 'status-bad';
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($id); ?></td>
                                <td>Dr. <?php echo htmlspecialchars($row['nombre'].' '.$row['apellidos']); ?></td>
                                <td><?php echo htmlspecialchars($especialidad); ?></td>
                                <td><?php echo htmlspecialchars($telefono); ?></td>
                                <td class="<?php echo $color; ?>"><?php echo htmlspecialchars($estado); ?></td>
                                <td>
                                    <div class="actions-cell">
                                        <form method="POST" class="form-status">
                                            <input type="hidden" name="accion" value="actualizar_estado">
                                            <input type="hidden" name="tabla" value="pediatras">
                                            <input type="hidden" name="id_valor" value="<?php echo $id; ?>">
                                            <select name="nuevo_estado" onchange="this.form.submit()" style="width: 130px;">
                                                <option value="" disabled selected>Estado...</option>
                                                <option value="Disponible">Disponible</option>
                                                <option value="No disponible">Ocupado</option>
                                            </select>
                                        </form>

                                        <form method="POST" onsubmit="return confirm('¿Estás seguro que deseas ELIMINAR al Dr. <?php echo $row['nombre']; ?>? Esta acción no se puede deshacer.');">
                                            <input type="hidden" name="accion" value="eliminar_pediatra">
                                            <input type="hidden" name="id_borrar" value="<?php echo $id; ?>">
                                            <button type="submit" class="btn-delete" title="Eliminar Pediatra">
                                                🗑 Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php } } else { echo "<tr><td colspan='6'>No hay pediatras registrados</td></tr>"; } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div id="modalPediatra">
        <div class="modal-content">
            <span class="close-btn" onclick="document.getElementById('modalPediatra').style.display='none'">&times;</span>
            <h2>Agregar Pediatra</h2>
            <form method="POST">
                <input type="hidden" name="accion" value="crear_pediatra">
                
                <label>Cédula Profesional (ID):</label>
                <input type="text" name="cedula" required placeholder="Ej. 12345678">
                <label>Nombre:</label>
                <input type="text" name="nombre" required>
                <label>Apellidos:</label>
                <input type="text" name="apellidos" required>
                <div style="display:flex; gap:10px;">
                    <div style="flex:1"><label>Edad:</label><input type="number" name="edad" required></div>
                    <div style="flex:1"><label>Sexo:</label>
                        <select name="sexo" required>
                            <option value="Masculino">Masculino</option>
                            <option value="Femenino">Femenino</option>
                        </select>
                    </div>
                </div>
                <label>Especialidad:</label>
                <input type="text" name="especialidad" placeholder="Ej. Neumología Pediátrica">
                <label>Teléfono:</label>
                <input type="text" name="telefono">

                <button type="submit" class="btn-add" style="width:100%; margin-top:10px;">Guardar Registro</button>
            </form>
        </div>
    </div>

    <script>
        function openTab(tabName) {
            var i;
            var x = document.getElementsByClassName("tab-content");
            var btns = document.getElementsByClassName("tab-btn");
            for (i = 0; i < x.length; i++) { x[i].style.display = "none"; x[i].classList.remove("active"); }
            for (i = 0; i < btns.length; i++) { btns[i].classList.remove("active"); }
            document.getElementById(tabName).style.display = "block";
            setTimeout(() => document.getElementById(tabName).classList.add("active"), 10);
            if(tabName == 'ninos') btns[0].classList.add("active");
            if(tabName == 'pediatras') btns[1].classList.add("active");
        }
    </script>
</body>
</html>