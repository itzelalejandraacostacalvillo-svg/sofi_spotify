<?php
include("conexion.php");

$id = $_GET['id'];

$sql = "SELECT * FROM registros WHERE id_usuarios='$id'";
$resultado = $conexion->query($sql);
$fila = $resultado->fetch_assoc();

if(isset($_POST['actualizar'])){

    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $update = "UPDATE registros 
    SET Nombre='$nombre',
        Email='$email',
        password='$password'
    WHERE id_usuarios='$id'";

    if($conexion->query($update) === TRUE){
        header("Location: crud.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Spotify - Editar Usuario</title>

<style>
body{
    margin:0;
    padding:0;
    background: radial-gradient(circle at center, #b026ff, #4b0082, #14001f);
    font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.contenedor{
    background:#1c0f2e;
    padding:40px;
    border-radius:20px;
    width:340px;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.7);
    border:1px solid #5a2ea6;
}

.logo{
    width:80px;
    height:80px;
    margin:0 auto 10px;
    background-color:#b026ff;
    -webkit-mask:url('https://upload.wikimedia.org/wikipedia/commons/1/19/Spotify_logo_without_text.svg') no-repeat center;
    mask:url('https://upload.wikimedia.org/wikipedia/commons/1/19/Spotify_logo_without_text.svg') no-repeat center;
    -webkit-mask-size:contain;
    mask-size:contain;
}

h2{
    color:#e6dcff;
}

label{
    display:block;
    text-align:left;
    color:#cbb6ff;
    margin-top:10px;
}

input{
    width:100%;
    padding:12px;
    margin-top:5px;
    border-radius:10px;
    border:1px solid #5a2ea6;
    background:#140a24;
    color:white;
    box-sizing:border-box;
}

input:focus{
    outline:none;
    border-color:#b026ff;
    box-shadow:0 0 8px #b026ff;
}

button{
    width:100%;
    padding:12px;
    background:linear-gradient(135deg,#6a00ff,#b026ff);
    border:none;
    border-radius:10px;
    color:white;
    margin-top:20px;
    cursor:pointer;
    font-size:16px;
}
</style>

</head>
<body>

<div class="contenedor">

<div class="logo"></div>

<h2>Editar Usuario</h2>

<form method="POST">

<label>Nombre</label>
<input type="text" name="nombre"
value="<?php echo $fila['Nombre']; ?>">

<label>Email</label>
<input type="email" name="email"
value="<?php echo $fila['Email']; ?>">

<label>Contraseña</label>
<input type="text" name="password"
value="<?php echo $fila['password']; ?>">

<button type="submit" name="actualizar">
Actualizar Usuario
</button>

</form>

</div>

</body>
</html>
