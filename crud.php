<?php
include("conexion.php");

$resultado = $conexion->query("SELECT * FROM registros");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CRUD de Usuarios</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
    background:radial-gradient(circle,#b026ff,#4b0082,#14001f);
    font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
}

.contenedor{
    width:100%;
    max-width:1200px;
    background:#1c0f2e;
    border:1px solid #5a2ea6;
    border-radius:20px;
    padding:30px;
    box-shadow:0 10px 25px rgba(0,0,0,.7);
    overflow-x:auto;
}

.titulo{
    text-align:center;
    color:#e6dcff;
    font-size:2.3rem;
    margin-bottom:10px;
}

.subtitulo{
    text-align:center;
    color:#ccc;
    margin-bottom:20px;
}

.nuevo{
    display:inline-block;
    margin-bottom:20px;
    padding:12px 20px;
    background:#b026ff;
    color:white;
    text-decoration:none;
    border-radius:12px;
    font-weight:bold;
    transition:.3s;
}

.nuevo:hover{
    background:#8e24aa;
    transform:scale(1.05);
}

table{
    width:100%;
    border-collapse:separate;
    border-spacing:0 15px;
    table-layout:fixed;
}

th{
    color:#b026ff;
    font-size:20px;
    font-style:italic;
    text-align:center;
    padding:10px;
}

td{
    background:rgba(20,10,36,.85);
    color:white;
    text-align:center;
    padding:15px 10px;
    border-top:1px solid #5a2ea6;
    border-bottom:1px solid #5a2ea6;
    word-wrap:break-word;
}

td:first-child{
    border-left:1px solid #5a2ea6;
    border-top-left-radius:14px;
    border-bottom-left-radius:14px;
}

td:last-child{
    border-right:1px solid #5a2ea6;
    border-top-right-radius:14px;
    border-bottom-right-radius:14px;
}

.acciones{
    display:flex;
    justify-content:center;
    gap:10px;
}

.editar,
.eliminar{
    text-decoration:none;
    color:white;
    padding:10px 16px;
    border-radius:12px;
    border:1px solid #5a2ea6;
    background:rgba(255,255,255,.08);
    transition:.3s;
    font-size:14px;
}

.editar:hover{
    background:#b026ff;
}

.eliminar:hover{
    background:#7b1fa2;
}

.pass{
    background:transparent;
    border:none;
    color:white;
    text-align:center;
    width:120px;
}

.ver{
    padding:8px 12px;
    border-radius:10px;
    border:1px solid #5a2ea6;
    background:rgba(255,255,255,.1);
    color:white;
    cursor:pointer;
}

.ver:hover{
    background:#5a2ea6;
}

@media(max-width:768px){
    .acciones{
        flex-direction:column;
    }
}

</style>
</head>

<body>

<div class="contenedor">

    <!-- CRUD -->
    <h1 class="titulo">CRUD de Usuarios</h1>
    <p class="subtitulo">Crear, Leer, Actualizar y Eliminar usuarios</p>

    <!-- CREATE -->
    <a href="registro.php" class="nuevo">+ Nuevo Usuario</a>

    <!-- READ -->
    <table>

        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Password</th>
            <th>Acciones</th>
        </tr>

        <?php while($fila = $resultado->fetch_assoc()) { ?>

        <tr>
            <td><?php echo $fila['id_usuarios']; ?></td>
            <td><?php echo $fila['Nombre']; ?></td>
            <td><?php echo $fila['Email']; ?></td>

            <td>
                <input type="password"
                       value="<?php echo htmlspecialchars($fila['password']); ?>"
                       readonly
                       class="pass">

                <button type="button" class="ver" onclick="mostrar(this)">
                    Ver
                </button>
            </td>

            <td>
                <div class="acciones">

                    <!-- UPDATE -->
                    <a class="editar"
                       href="editar.php?id=<?php echo $fila['id_usuarios']; ?>">
                        Editar
                    </a>

                    <!-- DELETE -->
                    <a class="eliminar"
                       href="eliminar.php?id=<?php echo $fila['id_usuarios']; ?>"
                       onclick="return confirm('¿Deseas eliminar este usuario?')">
                        Eliminar
                    </a>

                </div>
            </td>
        </tr>

        <?php } ?>

    </table>

</div>

<!-- JS para mostrar contraseña -->
<script>

function mostrar(btn){
    let input = btn.previousElementSibling;

    if(input.type === "password"){
        input.type = "text";
        btn.textContent = "Ocultar";
    }else{
        input.type = "password";
        btn.textContent = "Ver";
    }
}

</script>

</body>
</html>