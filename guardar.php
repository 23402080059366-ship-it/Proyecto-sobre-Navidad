<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Cartas de Navidad</title>

<style>
    body{
        font-family: Arial, sans-serif;
        background:#a70000;
        text-align: center;
        padding: 30px;
    }

    h1{
    	color: white;
        font-size: 40px;
        margin-bottom: 20px;
        text-shadow: 2px 2px 6px black;
    }

    /* Cuadro donde aparecerá el mensaje */
    .msg{
        background: rgba(255,255,255,0.9);
        padding: 15px;
        border-radius: 10px;
        width: 300px;
        margin: auto;
        color: #333;
        font-weight: bold;
        box-shadow: 0 0 12px rgba(0,0,0,0.6);
        margin-bottom: 30px;
    }

    /* Tabla navideña */
    table{
        margin: auto;
        width: 70%;
        border-collapse: collapse;
        background: rgba(255,255,255,0.9);
        color: #333;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 0 12px rgba(0,0,0,0.6);
    }

    th{
        background: #0c8a0c;
        color: white;
        padding: 12px;
        font-size: 18px;
    }

    td{
        padding: 10px;
        font-size: 16px;
    }

    tr:nth-child(even){
        background: #f3fff3;
    }

    tr:nth-child(odd){
        background: #ffffff;
    }

    tr:hover{
        background: #ffe3bd;
        transition: 0.3s;
        cursor: pointer;
    }
</style>
</head>

<body>

<h1>🎅 Cartas de Navidad 🎄</h1>

<?php 
$conexion = mysqli_connect("localhost", "root", "", "navidad");

if($_POST){
$n = $_POST['nom'];
$e = $_POST['ed'];
$d = $_POST['de'];

mysqli_query($conexion,"INSERT INTO carta (nombre, edad,deseo) VALUES ('$n', '$e','$d')") or die(mysql_error);

echo "<div class='msg'>Registro guardado correctamente 🎁</div>";
}

?>
</body>
</html>