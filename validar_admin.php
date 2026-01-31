<?php
// Archivo: validar_admin.php
session_start();
include('../includes/conexion.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_admin = $conexion->real_escape_string($_POST['Usuario']); 
    $pass_admin = $_POST['contrasena'];

    $stmt = $conexion->prepare("SELECT * FROM administradores WHERE usuario = ?");
    $stmt->bind_param("s", $user_admin);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Verifica contraseña
        if ($pass_admin == $row['Contraseña'] || password_verify($pass_admin, $row['Contraseña'])) {
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['admin_nombre'] = isset($row['Nombre']) ? $row['Nombre'] : $user_admin;

            header("Location: Menu Admin.php"); // Redirección corregida
            exit();
        } else {
            header("Location: Inicio_sesion_admin.php?error=Contraseña incorrecta");
            exit();
        }
    } else {
        header("Location: Inicio_sesion_admin.php?error=Usuario no encontrado");
        exit();
    }
}
?>