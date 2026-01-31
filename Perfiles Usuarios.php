<?php
session_start();
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['id_usuario'])) {
    session_destroy();
    header("Location: inicio de sesion.php?error=Debes iniciar sesión primero");
    exit();
}

$nombre_usuario = isset($_SESSION['Nombre']) ? $_SESSION['Nombre'] : "Usuario";
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Pediatalk | Panel de Usuario</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  
  <style>
    /* --- TUS ESTILOS ORIGINALES --- */
    :root {
      --primary: #0077b6;
      --secondary: #90e0ef;
      --bg-light: #f0f8ff;
      --text-dark: #333;
      --white: #ffffff;
      --card-shadow: 0 10px 20px rgba(0,0,0,0.08);
    }
    body { margin: 0; font-family: 'Poppins', sans-serif; background-color: var(--bg-light); color: var(--text-dark); min-height: 100vh; display: flex; flex-direction: column; }
    
    /* HEADER */
    .header { background-color: var(--white); height: 70px; display: flex; align-items: center; justify-content: space-between; padding: 0 40px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: fixed; width: 100%; top: 0; z-index: 100; box-sizing: border-box; }
    .logo { display: flex; align-items: center; gap: 10px; text-decoration: none; color: var(--primary); font-weight: 700; font-size: 20px; }
    .logo img { width: 40px; }
    .logout-btn { display: flex; align-items: center; gap: 8px; text-decoration: none; color: #666; font-size: 14px; padding: 8px 15px; border-radius: 20px; background-color: #f5f5f5; transition: 0.3s; }
    .logout-btn:hover { background-color: #ffebee; color: #d32f2f; }
    .logout-btn img { width: 18px; }

    /* CONTENIDO */
    .main-content { margin-top: 70px; padding: 60px 20px; display: flex; flex-direction: column; align-items: center; flex: 1; }
    .welcome-text { text-align: center; margin-bottom: 50px; }
    .welcome-text h1 { color: var(--primary); margin: 0; font-size: 32px; }
    .welcome-text p { color: #666; font-size: 18px; margin-top: 10px; }

    /* GRID DE OPCIONES */
    .options-container { display: flex; gap: 40px; justify-content: center; flex-wrap: wrap; max-width: 1000px; width: 100%; }
    
    .option-card {
      background: var(--white); border-radius: 20px; padding: 40px 30px; width: 250px;
      text-align: center; box-shadow: var(--card-shadow); cursor: pointer; text-decoration: none;
      color: var(--text-dark); transition: transform 0.3s ease, box-shadow 0.3s ease;
      display: flex; flex-direction: column; align-items: center; border: 2px solid transparent;
    }
    .option-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0, 119, 182, 0.2); border-color: var(--secondary); }
    
    .icon-circle { background-color: var(--bg-light); width: 90px; height: 90px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 20px; transition: background-color 0.3s; }
    .option-card:hover .icon-circle { background-color: #e0f7fa; }
    .icon-circle img { width: 50px; height: 50px; }
    
    .option-card h3 { font-size: 20px; margin: 10px 0; color: var(--primary); }
    .option-card p { font-size: 13px; color: #777; line-height: 1.5; margin: 0; }
    
    footer { text-align: center; padding: 20px; color: #aaa; font-size: 12px; margin-top: auto; }
  </style>
</head>
<body>

  <div class="header">
    <a href="inicio.php" class="logo">
      <img src="../assets/logo.png" alt="logo" onerror="this.src='https://img.icons8.com/color/48/heart-health.png'">
      <span>Pediatalk</span>
    </a>
    <a href="Cerrar Sesion.html" class="logout-btn">
      <img src="https://img.icons8.com/ios/50/logout-rounded-left.png" alt="salir">
      <span>Cerrar Sesión</span>
    </a>
  </div>

  <div class="main-content">
    <div class="welcome-text">
      <h1>¡Hola, <?php echo htmlspecialchars($nombre_usuario); ?>!</h1>
      <p>Selecciona una opción para gestionar tu perfil</p>
    </div>

    <div class="options-container">
      
      <a href="perfil_niños_usuario.php" class="option-card">
        <div class="icon-circle">
          <img src="https://img.icons8.com/color/96/children.png" alt="niños">
        </div>
        <h3>Mis Niños</h3>
        <p>Registra a tus hijos y consulta su historial.</p>
      </a>

      <a href="perfil_pediatra_usuario.php" class="option-card">
        <div class="icon-circle">
          <img src="https://img.icons8.com/fluency/96/medical-doctor.png" alt="pediatras">
        </div>
        <h3>Buscar Pediatras</h3>
        <p>Encuentra especialistas y agenda citas.</p>
      </a>

      <a href="comentarios_resenas.php" class="option-card" style="border-bottom: 4px solid #ffc107;">
        <div class="icon-circle" style="background-color: #fff8e1;">
          <img src="https://img.icons8.com/fluency/96/comments.png" alt="comentarios">
        </div>
        <h3>Comentarios y Reseñas</h3>
        <p>Califica la atención médica o el servicio de la Web.</p>
      </a>

    </div>
  </div>

  <footer>&copy; 2025 Pediatalk</footer>
</body>
</html>