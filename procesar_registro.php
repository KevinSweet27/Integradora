<?php
include('../includes/conexion.php');

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

if (isset($_POST['Usuario']) && isset($_POST['Correo']) && isset($_POST['contrasena']) && isset($_POST['Nombre'])) {
    $Usuario = trim($_POST['Usuario']);
    $Correo = trim($_POST['Correo']);                //Contraseña encriptada
    $Contraseña = password_hash($_POST['contrasena'], PASSWORD_DEFAULT );
    $Nombre = trim($_POST['Nombre']);

    if (empty($Usuario) || empty($_POST['contrasena']) || empty($Nombre)) {
        header("Location: registro.php?error=Todos los campos son requeridos");
        exit();
    }

    // Verificar si el usuario ya existe
    $Sql = "SELECT * FROM pediatalk WHERE Usuario = ?";
    $stmt = mysqli_prepare($conexion, $Sql);
    mysqli_stmt_bind_param($stmt, "s", $Usuario);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        header("Location: registro.php?error=El usuario ya existe");
        exit();
    }

    $Sql = "INSERT INTO pediatalk (Usuario, Correo, Contraseña, Nombre) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conexion, $Sql);
    mysqli_stmt_bind_param($stmt, "ssss", $Usuario, $Correo, $Contraseña, $Nombre);
    if (mysqli_stmt_execute($stmt)) {
        header("Location: inicio de sesion.php?success=Usuario registrado con éxito");
        exit();
    } else {
        header("Location: registro.php?error=Error al registrar el usuario");
        exit();
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conexion);
} else {
    header("Location: registro.php?error=Por favor completa todos los campos");
    exit();
}
?>