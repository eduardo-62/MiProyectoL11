<?php
// Usando el nuevo usuario creado
$mysqli = new mysqli("localhost", "eduardo_user", "123e");

if ($mysqli->connect_error) {
    echo "Fallo al conectar a MariaDB: " . $mysqli->connect_error;
} else {
    echo "<h1>¡Éxito!</h1>";
    echo "La pila LAMP funciona correctamente con el nuevo usuario.";
}
?>
