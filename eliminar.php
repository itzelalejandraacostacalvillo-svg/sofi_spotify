<?php
include("conexion.php");

$id = $_GET['id'];

$sql = "DELETE FROM registros WHERE id_usuarios='$id'";

if($conexion->query($sql) === TRUE){
    header("Location: crud.php");
    exit();
}else{
    echo "Error al eliminar";
}
?>