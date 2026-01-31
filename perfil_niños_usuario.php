<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    session_destroy();
    header("Location: inicio de sesion.php?error=Debes iniciar sesión primero");
    exit();
}
// Verificamos si hay sesión (opcional, pero recomendado)
if (!isset($_SESSION['Usuario'])) {
    // header("Location: inicio_sesion.php"); 
    // exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pediatalk | Mis Niños</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #0077b6;
            --primary-dark: #005f8c;
            --bg-light: #f4f7f6;
            --text-dark: #333;
            --white: #ffffff;
            --success-bg: #e8f5e9;
            --success-text: #2e7d32;
            --danger-bg: #ffebee;
            --danger-text: #c62828;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-light);
            margin: 0;
            padding-top: 80px; /* Espacio para el header fijo */
            color: var(--text-dark);
        }

        /* --- HEADER --- */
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

        .header-actions {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .btn-back {
            text-decoration: none;
            color: #666;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: color 0.3s;
        }
        .btn-back:hover { color: var(--primary); }

        .logout-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background-color: #f0f0f0;
            transition: background 0.3s;
        }
        .logout-btn:hover { background-color: #e0e0e0; }
        .logout-btn img { width: 18px; }

        /* --- CONTENIDO --- */
        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .page-header h1 {
            font-size: 28px;
            color: var(--primary);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-add {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            box-shadow: 0 4px 10px rgba(0, 119, 182, 0.3);
            transition: transform 0.2s, background-color 0.2s;
        }
        .btn-add:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
        }

        /* --- TABLA --- */
        .table-container {
            background-color: var(--white);
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            overflow: hidden;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        thead tr {
            background-color: var(--primary);
            color: var(--white);
            text-align: left;
        }

        th, td { padding: 15px 20px; }

        th { font-weight: 500; font-size: 14px; letter-spacing: 0.5px; }

        tbody tr { border-bottom: 1px solid #eee; transition: background-color 0.2s; }
        tbody tr:nth-of-type(even) { background-color: #f9f9f9; }
        tbody tr:hover { background-color: #e3f2fd; }

        .child-name {
            font-weight: 600;
            color: #444;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .avatar-placeholder {
            width: 30px;
            height: 30px;
            background-color: #dcedc8;
            color: #558b2f;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        /* --- BADGES (ETIQUETAS) --- */
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        
        /* Verde */
        .status-active {
            background-color: var(--success-bg);
            color: var(--success-text);
            border: 1px solid #c8e6c9;
        }
        
        /* Rojo */
        .status-inactive {
            background-color: var(--danger-bg);
            color: var(--danger-text);
            border: 1px solid #ffcdd2;
        }

        .empty-state { padding: 40px; text-align: center; color: #888; }

    </style>
</head>
<body>

    <div class="header">
        <a href="inicio.php" class="logo">
            <img src="../assets/logo.png" alt="Logo">
            <span>Pediatalk</span>
        </a>

        <div class="header-actions">
            <a href="Perfiles Usuarios.php" class="btn-back">
                <img src="https://img.icons8.com/ios-filled/50/left.png" style="width:16px;"> Regresar a Perfiles
            </a>
            <a href="Cerrar Sesion.html" class="logout-btn" title="Cerrar Sesión">
                <img src="https://img.icons8.com/ios/50/logout-rounded-left.png" alt="salir">
            </a>
        </div>
    </div>

    <div class="container">
        
        <div class="page-header">
            <h1>
                <img src="https://img.icons8.com/color/48/children.png" style="width:36px;">
                Lista de Niños
            </h1>
            <a href="registrar_niño.php" class="btn-add">
                <span>+</span> Registrar Nuevo Niño
            </a>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Nombre Completo</th>
                        <th>CURP</th>
                        <th>Edad</th>
                        <th>Sexo</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $conn = new mysqli("localhost", "root", "", "pediatalk");
                        
                        if ($conn->connect_error) {
                            die("<tr><td colspan='5'>Error de conexión: " . $conn->connect_error . "</td></tr>");
                        }

                        $sql = "SELECT * FROM ninos"; 
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $inicial = substr($row['nombre'], 0, 1);
                                
                                // --- LÓGICA DE CORRECCIÓN DE ESTADO ---
                                // 1. Convertimos lo que viene de la BD a minúsculas y quitamos espacios
                                $estadoLimpio = strtolower(trim($row['estado']));
                                
                                // 2. Verificamos si es activo/a
                                if ($estadoLimpio == 'activa' || $estadoLimpio == 'activo') {
                                    $badgeClass = 'status-active'; // Verde
                                } else {
                                    $badgeClass = 'status-inactive'; // Rojo
                                }
                                
                                // 3. Ponemos la primera letra en mayúscula para que se vea bonito (Activa)
                                $textoMostrar = ucfirst($estadoLimpio);
                    ?>
                                <tr>
                                    <td>
                                        <div class="child-name">
                                            <div class="avatar-placeholder"><?php echo $inicial; ?></div>
                                            <?php echo htmlspecialchars($row['nombre'] . " " . $row['apellidos']); ?>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['curp']); ?></td>
                                    <td><?php echo htmlspecialchars($row['edad']); ?> años</td>
                                    <td><?php echo htmlspecialchars($row['sexo']); ?></td>
                                    <td>
                                        <span class="status-badge <?php echo $badgeClass; ?>">
                                            <?php echo htmlspecialchars($textoMostrar); ?>
                                        </span>
                                    </td>
                                </tr>
                    <?php
                            }
                        } else {
                            echo "<tr><td colspan='5' class='empty-state'>No hay niños registrados aún.</td></tr>";
                        }
                        $conn->close();
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>