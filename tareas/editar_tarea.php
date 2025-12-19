<?php 
include "../config/conexion.php";

$con= Conexion();

$id=$_POST['id'];
$tarea= $_POST['tarea'];
$dia= $_POST['dia'];
$hora= $_POST['hora'];

$sql="UPDATE tareas SET tarea='$tarea', dia='$dia', hora='$hora' WHERE id='$id'";

$query=mysqli_query($con, $sql);

if ($query) {
    header("location: ../index.php?msg=update");
    exit();
}
?>