<?php
include("conexion.bd.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombres'];
    $correo = $_POST['correo'];
    $contrasena = password_hash($_POST['pasword'], PASSWORD_DEFAULT); // Encriptar la contraseña

    // Verificar que los campos no estén vacíos
    if (empty($nombre) || empty($correo) || empty($contrasena)) {
        echo "Todos los campos son obligatorios.";
    } else {
        // Insertar en la base de datos
        $sql = "INSERT INTO clientes (nombres, correo, clave) VALUES ('$nombre', '$correo', '$contrasena')";
        
        if ($conexion->query($sql) === TRUE) {
            echo "Nuevo registro creado con éxito";
        } else {
            echo "Error: " . $sql . "<br>" . $conexion->error;
        }
    }

    $conexion->close();
}
?>
