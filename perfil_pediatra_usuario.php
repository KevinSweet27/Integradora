<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    session_destroy();
    header("Location: inicio de sesion.php?error=Debes iniciar sesión primero");
    exit();
}
// Verificar sesión (descomenta si ya quieres proteger la página)
// if (!isset($_SESSION['Usuario'])) {
//     header("Location: inicio_sesion.php");
//     exit();
// }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pediatalk | Buscar Pediatra</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #0077b6;
            --primary-dark: #005f8c;
            --secondary: #caf0f8;
            --bg-light: #f4f7f6;
            --text-dark: #333;
            --text-gray: #666;
            --white: #ffffff;
            --success: #2e7d32; /* Verde */
            --danger: #c62828;  /* Rojo */
            --disabled: #9e9e9e; /* Gris */
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-light);
            margin: 0;
            padding-top: 80px;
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

        /* --- CONTENEDOR --- */
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .page-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .page-header h1 { color: var(--primary); margin-bottom: 10px; }

        .search-bar {
            max-width: 500px;
            margin: 0 auto;
            position: relative;
        }
        .search-bar input {
            width: 100%;
            padding: 15px 20px 15px 45px;
            border-radius: 30px;
            border: 1px solid #ddd;
            font-size: 14px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            outline: none;
            box-sizing: border-box;
        }
        .search-icon {
            position: absolute;
            left: 15px; top: 50%; transform: translateY(-50%);
            width: 20px; opacity: 0.5;
        }

        /* --- GRID DE PEDIATRAS --- */
        .doctors-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
        }

        .doctor-card {
            background: var(--white);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s, box-shadow 0.3s;
            display: flex;
            flex-direction: column;
            border: 1px solid transparent;
        }

        .doctor-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 119, 182, 0.15);
            border-color: var(--secondary);
        }

        .card-header {
            background-color: var(--secondary);
            height: 100px;
            position: relative;
            margin-bottom: 50px;
        }

        .doctor-avatar {
            width: 90px; height: 90px;
            background-color: white;
            border-radius: 50%;
            position: absolute;
            bottom: -45px; left: 50%; transform: translateX(-50%);
            border: 4px solid var(--white);
            object-fit: cover;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .card-body {
            padding: 0 20px 20px;
            text-align: center;
            flex: 1;
        }

        .doc-name { font-size: 18px; font-weight: 600; color: var(--text-dark); margin: 0 0 5px; }
        .doc-specialty { font-size: 14px; color: var(--primary); font-weight: 500; margin-bottom: 15px; display: block; }
        .doc-details { font-size: 13px; color: var(--text-gray); margin-bottom: 15px; line-height: 1.6; }

        /* --- ETIQUETA DE ESTADO (NUEVO) --- */
        .availability {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 20px;
            margin-bottom: 15px;
        }
        
        .dot { width: 8px; height: 8px; border-radius: 50%; }

        /* Estilo Disponible */
        .status-ok {
            background-color: #e8f5e9;
            color: var(--success);
        }
        .status-ok .dot { background-color: var(--success); }

        /* Estilo No Disponible */
        .status-busy {
            background-color: #ffebee;
            color: var(--danger);
        }
        .status-busy .dot { background-color: var(--danger); }


        /* --- BOTÓN DE CONTACTO --- */
        .btn-contact {
            padding: 12px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            display: block;
            margin: 0 20px 20px;
            text-align: center;
            transition: background 0.3s;
        }

        /* Botón Activo */
        .btn-active {
            background-color: var(--primary);
            color: white;
        }
        .btn-active:hover { background-color: var(--primary-dark); }

        /* Botón Desactivado (Gris) */
        .btn-disabled {
            background-color: #e0e0e0;
            color: #9e9e9e;
            pointer-events: none; /* No se puede hacer clic */
            cursor: not-allowed;
        }

        .empty-message { grid-column: 1 / -1; text-align: center; padding: 50px; color: #888; }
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
            <h1>Encuentra a tu Especialista</h1>
            <p style="color: #666;">Nuestros pediatras certificados están listos para atenderte</p>
            <div class="search-bar">
                <img src="https://img.icons8.com/ios-filled/50/search--v1.png" class="search-icon" alt="buscar">
                <input type="text" placeholder="Buscar por nombre o especialidad...">
            </div>
        </div>

        <div class="doctors-grid">
            <?php
            $conn = new mysqli("localhost", "root", "", "pediatalk");

            if ($conn->connect_error) {
                die("<div class='empty-message'>Error de conexión: " . $conn->connect_error . "</div>");
            }

            // Seleccionamos todo de la tabla pediatras
            $sql = "SELECT * FROM pediatras"; 
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $nombre = htmlspecialchars($row['nombre'] . ' ' . $row['apellidos']);
                    $especialidad = isset($row['especialidad']) ? htmlspecialchars($row['especialidad']) : 'Pediatría General';
                    $telefono = isset($row['telefono']) ? htmlspecialchars($row['telefono']) : 'Sin contacto';
                    $foto = "https://img.icons8.com/color/96/doctor-male--v1.png"; 

                    // --- LÓGICA DE DISPONIBILIDAD ---
                    // 1. Obtenemos el estado de la BD (si no existe columna, asumimos disponible)
                    $estadoDB = isset($row['estado']) ? strtolower(trim($row['estado'])) : 'disponible';
                    
                    // 2. Variables visuales según el estado
                    if ($estadoDB == 'disponible') {
                        $claseEstado = 'status-ok';
                        $textoEstado = 'Disponible';
                        $claseBoton = 'btn-active';
                        $textoBoton = 'Contactar ahora';
                        $linkBoton = "https://wa.me/52" . str_replace(['-',' '], '', $telefono);
                    } else {
                        $claseEstado = 'status-busy';
                        $textoEstado = 'No disponible';
                        $claseBoton = 'btn-disabled';
                        $textoBoton = 'No disponible';
                        $linkBoton = "#"; // Enlace vacío
                    }
                    // -------------------------------
            ?>

                <div class="doctor-card">
                    <div class="card-header">
                        <img src="<?php echo $foto; ?>" alt="Doctor" class="doctor-avatar">
                    </div>
                    <div class="card-body">
                        <h3 class="doc-name">Dr. <?php echo $nombre; ?></h3>
                        <span class="doc-specialty"><?php echo $especialidad; ?></span>
                        
                        <div class="availability <?php echo $claseEstado; ?>">
                            <span class="dot"></span> <?php echo $textoEstado; ?>
                        </div>

                        <p class="doc-details">
                            <img src="https://img.icons8.com/ios-filled/50/whatsapp.png" style="width:12px; opacity:0.6;"> 
                            <?php echo $telefono; ?><br>
                            Especialista certificado.
                        </p>
                    </div>
                    
                    <a href="<?php echo $linkBoton; ?>" <?php if($estadoDB == 'disponible') echo 'target="_blank"'; ?> class="btn-contact <?php echo $claseBoton; ?>">
                        <?php echo $textoBoton; ?>
                    </a>
                </div>

            <?php
                }
            } else {
                echo "<div class='empty-message'>No hay pediatras registrados.</div>";
            }
            $conn->close();
            ?>
        </div>
    </div>
</body>
</html>