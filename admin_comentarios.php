<?php
session_start();
if (!isset($_SESSION['admin_id'])) { 
    session_destroy();
    // Ajusta si tu archivo de login se llama diferente
    header("Location: Inicio_sesion_admin.php?error=Acceso restringido a Administradores");
    exit();
}
// 1. CONEXIÓN
$conn = new mysqli("localhost", "root", "", "pediatalk");

// Verificar errores de conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// 2. BORRAR COMENTARIO
if (isset($_GET['borrar'])) {
    $id_borrar = intval($_GET['borrar']);
    $conn->query("DELETE FROM comentarios WHERE id = $id_borrar");
    header("Location: admin_comentarios.php"); 
    exit();
}

// 3. CONSULTA (AQUÍ ESTÁ LA SOLUCIÓN)
// Usamos LEFT JOIN en la tabla 'pediatalk' para que, si el usuario con ID 1
// fue borrado, el comentario aparezca de todas formas.
$sql = "SELECT c.*, 
               u.Nombre as nombre_usuario, 
               p.nombre as nombre_doctor 
        FROM comentarios c
        LEFT JOIN pediatalk u ON c.usuario_id = u.id  
        LEFT JOIN pediatras p ON c.pediatra_id = p.cedula
        ORDER BY c.fecha DESC";

$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Admin - Comentarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .badge-app { background-color: #6f42c1; color: white; }
        .badge-doc { background-color: #0d6efd; color: white; }
    </style>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="fas fa-comments text-primary"></i> Gestión de Reseñas</h4>
            <a href="Menu Admin.php" class="btn btn-secondary btn-sm">Volver</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Fecha</th>
                            <th>Usuario</th>
                            <th>Destino</th>
                            <th>Calificación</th>
                            <th>Comentario</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($resultado && $resultado->num_rows > 0): ?>
                            <?php while($row = $resultado->fetch_assoc()): ?>
                                <?php 
                                    // Configuración visual
                                    if($row['tipo'] == 'APP'){
                                        $badge = '<span class="badge badge-app"><i class="fas fa-mobile-alt"></i> App</span>';
                                        $destino = "Soporte Técnico";
                                    } else {
                                        $badge = '<span class="badge badge-doc"><i class="fas fa-user-md"></i> Pediatra</span>';
                                        $destino = $row['nombre_doctor'] ? "Dr. ".$row['nombre_doctor'] : "<span class='text-danger'>Doctor no encontrado</span>";
                                    }

                                    // Si el usuario no existe (LEFT JOIN devolvió NULL), mostramos aviso
                                    $nombre_usuario = $row['nombre_usuario'] ? htmlspecialchars($row['nombre_usuario']) : "<span class='text-muted fst-italic'>Usuario Eliminado (ID: {$row['usuario_id']})</span>";
                                ?>
                                <tr>
                                    <td class="small text-muted">
                                        <?php echo date('d/m/Y', strtotime($row['fecha'])); ?><br>
                                        <?php echo date('H:i', strtotime($row['fecha'])); ?>
                                    </td>
                                    <td><?php echo $nombre_usuario; ?></td>
                                    <td>
                                        <?php echo $badge; ?><br>
                                        <small class="text-muted"><?php echo $destino; ?></small>
                                    </td>
                                    <td class="text-warning">
                                        <?php echo str_repeat('<i class="fas fa-star"></i>', $row['calificacion']); ?>
                                        <small class="text-dark">(<?php echo $row['calificacion']; ?>)</small>
                                    </td>
                                    <td><?php echo nl2br(htmlspecialchars($row['comentario'])); ?></td>
                                    <td>
                                        <a href="?borrar=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar?');">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i><br>
                                    <span class="text-muted">No se encontraron comentarios en la base de datos.</span>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>