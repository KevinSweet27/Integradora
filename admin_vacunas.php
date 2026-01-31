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

error_reporting(0); // Ocultar warnings visuales

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Conexión fallida: " . $conn->connect_error); }

$mensaje = "";
$tipo_mensaje = "";

// --- LÓGICA: AGREGAR VACUNA ---
if (isset($_POST['accion']) && $_POST['accion'] == 'crear_vacuna') {
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $enfermedad = $conn->real_escape_string($_POST['enfermedad']);
    $edad = $conn->real_escape_string($_POST['edad_aplicacion']);
    $dosis = $conn->real_escape_string($_POST['dosis']);
    $desc = $conn->real_escape_string($_POST['descripcion']);
    
    $sql = "INSERT INTO vacunas (nombre, enfermedad, edad_aplicacion, dosis, descripcion) 
            VALUES ('$nombre', '$enfermedad', '$edad', '$dosis', '$desc')";
            
    if ($conn->query($sql)) {
        $mensaje = "Vacuna agregada al esquema correctamente.";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "Error al agregar: " . $conn->error;
        $tipo_mensaje = "error";
    }
}

// --- LÓGICA: ELIMINAR VACUNA ---
if (isset($_POST['accion']) && $_POST['accion'] == 'eliminar_vacuna') {
    $id_borrar = $_POST['id_borrar'];
    if ($conn->query("DELETE FROM vacunas WHERE id = $id_borrar")) {
        $mensaje = "Vacuna eliminada del catálogo.";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "Error al eliminar: " . $conn->error;
        $tipo_mensaje = "error";
    }
}

// --- CONSULTA LISTA DE VACUNAS ---
// Ordenamos por ID para que salgan en orden de registro, o podrías ordenar por edad si estandarizas el texto
$sql = "SELECT * FROM vacunas ORDER BY id ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Vacunas | Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root { --primary: #023e8a; --bg-light: #f4f6f8; --white: #ffffff; --success: #2e7d32; --danger: #c62828; --info: #0077b6; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--bg-light); margin: 0; padding-top: 80px; }
        
        /* Header */
        .header { background-color: var(--white); height: 70px; display: flex; align-items: center; justify-content: space-between; padding: 0 40px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: fixed; width: 100%; top: 0; z-index: 100; box-sizing: border-box; border-bottom: 3px solid var(--primary); }
        .logo { display: flex; align-items: center; gap: 10px; color: var(--primary); font-weight: bold; text-decoration: none; font-size: 20px; }
        .logo img { width: 40px; }
        .btn-back { text-decoration: none; color: #666; font-size: 14px; }
        
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }

        /* Encabezado de página */
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .page-header h1 { margin: 0; color: var(--primary); font-size: 28px; }

        .btn-add { background-color: var(--info); color: white; padding: 12px 25px; border: none; border-radius: 8px; cursor: pointer; text-decoration: none; font-weight: 500; display: flex; align-items: center; gap: 8px; transition: transform 0.2s; }
        .btn-add:hover { background-color: #005f91; transform: translateY(-2px); }

        /* Tabla */
        .card { background: white; border-radius: 10px; padding: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; min-width: 900px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; vertical-align: middle; }
        th { background-color: var(--primary); color: white; }
        
        /* Badges de Edad */
        .age-badge { background-color: #e3f2fd; color: var(--primary); padding: 5px 10px; border-radius: 15px; font-weight: 600; font-size: 12px; border: 1px solid #bbdefb; }

        .btn-delete { background: #ffebee; color: #c62828; border: 1px solid #ffcdd2; padding: 6px 12px; border-radius: 5px; cursor: pointer; font-weight: 500; transition: background 0.3s; }
        .btn-delete:hover { background: #c62828; color: white; }

        .alert { padding: 15px; margin-bottom: 20px; border-radius: 5px; text-align: center; }
        .success { background: #e8f5e9; color: #2e7d32; }
        .error { background: #ffebee; color: #c62828; }

        /* Modal */
        #modalVacuna { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 200; justify-content: center; align-items: center; }
        .modal-content { background: white; padding: 30px; border-radius: 15px; width: 500px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; color: #555; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; font-family: 'Poppins'; }
        .close-btn { float: right; cursor: pointer; font-size: 24px; color: #999; }
    </style>
</head>
<body>

    <div class="header">
        <a href="Menu Admin.php" class="logo"><img src="../assets/logo.png" alt="logo"> AdminPanel</a>
        <a href="Menu Admin.php" class="btn-back">← Volver al Menú</a>
    </div>

    <div class="container">
        
        <?php if($mensaje) echo "<div class='alert $tipo_mensaje'>$mensaje</div>"; ?>

        <div class="page-header">
            <div>
                <h1>Esquema de Vacunación</h1>
                <p style="color:#666; margin-top:5px;">Administra el catálogo de vacunas disponibles.</p>
            </div>
            <button class="btn-add" onclick="document.getElementById('modalVacuna').style.display='flex'">
                <span>+</span> Nueva Vacuna
            </button>
        </div>

        <div class="card">
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Nombre Biológico</th>
                            <th>Previene Enfermedad</th>
                            <th>Edad Aplicación</th>
                            <th>Dosis</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if($result && $result->num_rows > 0){
                            while($row = $result->fetch_assoc()){
                        ?>
                        <tr>
                            <td style="font-weight: 600; color: #023e8a;">
                                <img src="https://img.icons8.com/color/48/syringe.png" style="width:20px; vertical-align:middle; margin-right:5px;">
                                <?php echo htmlspecialchars($row['nombre']); ?>
                            </td>
                            <td><?php echo htmlspecialchars($row['enfermedad']); ?></td>
                            <td><span class="age-badge"><?php echo htmlspecialchars($row['edad_aplicacion']); ?></span></td>
                            <td><?php echo htmlspecialchars($row['dosis']); ?></td>
                            <td>
                                <form method="POST" onsubmit="return confirm('¿Eliminar esta vacuna del catálogo?');">
                                    <input type="hidden" name="accion" value="eliminar_vacuna">
                                    <input type="hidden" name="id_borrar" value="<?php echo $row['id']; ?>">
                                    <button type="submit" class="btn-delete">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                        <?php 
                            } 
                        } else { 
                            echo "<tr><td colspan='5' style='text-align:center; padding: 40px; color:#888;'>No hay vacunas registradas en el catálogo.</td></tr>"; 
                        } 
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="modalVacuna">
        <div class="modal-content">
            <span class="close-btn" onclick="document.getElementById('modalVacuna').style.display='none'">&times;</span>
            <h2 style="color:var(--primary); margin-top:0;">Registrar Vacuna</h2>
            <form method="POST">
                <input type="hidden" name="accion" value="crear_vacuna">
                
                <div class="form-group">
                    <label>Nombre de la Vacuna:</label>
                    <input type="text" name="nombre" placeholder="Ej. Hexavalente Acelular" required>
                </div>

                <div class="form-group">
                    <label>Enfermedad que previene:</label>
                    <input type="text" name="enfermedad" placeholder="Ej. Difteria, Tétanos..." required>
                </div>

                <div style="display:flex; gap:15px;">
                    <div class="form-group" style="flex:1;">
                        <label>Edad de aplicación:</label>
                        <select name="edad_aplicacion" required>
                            <option value="">Selecciona...</option>
                            <option value="Al nacer">Al nacer</option>
                            <option value="2 meses">2 meses</option>
                            <option value="4 meses">4 meses</option>
                            <option value="6 meses">6 meses</option>
                            <option value="7 meses">7 meses</option>
                            <option value="12 meses">12 meses</option>
                            <option value="18 meses">18 meses</option>
                            <option value="4 años">4 años</option>
                            <option value="6 años">6 años</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </div>
                    <div class="form-group" style="flex:1;">
                        <label>Dosis:</label>
                        <select name="dosis" required>
                            <option value="Única">Única</option>
                            <option value="1ra Dosis">1ra Dosis</option>
                            <option value="2da Dosis">2da Dosis</option>
                            <option value="3ra Dosis">3ra Dosis</option>
                            <option value="Refuerzo">Refuerzo</option>
                            <option value="Anual">Anual</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Descripción / Notas:</label>
                    <textarea name="descripcion" rows="3" placeholder="Detalles adicionales..."></textarea>
                </div>

                <button type="submit" class="btn-add" style="width:100%; justify-content: center; margin-top:10px;">Guardar en Catálogo</button>
            </form>
        </div>
    </div>

</body>
</html>