<?php 

include "../config/conexion.php";

$con= Conexion();

$id=null;
$tarea= $_POST['tarea'];
$dia= $_POST['fecha'];
$hora= $_POST['hora'];

$sql="INSERT INTO tareas(tarea, dia, hora)
                    VALUES('$tarea', '$dia', '$hora')";

$query= mysqli_query($con, $sql);

if ($query) {
    header("location: ../index.php?msg=agregar");
    exit();
}
?>