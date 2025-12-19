<?php 

include "../config/conexion.php";

$con= Conexion();

$id =$_GET['id'];
$sql="UPDATE tareas SET completada=1 WHERE id='$id'";

$query= mysqli_query($con, $sql);

if ($query) {
    header("location: ../index.php?msg=completada");
    exit();
}
?>