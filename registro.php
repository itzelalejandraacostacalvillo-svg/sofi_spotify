<?php
include("conexion.php");
$mensaje = "";
if(isset($_POST['registrar'])){
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['correo']);
    $password = trim($_POST['password']);
    $confirmar = trim($_POST['confirmar']);
    if($nombre == "" || $email == "" || $password == "" || $confirmar == ""){
        $mensaje = "Todos los campos son obligatorios";
    }
    elseif(strlen($password) < 4){
        $mensaje = "La contraseña debe tener al menos 4 caracteres";
    }
    elseif($password != $confirmar){
        $mensaje = "Las contraseñas no coinciden";
    }
    else{
        $sql = "INSERT INTO registros (Nombre, Email, password, confirm_password)
                VALUES ('$nombre', '$email', '$password', '$confirmar')";
        if($conexion->query($sql) === TRUE){
            header("Location: canciones.php");
            exit();
        } else {
            $mensaje = "Error al registrar usuario";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Spotify - Registro</title>
    <style>
    body {
        margin: 0;
        padding: 0;
        background: radial-gradient(circle at center, #b026ff, #4b0082, #14001f);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }
    .contenedor {
        background: #1c0f2e;
        padding: 40px;
        border-radius: 20px;
        width: 340px;
        text-align: center;
        box-shadow: 0 10px 25px rgba(0,0,0,0.7);
        border: 1px solid #5a2ea6;
    }
    .logo {
        width: 80px;
        height: 80px;
        margin: 0 auto 10px;
        background-color: #b026ff;
        -webkit-mask: url('https://upload.wikimedia.org/wikipedia/commons/1/19/Spotify_logo_without_text.svg') no-repeat center;
        mask: url('https://upload.wikimedia.org/wikipedia/commons/1/19/Spotify_logo_without_text.svg') no-repeat center;
        -webkit-mask-size: contain;
        mask-size: contain;
    }
    h2 {
        color: #e6dcff;
    }
    .subtexto {
        color: #aaa;
        font-size: 14px;
        margin-bottom: 20px;
    }
    label {
        display: block;
        text-align: left;
        color: #cbb6ff;
        margin-top: 10px;
    }
    input {
        width: 100%;
        padding: 12px;
        margin-top: 5px;
        border-radius: 10px;
        border: 1px solid #5a2ea6;
        background: #140a24;
        color: white;
        box-sizing: border-box;
    }
    input:focus {
        outline: none;
        border-color: #b026ff;
        box-shadow: 0 0 8px #b026ff;
    }
    .btn-principal {
        width: 100%;
        padding: 12px;
        background: linear-gradient(135deg, #6a00ff, #b026ff);
        border: none;
        border-radius: 10px;
        color: white;
        margin-top: 15px;
        cursor: pointer;
    }
    .btn-principal:hover {
        opacity: 0.9;
    }
    .mensaje {
        color: #ff7a7a;
        font-size: 14px;
        font-weight: bold;
        margin-top: 12px;
        min-height: 20px;
    }
    </style>
</head>
<body>
<form method="POST">
<div class="contenedor">
    <div class="logo"></div>
    <h2>Spotify</h2>
    <p class="subtexto">Crea tu cuenta</p>
    <label>Nombre completo</label>
    <input type="text" name="nombre" placeholder="Ingresa tu nombre" required>
    <label>Correo electrónico</label>
    <input type="email" name="correo" placeholder="Ingresa tu correo" required>
    <label>Contraseña</label>
    <input type="password" name="password" placeholder="Crea una contraseña" required>
    <label>Confirmar contraseña</label>
    <input type="password" name="confirmar" placeholder="Repite la contraseña" required>
    <p class="mensaje">
        <?php echo $mensaje; ?>
    </p>
    <button class="btn-principal" type="submit" name="registrar">
        Registrarse
    </button>
</div>
</form>

</body>
</html>