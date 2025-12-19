<?php 
include "../config/conexion.php";

$con = Conexion();

$id=$_GET['id'];
$sql= "SELECT * FROM tareas WHERE id='$id'";
$query = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php while($row= $query->fetch_assoc()): ?>
    <form action="editar_tarea.php" method="post">

        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <label for="tarea">tarea</label>
        <input type="text" name="tarea" id="tarea" value="<?= $row['tarea'] ?>">
        
        <label for="dia">Dia</label>
        <input type="text" name="dia" id="dia" value=<?= $row['dia'] ?>>
        
        <label for="hora">hora</label>
        <input type="time" name="hora" id="hora" value="<?= $row['hora'] ?>">

        <input type="submit" value="actualizar">
    </form>
    <?php endwhile; ?>
</body>
</html>