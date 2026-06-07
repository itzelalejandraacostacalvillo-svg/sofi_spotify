<!DOCTYPE html>
<html>
<head>
    <title>Spotify - Login</title>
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

    h2 { color: #e6dcff; }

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
    }

    .btn-principal {
        width: 100%;
        padding: 12px;
        background: linear-gradient(135deg, #6a00ff, #b026ff);
        border: none;
        border-radius: 10px;
        color: white;
        margin-top: 20px;
        cursor: pointer;
    }

    .error {
        color: #ff7a7a;
        margin-top: 10px;
        font-size: 14px;
    }

    .registro {
        margin-top: 15px;
        font-size: 14px;
        color: #aaa;
    }

    .registro a {
        color: #b026ff;
        text-decoration: none;
        font-weight: bold;
    }
    </style>
</head>

<body>

<div class="contenedor">

    <div class="logo"></div>
    <h2>Spotify</h2>

    <form action="validar.php" method="POST">

        <label>Usuario</label>
        <input type="text" name="usuario" required>

        <label>Contraseña</label>
        <input type="password" name="password" required>

        <!-- 👇 MENSAJE AQUÍ MISMO -->
        <?php
        if(isset($_GET['error'])){
            echo "<div class='error'>".$_GET['error']."</div>";
        }
        ?>

        <button class="btn-principal" type="submit">
            Iniciar sesión
        </button>

    </form>

    <div class="registro">
        ¿No tienes cuenta?
        <a href="registro.php">Regístrate aquí</a>
    </div>

</div>

</body>
</html>