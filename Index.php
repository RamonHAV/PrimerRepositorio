<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<h1> CRUD CON PHP Y MYSQL SERVER </h1>

<?php
 //   include_once('./Clases/Conexion.php');
 //   $consulta = Cconexion::ConexionDB();
?>

<div>
    <form action="Procesar.php" method="POST">   
	    
        <label for="dni">DNI:</label><br>
        <input type="text" id="dni" name="dni" required><br><br>

        <label for="nombres">Nombre:</label><br>
        <input type="text" id="nombre" name="nombre" required><br><br>

        <label for="apellidos">Apellido:</label><br>
        <input type="text" id="apellido" name="apellido" required><br><br>

        <label for="edad">Edad:</label><br>
        <input type="number" id="edad" name="edad" min="0" required><br><br>

        <button type="submit">Guardar datos</button>

    </form>
</div>

<br></br>

<div> 
    <table>
        <tr> 
            <th>Codigo</th>
            <th>DNI</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Edad</th>  
            <th>Accion</th>                
        </tr> 

        <tbody>
            <?php
                include_once('./Clases/CAlumnos.php');
                $consulta = CAlumnos::MostarAlumnos();

                foreach ($consulta as $fila){
                    echo "<tr>";
                        echo "<td>".$fila['Codigo']."</td>";
                        echo "<td>".$fila['DNI']."</td>";
                        echo "<td>".$fila['Nombre']."</td>";
                        echo "<td>".$fila['Apellido']."</td>";
                        echo "<td>".$fila['Edad']."</td>";
                        echo "<td>"."<input type =\"submit\" value = \"Selecionar\" onClick=\"Selecionar()\"></input>".
                        "</td>";                  
                    echo "</tr>";
                }

            ?>
        </tbody>   
        
    </table>
</div>

<br></br>
<input type = "submit" value = "Guardar"> 
<input type = "submit" value = "Modificar"> 
<input type = "submit" value = "Eliminar">       

</body>
</html>

<Style>
    table,
    th,
    td{
        border : 1px solid black; 
    }
</Style>