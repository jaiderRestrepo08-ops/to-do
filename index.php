<?php 
include "config/conexion.php";

$con = Conexion();
$sql= "SELECT * FROM tareas";
$query = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">

    <title>Document</title>
</head>
<body>
    <div class="formulario_tarea">
        <form action="tareas/agregar_tarea.php" method="post">
            <input type="text" name="tarea" id="tarea" placeholder="tarea o pendiente">
            <input type="text" name="fecha" id="" placeholder="fecha">
            <input type="time" name="hora" id="" placeholder="hora">

            <input type="submit" value="añadir tarea">
        </form>
    </div>

    <div class="lista">
        <h2>to-do Tareas</h2>

        <?php if (isset($_GET['msg']) && $_GET['msg']==="completada"):  ?>
            <p style="color: green;"> Tarea completada </p>
        <?php endif; ?>

        <?php if (isset($_GET['msg']) && $_GET['msg']==="delete"):  ?>
            <p style="color: red;"> Tarea eliminada </p>
        <?php endif; ?>

        <?php if (isset($_GET['msg']) && $_GET['msg']==="update"):  ?>
            <p style="color: green;"> Tarea actualizada </p>
        <?php endif; ?>

        <?php if (isset($_GET['msg']) && $_GET['msg']==="agregar"):  ?>
            <p style="color: green;"> Tarea agregada </p>
        <?php endif; ?>

        <ul>
            <?php while ($row = $query->fetch_assoc()): ?>
                <li class="<?= $row['completada']? 'done':'' ?>">
                    <?= $row['id'] ?>
                    <?= $row['tarea'] ?>
                    <?= $row['dia'] ?>
                    <?= $row['hora'] ?>
                    
                    <a href="tareas/completada.php?id=<?= $row['id'] ?>">✅</a>
                    <a href="tareas/eliminar_tarea.php?id=<?= $row['id'] ?>">❌</a>
                    <a href="tareas/nueva_tarea.php?id=<?= $row['id'] ?>">📝</a>
                </li>
            <?php endwhile; ?>
        </ul>
    </div>
</body>
</html>