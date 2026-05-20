<?php

include("conexion.php");

$nombre = $_POST['nombre'];
$email = $_POST['email'];
$password = $_POST['password'];

$password = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios(nombre, email, password)
VALUES('$nombre', '$email', '$password')";

if($conn->query($sql) === TRUE){

    header("Location: ../index.php");
    exit();

}else{

    echo "Error: " . $conn->error;

}

$conn->close();

?>