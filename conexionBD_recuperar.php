<?php
// 1. Incluir tu conexión
include('../includes/conexion.php');

// Función para limpiar los datos (la misma que usas)
function validate($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// 2. Verificar que los datos del formulario de reseteo llegaron
if (isset($_POST['Usuario']) && isset($_POST['contraseña']) && isset($_POST['password_confirmar'])) {
    
    $Usuario = validate($_POST['Usuario']);
    $ContraseñaNueva = validate($_POST['contraseña']);
    $ContraseñaConfirmar = validate($_POST['password_confirmar']);

    // 3. Validaciones
    if (empty($Usuario)) {
        header("Location: recuperar.php?error=El usuario es requerido"); // Asumo que tu pág se llama recuperar.php
        exit();
    } elseif (empty($ContraseñaNueva)) {
        header("Location: recuperar.php?error=La nueva contraseña es requerida");
        exit();
    } elseif ($ContraseñaNueva !== $ContraseñaConfirmar) {
        // Esta es la validación de servidor que complementa tu JavaScript
        header("Location: recuperar.php?error=Las contraseñas no coinciden");
        exit();
    }

    // 4. ¡¡IMPORTANTE!! Hashear la nueva contraseña
    // Nunca guardes contraseñas en texto plano
    $password_hash = password_hash($ContraseñaNueva, PASSWORD_DEFAULT);

    // 5. El comando UPDATE para cambiar la contraseña
    $Sql = "UPDATE pediatalk SET Contraseña = ? WHERE Usuario = ?";
    
    $stmt = mysqli_prepare($conexion, $Sql);
    // "ss" significa que estás enviando dos strings (string, string)
    mysqli_stmt_bind_param($stmt, "ss", $password_hash, $Usuario);
    mysqli_stmt_execute($stmt);

    // 6. Comprobar si se actualizó algo
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        // Éxito: Se actualizó la fila. Manda al inicio de sesión con mensaje.
        header("Location: inicio de sesion.php?success=Contraseña actualizada con éxito");
        exit();
    } else {
        // Error: No se actualizó nada (probablemente porque el usuario no existía)
        header("Location: recuperar.php?error=El usuario no existe o la contraseña no pudo ser actualizada");
        exit();
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conexion);

} else {
    // Si alguien entra al archivo sin enviar el formulario
    header("Location: recuperar.php?error=Por favor completa todos los campos");
    exit();
}
?>