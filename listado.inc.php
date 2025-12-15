<?php
/**
 * LISTADO.INC.PHP
 * Pantalla que muestra información de un alumno específico
 * Este archivo es incluido por motor.php
 */

// Incluir conexión (por si no está incluida)
if (!isset($con)) {
    include "conexion.inc.php";
}

// Consultar datos del alumno con CI = 45
$sql = "SELECT * FROM academico.alumno WHERE ci=45";
$resultado = mysqli_query($con, $sql);
$fila = mysqli_fetch_array($resultado);

// Obtener datos del alumno
$ci = $fila["ci"];
$nombre = $fila["nombre"];
$paterno = $fila["paterno"];
$materno = $fila["materno"];
?>

<!-- Título de la pantalla -->
<h3>Listado de Alumno</h3>

<!-- Formulario con datos del alumno -->
<div>
    <label>CI:</label>
    <input type="text" name="ci" value="<?php echo $ci; ?>">
    <br><br>
    
    <label>Nombre:</label>
    <input type="text" name="nombre" value="<?php echo $nombre; ?>">
    <br><br>
    
    <label>Paterno:</label>
    <input type="text" name="paterno" value="<?php echo $paterno; ?>">
    <br><br>
    
    <label>Materno:</label>
    <input type="text" name="materno" value="<?php echo $materno; ?>">
</div>