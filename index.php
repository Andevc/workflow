<?php
/**
 * INDEX.PHP
 * Muestra los procesos pendientes del usuario actual
 */

// Iniciar sesión
session_start();

// Incluir conexión
include "conexion.inc.php";

// Asignar usuario (simulación de login)
$_SESSION['usuario'] = 'jperez';

// Consultar procesos pendientes (sin fecha final)
$sql = "SELECT * FROM seguimiento 
        WHERE fechafinal IS NULL 
        AND usuario='".$_SESSION['usuario']."'";
        
$resultado = mysqli_query($con, $sql); 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Procesos Pendientes</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        a {
            color: #4CAF50;
            text-decoration: none;
            font-weight: bold;
        }
        a:hover {
            text-decoration: underline;
        }
        h2 {
            text-align: center;
        }
    </style>
</head>
<body>
    <h2>Mis Procesos Pendientes - Usuario: <?php echo $_SESSION['usuario']; ?></h2>
    
    <table>
        <tr>
            <th>Nro. Trámite</th>
            <th>Flujo</th>
            <th>Proceso</th>
            <th>Fecha Inicio</th>
            <th>Operaciones</th>
        </tr>
        
        <?php
        // Mostrar cada proceso pendiente
        while ($fila = mysqli_fetch_array($resultado)) {
            $nrotramite = $fila["nrotramite"];
            $cod_flujo = $fila["flujo"];
            $cod_proceso = $fila["proceso"];
            $fechainicio = $fila["fechainicio"];
            
            echo "<tr>";
            echo "<td>".$nrotramite."</td>";
            echo "<td>".$cod_flujo."</td>";
            echo "<td>".$cod_proceso."</td>";
            echo "<td>".$fechainicio."</td>";
            echo "<td>";
            echo "<a href='motor.php?cod_flujo=$cod_flujo&cod_proceso=$cod_proceso'>Continuar</a>";
            echo "</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>