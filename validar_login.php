<?php
// Archivo: validar_login.php
session_start();
include('../includes/conexion.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $conexion->real_escape_string($_POST['Usuario']); 
    $pass = $_POST['contrasena']; 

    $stmt = $conexion->prepare("SELECT * FROM pediatalk WHERE Usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // Verifica contraseña (texto plano o hash)
        if ($pass == $row['Contraseña'] || password_verify($pass, $row['Contraseña'])) { 
            $_SESSION['id_usuario'] = $row['id'];
            $_SESSION['Nombre'] = $row['Nombre'];
            $_SESSION['Usuario'] = $row['Usuario']; 

            header("Location: Perfiles Usuarios.php"); // Redirección corregida
            exit();
        } else {
            header("Location: Inicio de sesion.php?error=Contraseña incorrecta");
            exit();
        }
    } else {
        header("Location: Inicio de sesion.php?error=Usuario no encontrado");
        exit();
    }
}
?>