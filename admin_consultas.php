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

// Ocultar warnings visuales
error_reporting(0);

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Conexión fallida: " . $conn->connect_error); }

$mensaje = "";
$tipo_mensaje = "";

// --- ACCIÓN 1: CREAR NUEVA CONSULTA (ESTO ES LO NUEVO) ---
if (isset($_POST['accion']) && $_POST['accion'] == 'crear_consulta') {
    $id_nino = $_POST['id_nino'];       // Esto es la CURP
    $id_pediatra = $_POST['id_pediatra']; // Esto es la CÉDULA
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];
    $motivo = $conn->real_escape_string($_POST['motivo']);
    
    $sql = "INSERT INTO consultas (id_nino, id_pediatra, fecha, hora, motivo, estado) 
            VALUES ('$id_nino', '$id_pediatra', '$fecha', '$hora', '$motivo', 'Pendiente')";
            
    if ($conn->query($sql)) {
        $mensaje = "Cita agendada correctamente.";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "Error al agendar: " . $conn->error;
        $tipo_mensaje = "error";
    }
}

// --- ACCIÓN 2: ACTUALIZAR ESTADO ---
if (isset($_POST['accion']) && $_POST['accion'] == 'cambiar_estado') {
    $id_consulta = $_POST['id_consulta'];
    $nuevo_estado = $_POST['nuevo_estado'];
    $sql = "UPDATE consultas SET estado = '$nuevo_estado' WHERE id = $id_consulta";
    if ($conn->query($sql)) {
        $mensaje = "Estatus actualizado.";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "Error: " . $conn->error;
        $tipo_mensaje = "error";
    }
}

// --- ACCIÓN 3: ELIMINAR CITA ---
if (isset($_POST['accion']) && $_POST['accion'] == 'eliminar_consulta') {
    $id_borrar = $_POST['id_borrar'];
    if ($conn->query("DELETE FROM consultas WHERE id = $id_borrar")) {
        $mensaje = "Consulta eliminada.";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "Error: " . $conn->error;
        $tipo_mensaje = "error";
    }
}

// --- OBTENER LISTAS PARA EL MODAL (NIÑOS Y PEDIATRAS) ---
$sql_ninos = "SELECT curp, nombre, apellidos FROM ninos WHERE estado LIKE '%Activ%'";
$res_ninos = $conn->query($sql_ninos);

$sql_docs = "SELECT cedula, nombre, apellidos, especialidad FROM pediatras WHERE estado LIKE '%Disp%'";
$res_docs = $conn->query($sql_docs);


// --- CONSULTA PRINCIPAL (TABLA) ---
$sql = "SELECT c.id, c.fecha, c.hora, c.motivo, c.estado, 
               n.nombre as nino_nom, n.apellidos as nino_ape,
               p.nombre as doc_nom, p.apellidos as doc_ape
        FROM consultas c
        LEFT JOIN ninos n ON c.id_nino = n.curp
        LEFT JOIN pediatras p ON c.id_pediatra = p.cedula
        ORDER BY c.fecha DESC, c.hora DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Consultas | Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root { --primary: #023e8a; --bg-light: #f4f6f8; --white: #ffffff; --success: #2e7d32; --warning: #fbc02d; --danger: #c62828; --info: #0288d1; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--bg-light); margin: 0; padding-top: 80px; }
        
        /* Header */
        .header { background-color: var(--white); height: 70px; display: flex; align-items: center; justify-content: space-between; padding: 0 40px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: fixed; width: 100%; top: 0; z-index: 100; box-sizing: border-box; border-bottom: 3px solid var(--primary); }
        .logo { display: flex; align-items: center; gap: 10px; color: var(--primary); font-weight: bold; text-decoration: none; font-size: 20px; }
        .logo img { width: 40px; }
        .btn-back { text-decoration: none; color: #666; font-size: 14px; }
        
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }

        /* Stats y Botón Agregar */
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .stats-grid { display: flex; gap: 20px; }
        .stat-card { background: white; padding: 15px 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border-left: 5px solid var(--primary); }
        .stat-card h3 { margin: 0; font-size: 24px; color: #333; }
        .stat-card p { margin: 0; color: #666; font-size: 14px; }

        .btn-add { background-color: var(--success); color: white; padding: 12px 25px; border: none; border-radius: 8px; cursor: pointer; text-decoration: none; font-weight: 500; display: flex; align-items: center; gap: 8px; transition: transform 0.2s; }
        .btn-add:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(46, 125, 50, 0.3); }
        
        /* Tabla */
        .card { background: white; border-radius: 10px; padding: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; min-width: 900px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; vertical-align: middle; }
        th { background-color: var(--primary); color: white; }
        
        .badge { padding: 5px 10px; border-radius: 15px; font-size: 12px; font-weight: 600; color: white; }
        .bg-pendiente { background-color: var(--warning); color: #333; }
        .bg-realizada { background-color: var(--success); }
        .bg-cancelada { background-color: var(--danger); }

        .form-action { display: flex; gap: 10px; align-items: center; }
        select { padding: 5px; border-radius: 5px; border: 1px solid #ccc; cursor: pointer; }
        .btn-delete { background: #ffebee; color: #c62828; border: 1px solid #ffcdd2; padding: 5px 10px; border-radius: 5px; cursor: pointer; }
        .btn-delete:hover { background: #c62828; color: white; }

        .alert { padding: 15px; margin-bottom: 20px; border-radius: 5px; text-align: center; }
        .success { background: #e8f5e9; color: #2e7d32; }
        .error { background: #ffebee; color: #c62828; }

        /* Modal */
        #modalCita { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 200; justify-content: center; align-items: center; }
        .modal-content { background: white; padding: 30px; border-radius: 15px; width: 500px; max-height: 90vh; overflow-y: auto; box-shadow: 0 10px 25px rgba(0,0,0,0.2); }
        .modal-content h2 { margin-top: 0; color: var(--primary); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; color: #555; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; font-family: 'Poppins'; }
        .close-btn { float: right; cursor: pointer; font-size: 24px; color: #999; }
        .close-btn:hover { color: #333; }
    </style>
</head>
<body>

    <div class="header">
        <a href="Menu Admin.php" class="logo"><img src="../assets/logo.png" alt="logo"> AdminPanel</a>
        <a href="Menu Admin.php" class="btn-back">← Volver al Menú</a>
    </div>

    <div class="container">
        <h1>Control de Consultas</h1>
        
        <?php if($mensaje) echo "<div class='alert $tipo_mensaje'>$mensaje</div>"; ?>

        <div class="top-bar">
            <div class="stats-grid">
                <div class="stat-card" style="border-color: #0288d1;">
                    <h3><?php echo $result->num_rows; ?></h3>
                    <p>Total Consultas</p>
                </div>
            </div>
            
            <button class="btn-add" onclick="document.getElementById('modalCita').style.display='flex'">
                <span>+</span> Agendar Nueva Cita
            </button>
        </div>

        <div class="card">
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Fecha / Hora</th>
                            <th>Paciente</th>
                            <th>Doctor</th>
                            <th>Motivo</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if($result && $result->num_rows > 0){
                            while($row = $result->fetch_assoc()){
                                $fecha = date("d/m/Y", strtotime($row['fecha']));
                                $hora = date("h:i A", strtotime($row['hora']));
                                $estado = $row['estado'];
                                $badgeClass = 'bg-pendiente';
                                if($estado == 'Realizada') $badgeClass = 'bg-realizada';
                                if($estado == 'Cancelada') $badgeClass = 'bg-cancelada';
                        ?>
                        <tr>
                            <td>
                                <strong><?php echo $fecha; ?></strong><br>
                                <span style="font-size:12px; color:#666;"><?php echo $hora; ?></span>
                            </td>
                            <td><?php echo htmlspecialchars($row['nino_nom'].' '.$row['nino_ape']); ?></td>
                            <td>Dr. <?php echo htmlspecialchars($row['doc_nom'].' '.$row['doc_ape']); ?></td>
                            <td><?php echo htmlspecialchars($row['motivo']); ?></td>
                            <td><span class="badge <?php echo $badgeClass; ?>"><?php echo $estado; ?></span></td>
                            <td>
                                <div class="form-action">
                                    <form method="POST">
                                        <input type="hidden" name="accion" value="cambiar_estado">
                                        <input type="hidden" name="id_consulta" value="<?php echo $row['id']; ?>">
                                        <select name="nuevo_estado" onchange="this.form.submit()">
                                            <option value="" disabled selected>Estatus...</option>
                                            <option value="Pendiente">Pendiente</option>
                                            <option value="Realizada">Realizada</option>
                                            <option value="Cancelada">Cancelada</option>
                                        </select>
                                    </form>
                                    <form method="POST" onsubmit="return confirm('¿Borrar cita?');">
                                        <input type="hidden" name="accion" value="eliminar_consulta">
                                        <input type="hidden" name="id_borrar" value="<?php echo $row['id']; ?>">
                                        <button type="submit" class="btn-delete" title="Borrar">🗑</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php } } else { echo "<tr><td colspan='6' style='text-align:center; padding: 30px;'>No hay consultas registradas.</td></tr>"; } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="modalCita">
        <div class="modal-content">
            <span class="close-btn" onclick="document.getElementById('modalCita').style.display='none'">&times;</span>
            <h2>Agendar Cita Manual</h2>
            <p style="font-size:13px; color:#666; margin-bottom:20px;">Registra una cita vía telefónica o presencial.</p>
            
            <form method="POST">
                <input type="hidden" name="accion" value="crear_consulta">
                
                <div class="form-group">
                    <label>Seleccionar Niño (Paciente):</label>
                    <select name="id_nino" required>
                        <option value="" disabled selected>-- Buscar Niño --</option>
                        <?php 
                        if($res_ninos && $res_ninos->num_rows > 0){
                            while($n = $res_ninos->fetch_assoc()){
                                echo "<option value='".$n['curp']."'>".$n['nombre']." ".$n['apellidos']." (".$n['curp'].")</option>";
                            }
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Seleccionar Pediatra:</label>
                    <select name="id_pediatra" required>
                        <option value="" disabled selected>-- Buscar Doctor --</option>
                        <?php 
                        if($res_docs && $res_docs->num_rows > 0){
                            while($d = $res_docs->fetch_assoc()){
                                echo "<option value='".$d['cedula']."'>Dr. ".$d['nombre']." ".$d['apellidos']." - ".$d['especialidad']."</option>";
                            }
                        }
                        ?>
                    </select>
                </div>

                <div style="display:flex; gap:15px;">
                    <div class="form-group" style="flex:1;">
                        <label>Fecha:</label>
                        <input type="date" name="fecha" required>
                    </div>
                    <div class="form-group" style="flex:1;">
                        <label>Hora:</label>
                        <input type="time" name="hora" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Motivo de consulta:</label>
                    <input type="text" name="motivo" placeholder="Ej. Chequeo mensual, Fiebre..." required>
                </div>

                <button type="submit" class="btn-add" style="width:100%; justify-content: center; margin-top:10px;">Guardar Cita</button>
            </form>
        </div>
    </div>

</body>
</html>