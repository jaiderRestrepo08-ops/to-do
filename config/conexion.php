<?php 

function Conexion(){
    $host="localhost";
    $user="root";
    $pass="";
    $db="to_do";

    $con= mysqli_connect($host, $user, $pass, $db);
    return $con;

}




