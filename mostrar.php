<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Para ver la BD PhpMyAdmin</title>

<style>
    body{
        font-family: Arial, sans-serif;
        background:#a70000;
        text-align: center;
        padding: 30px;
    }

    h1{
    	color: white;
        font-size: 38px;
        margin-bottom: 25px;
        text-shadow: 2px 2px 6px black;
    }

    table{
        margin: auto;
        width: 70%;
        border-collapse: collapse;
        background: rgba(255, 255, 255, 0.85);
        color: #333;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 0 12px rgba(0,0,0,0.6);
    }

    th{
        background: #0a7d12;
        color: white;
        padding: 12px;
        font-size: 18px;
    }

    td{
        padding: 10px;
        font-size: 16px;
    }

    tr:nth-child(even){
        background: #f2fff3;
    }

    tr:nth-child(odd){
        background: #ffffff;
    }

    tr:hover{
        background: #ffeacb;
        cursor: pointer;
        transition: 0.3s;
    }
</style>
</head>

<body>

<h1>🎁 Cartas para Navidad 🎅</h1>

<?php
$conexion = mysqli_connect("localhost", "root", "", "navidad");
$sqlConsulta = "select * from carta";
$resultado = mysqli_query($conexion, $sqlConsulta);
?>

<table>
<thead>
<tr>
<th>Nombre</th>
<th>Edad</th>
<th>Deseo</th>
</tr>
</thead>

<?php
while($filas = mysqli_fetch_assoc($resultado)){
?>
<tr>
<td><?php echo $filas['nombre'] ?></td>
<td><?php echo $filas['edad'] ?></td>
<td><?php echo $filas['deseo'] ?></td>
</tr>
<?php
}
?>
</table>

</body>
</html>