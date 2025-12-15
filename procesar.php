<?php
/**
 * PROCESAR.PHP
 * Determina el siguiente o anterior proceso según el botón presionado
 */

// Incluir conexión
include "conexion.inc.php";

// Obtener parámetros del formulario
$cod_flujo = $_GET["cod_flujo"];
$cod_proceso = $_GET["cod_proceso"];

// ============================================
// BOTÓN "SIGUIENTE" - Buscar el proceso siguiente
// ============================================
if (isset($_GET["Siguiente"])) {
    
    // Consultar cuál es el proceso siguiente
    $sql = "SELECT * FROM flujo 
            WHERE codflujo='$cod_flujo' 
            AND codproceso='$cod_proceso'";
            
    $resultado = mysqli_query($con, $sql);
    $fila = mysqli_fetch_array($resultado);
    
    // Obtener el código del proceso siguiente
    $proceso = $fila["cod_procesosiguiente"];
    
    // Si no hay proceso siguiente (es NULL), es el final
    if ($proceso == NULL) {
        echo "<h2>Proceso Finalizado</h2>";
        echo "<p>No hay más procesos en este flujo.</p>";
        echo "<a href='index.php'>Volver al inicio</a>";
        exit;
    }
}

// ============================================
// BOTÓN "ANTERIOR" - Buscar el proceso anterior
// ============================================
else if (isset($_GET["Anterior"])) {
    
    // Consultar cuál proceso tiene como "siguiente" al proceso actual
    // Es decir, buscar el proceso cuyo cod_procesosiguiente sea el actual
    $sql = "SELECT * FROM flujo 
            WHERE codflujo='$cod_flujo' 
            AND cod_procesosiguiente='$cod_proceso'";
            
    $resultado = mysqli_query($con, $sql);
    $fila = mysqli_fetch_array($resultado);
    
    // Si no hay resultado, es el primer proceso
    if (!$fila) {
        echo "<h2>Inicio del Proceso</h2>";
        echo "<p>Ya estás en el primer proceso del flujo.</p>";
        echo "<a href='index.php'>Volver al inicio</a>";
        exit;
    }
    
    // Obtener el código del proceso anterior
    $proceso = $fila["codproceso"];
}

// ============================================
// Redirigir al motor con el nuevo proceso
// ============================================
header("Location: motor.php?cod_flujo=$cod_flujo&cod_proceso=$proceso");
exit;

?>