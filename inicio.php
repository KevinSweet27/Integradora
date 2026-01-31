<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Pediatalk | Inicio</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  
  <style>
    :root {
      --primary-color: #0077b6;
      --secondary-color: #00b4d8;
      --bg-light: #f0f8ff;
      --text-dark: #333;
      --white: #ffffff;
    }

    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background-color: var(--bg-light);
      color: var(--text-dark);
      padding-top: 80px; /* Espacio para el header fijo */
    }

    /* --- HEADER MEJORADO --- */
    .header {
      background-color: var(--white);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 10px 40px;
      position: fixed;
      top: 0;
      width: 100%;
      z-index: 1000;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      box-sizing: border-box;
      height: 80px;
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 24px;
      font-weight: 700;
      color: var(--primary-color);
      text-decoration: none;
    }

    .logo img {
      width: 50px;
    }

    .top-info {
      display: flex;
      gap: 25px;
      align-items: center;
    }

    .info-item {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 13px;
      color: #666;
    }
    
    .info-item a {
      text-decoration: none;
      color: #666;
      transition: color 0.3s;
    }

    .info-item a:hover {
      color: var(--primary-color);
    }

    .info-item img {
      width: 20px;
      opacity: 0.7;
    }

    .admin-btn {
      background-color: var(--bg-light);
      padding: 8px 15px;
      border-radius: 20px;
      display: flex;
      align-items: center;
      gap: 5px;
      text-decoration: none;
      color: var(--primary-color);
      font-weight: 600;
      font-size: 14px;
      border: 1px solid var(--primary-color);
      transition: all 0.3s ease;
    }

    .admin-btn:hover {
      background-color: var(--primary-color);
      color: var(--white);
    }

    .admin-btn img {
      width: 18px;
      filter: invert(32%) sepia(86%) saturate(1682%) hue-rotate(178deg) brightness(93%) contrast(101%); /* Azul */
    }
    .admin-btn:hover img {
       filter: brightness(0) invert(1); /* Blanco al hover */
    }

    /* --- HERO SECTION (Principal) --- */
    .hero-container {
      display: flex;
      max-width: 1200px;
      margin: 40px auto;
      align-items: center;
      gap: 50px;
      padding: 0 20px;
    }

    .hero-text {
      flex: 1;
    }

    .hero-text h1 {
      font-size: 42px;
      color: var(--primary-color);
      margin-bottom: 20px;
      line-height: 1.2;
    }

    .hero-text p {
      font-size: 16px;
      line-height: 1.6;
      color: #555;
      margin-bottom: 30px;
    }

    .cta-buttons {
      display: flex;
      gap: 15px;
      margin-bottom: 30px;
    }

    .btn {
      padding: 12px 30px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: bold;
      transition: transform 0.2s;
      text-align: center;
    }

    .btn:hover {
      transform: translateY(-2px);
    }

    .btn-primary {
      background-color: var(--primary-color);
      color: white;
      box-shadow: 0 4px 15px rgba(0, 119, 182, 0.3);
    }

    .btn-secondary {
      background-color: white;
      color: var(--primary-color);
      border: 2px solid var(--primary-color);
    }

    .store-badges {
      display: flex;
      gap: 15px;
    }

    .store-badges img {
      height: 45px;
      transition: opacity 0.3s;
    }
    
    .store-badges img:hover {
      opacity: 0.8;
    }

    .hero-image {
      flex: 1;
      display: flex;
      justify-content: center;
    }
    
    /* Usamos tu imagen de publicidad como imagen principal si quieres, o un vector */
    .hero-image img {
      max-width: 100%;
      border-radius: 20px;
      box-shadow: 20px 20px 0px var(--secondary-color);
    }

    /* --- CARDS DE INFORMACIÓN (Desglose del texto largo) --- */
    .features-section {
      background-color: white;
      padding: 50px 20px;
      text-align: center;
    }

    .features-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .feature-card {
      background: var(--bg-light);
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .feature-card h3 {
      color: var(--primary-color);
      margin-top: 0;
    }

    /* --- CONTENEDORES DE PUBLICIDAD --- */
    .ads-section {
      max-width: 1000px;
      margin: 60px auto;
      padding: 0 20px;
    }

    .section-title {
      text-align: center;
      color: #888;
      font-size: 14px;
      text-transform: uppercase;
      letter-spacing: 1px;
      margin-bottom: 20px;
    }

    .ad-container {
      background-color: white;
      border: 2px dashed #ccc; /* Borde punteado para indicar que es espacio ad */
      border-radius: 10px;
      padding: 20px;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 200px;
      position: relative;
      overflow: hidden;
    }
    
    /* Estilo para cuando pones la imagen real de publicidad */
    .ad-content img {
      max-width: 100%;
      height: auto;
      border-radius: 8px;
      display: block;
    }

    /* Banner ancho */
    .ad-banner-full {
      width: 100%;
    }

    /* Footer básico */
    footer {
        text-align: center;
        padding: 20px;
        background: var(--primary-color);
        color: white;
        margin-top: 50px;
        font-size: 14px;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .hero-container {
        flex-direction: column-reverse;
        text-align: center;
      }
      .cta-buttons, .store-badges {
        justify-content: center;
      }
      .header {
        flex-direction: column;
        height: auto;
        padding: 15px;
        position: relative;
      }
      body { padding-top: 0; }
      .top-info { display: none; /* Ocultar info en móviles para ahorrar espacio o hacer menú hamburguesa */ }
    }
  </style>
</head>
<body>

  <div class="header">
    <a href="#" class="logo">
      <img src="../assets/logo.png" alt="Logo">
      <span>Pediatalk</span>
    </a>

    <div class="top-info">
      <div class="info-item">
        <img src="https://img.icons8.com/ios-filled/50/send-mass-email.png" alt="email">
        <a href="mailto:Pediatalk@gmail.co">Pediatalk@gmail.co</a>
      </div>
      <div class="info-item">
        <img src="https://img.icons8.com/fluency/48/marker.png" alt="mapa">
        <a href="Ubicacion sin login.php">Ubicación</a>
      </div>
      <div class="info-item">
        <img src="https://img.icons8.com/ios-filled/50/whatsapp.png" alt="wa">
        <span>442-679-9313</span>
      </div>
    </div>

    <a href="../admin/Inicio_sesion_admin.php" class="admin-btn">
      <img src="https://img.icons8.com/ios-filled/50/settings.png" alt="admin">
      <span>Admin</span>
    </a>
  </div>

  <div class="hero-container">
    <div class="hero-text">
      <h1>Salud infantil al alcance de un clic</h1>
      <p>
        PEDIATALK es la innovadora aplicación de teleconsulta diseñada para brindar atención médica a los más pequeños desde la comodidad del hogar. 
        Conecta con pediatras certificados, agenda citas y lleva el historial médico de tus hijos.
      </p>
      
      <div class="cta-buttons">
        <a href="registro.php" class="btn btn-primary">Crear cuenta gratis</a>
        <a href="Inicio de sesion.php" class="btn btn-secondary">Iniciar sesión</a>
      </div>

      <div class="store-badges">
        <a href="https://play.google.com/store/games?hl=es_MX" target="_blank">
          <img src="../assets/google play.png" alt="Google Play">
        </a>
        <a href="https://www.apple.com/mx/app-store/" target="_blank">
          <img src="../assets/App Store.png" alt="App Store">
        </a>
      </div>
    </div>

    <div class="hero-image">
      <img src="../assets/publicidad1.png" alt="Pediatra videollamada">
    </div>
  </div>

  <div class="features-section">
    <div class="features-grid">
      <div class="feature-card">
        <h3>Videoconsultas Seguras</h3>
        <p>Sistema fácil de usar para que los padres reciban asesoría médica confiable sin salir de casa.</p>
      </div>
      <div class="feature-card">
        <h3>Historial Digital</h3>
        <p>Herramientas integrales para recordatorios de vacunas y seguimiento personalizado de la salud.</p>
      </div>
      <div class="feature-card">
        <h3>Pediatras Certificados</h3>
        <p>Nuestra plataforma solo conecta a familias con profesionales verificados y expertos en salud infantil.</p>
      </div>
    </div>
  </div>

  <div class="ads-section">
    <div class="section-title">Espacio Publicitario</div>
    
    <div class="ad-container ad-banner-full">
      <div class="ad-content">
        <h3 style="color:#ccc; text-align:center;">Coloca aquí tu Banner de Promociones (1000x250px)</h3>
      </div>
    </div>
    
    <br>

    <div style="display:flex; gap:20px;">
        <div class="ad-container" style="flex:1;">
            <p style="color:#ccc;">Publicidad Cuadrada 1</p>
        </div>
        <div class="ad-container" style="flex:1;">
            <p style="color:#ccc;">Publicidad Cuadrada 2</p>
        </div>
    </div>
  </div>

  <footer>
    <p>&copy; 2025 Pediatalk - Todos los derechos reservados</p>
  </footer>

</body>
</html>