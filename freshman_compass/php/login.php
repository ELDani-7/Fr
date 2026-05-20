<?php

session_start();

include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM usuarios WHERE email = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("s", $email);

    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($usuario = $resultado->fetch_assoc()) {

        // VERIFICAR PASSWORD
        if (password_verify($password, $usuario['password'])) {

            $_SESSION['usuario_id'] = $usuario['usuario_ID'];
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['email'] = $usuario['email'];

            // REDIRECCIÓN
            header("Location: ../index.php");
            exit();

        } else {

            echo "Contraseña incorrecta 😭";

        }

    } else {

        echo "Usuario no encontrado 😭";

    }

}

?>