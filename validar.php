<?php
include("conexion.php");
$usuario = trim($_POST['usuario'] ?? '');
$password = trim($_POST['password'] ?? '');
if($usuario === '' || $password === ''){
    header("Location: index.php?error=Todos los campos son obligatorios");
    exit();
}
if(strlen($password) < 4){
    header("Location: index.php?error=La contraseña debe tener al menos 4 caracteres");
    exit();
}
$sql = "SELECT * FROM registros WHERE Nombre='$usuario'";
$resultado = mysqli_query($conexion, $sql);

if(mysqli_num_rows($resultado) == 0){
    header("Location: index.php?error=Este usuario no existe");
    exit();
}
$fila = mysqli_fetch_assoc($resultado);

if($fila['password'] !== $password){
    header("Location: index.php?error=La contraseña es incorrecta");
    exit();
}
header("Location: canciones.php");
exit();
?> 