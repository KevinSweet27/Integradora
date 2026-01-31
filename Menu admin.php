<?php
session_start();

// 1. HEADERS DE SEGURIDAD (Anti-Caché)
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// 2. VERIFICACIÓN DE SESIÓN
if (!isset($_SESSION['admin_id'])) { 
    session_destroy();
    // Ajusta si tu archivo de login se llama diferente
    header("Location: Inicio_sesion_admin.php?error=Acceso restringido a Administradores");
    exit();
}

// 3. EVITAR ERROR "UNDEFINED ARRAY KEY"
// Verificamos dónde está guardado el nombre y lo asignamos a una variable segura.
if (isset($_SESSION['admin_nombre'])) {
    $nombre_mostrar = $_SESSION['admin_nombre'];
} elseif (isset($_SESSION['NombreAdmin'])) {
    $nombre_mostrar = $_SESSION['NombreAdmin'];
} else {
    $nombre_mostrar = "Administrador"; // Texto por defecto si no hay nombre
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Pediatalk | Panel de Control</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <style>
    :root {
      --primary: #023e8a; /* Azul oscuro admin */
      --primary-light: #0077b6;
      --secondary: #caf0f8;
      --bg-light: #f4f6f8;
      --text-dark: #2c3e50;
      --white: #ffffff;
      --shadow: 0 4px 20px rgba(0,0,0,0.05);
    }

    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background-color: var(--bg-light);
      color: var(--text-dark);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* --- HEADER ADMIN --- */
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
      border-bottom: 3px solid var(--primary);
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
    .logo img { width: 40px; }

    .admin-info {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .user-badge {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
        font-weight: 500;
        color: #555;
    }
    
    .avatar-circle {
        width: 35px;
        height: 35px;
        background-color: var(--primary);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        text-transform: uppercase;
    }

    .logout-btn {
      display: flex;
      align-items: center;
      gap: 5px;
      text-decoration: none;
      color: #c62828;
      font-size: 13px;
      padding: 6px 12px;
      border-radius: 20px;
      background-color: #ffebee;
      transition: all 0.3s;
    }
    .logout-btn:hover { background-color: #ffcdd2; }
    .logout-btn img { width: 16px; }


    /* --- CONTENIDO PRINCIPAL --- */
    .main-content {
      margin-top: 70px;
      padding: 50px 20px;
      max-width: 1200px;
      width: 100%;
      margin-left: auto;
      margin-right: auto;
      box-sizing: border-box;
    }

    .welcome-section {
      margin-bottom: 40px;
    }

    .welcome-section h1 {
      margin: 0;
      color: var(--primary);
      font-size: 28px;
    }
    .welcome-section p {
      color: #666;
      margin-top: 5px;
    }

    /* --- GRID DASHBOARD --- */
    .dashboard-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 30px;
    }

    .card {
      background: var(--white);
      border-radius: 15px;
      padding: 30px 25px;
      box-shadow: var(--shadow);
      transition: transform 0.3s, box-shadow 0.3s;
      text-decoration: none;
      color: var(--text-dark);
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      border: 1px solid transparent;
      position: relative;
      overflow: hidden;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 30px rgba(2, 62, 138, 0.1);
      border-color: var(--primary-light);
    }

    /* Barra lateral de color en cada card */
    .card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background-color: var(--primary);
        opacity: 0.5;
        transition: opacity 0.3s;
    }
    .card:hover::before { opacity: 1; height: 7px; }

    .icon-box {
      width: 70px;
      height: 70px;
      background-color: var(--bg-light);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 20px;
      transition: background-color 0.3s;
    }
    
    .card:hover .icon-box { background-color: var(--secondary); }
    .icon-box img { width: 35px; height: 35px; }

    .card h3 {
      margin: 0 0 10px;
      font-size: 20px;
      color: var(--primary);
    }

    .card p {
      font-size: 13px;
      color: #777;
      margin: 0;
      line-height: 1.5;
    }

    /* Footer simple */
    footer {
        text-align: center;
        padding: 40px 0 20px;
        color: #aaa;
        font-size: 12px;
    }

  </style>
</head>
<body>

  <div class="header">
    <a href="#" class="logo">
      <img src="../assets/logo.png" alt="logo" onerror="this.src='https://img.icons8.com/color/48/heart-health.png'">
      <span>Pediatalk Admin</span>
    </a>

    <div class="admin-info">
        <div class="user-badge">
            <div class="avatar-circle"><?php echo substr($nombre_mostrar, 0, 1); ?></div>
            <span><?php echo htmlspecialchars($nombre_mostrar); ?></span>
        </div>
        
        <a href="Cerrar Sesion.html" class="logout-btn">
          <img src="https://img.icons8.com/ios/50/c62828/logout-rounded-left.png" alt="salir">
          <span>Salir</span>
        </a>
    </div>
  </div>

  <div class="main-content">
    
    <div class="welcome-section">
      <h1>Panel de Control</h1>
      <p>Selecciona un módulo para comenzar a administrar la plataforma.</p>
    </div>

    <div class="dashboard-grid">
      
      <a href="admin_usuarios.php" class="card">
        <div class="icon-box">
          <img src="https://img.icons8.com/color/96/conference-call.png" alt="usuarios">
        </div>
        <h3>Usuarios</h3>
        <p>Gestionar cuentas de padres, revisar registros nuevos y editar perfiles.</p>
      </a>

      <a href="admin_consultas.php" class="card">
        <div class="icon-box">
          <img src="https://img.icons8.com/color/96/treatment-plan.png" alt="consultas">
        </div>
        <h3>Consultas</h3>
        <p>Ver historial de citas, estatus de atención y asignar médicos.</p>
      </a>

      <a href="admin_vacunas.php" class="card">
        <div class="icon-box">
          <img src="https://img.icons8.com/color/96/syringe.png" alt="vacunas">
        </div>
        <h3>Vacunas</h3>
        <p>Actualizar el catálogo de vacunas disponibles y esquemas de vacunación.</p>
      </a>

      <a href="admin_comentarios.php" class="card">
        <div class="icon-box">
          <img src="https://img.icons8.com/color/96/comments--v1.png" alt="comentarios">
        </div>
        <h3>Comentarios</h3>
        <p>Moderación de reseñas, feedback de usuarios y soporte técnico.</p>
      </a>

    </div>

    <footer>
      &copy; 2025 Pediatalk - Panel Administrativo v2.0
    </footer>

  </div>

</body>
</html>