<?php
/**
 * MOTOR.PHP
 * Núcleo del workflow - Carga la pantalla correspondiente al proceso actual
 */

// Incluir conexión
include "conexion.inc.php";

// Verificar que lleguen los parámetros necesarios
if (!isset($_GET['cod_flujo']) || !isset($_GET['cod_proceso'])) {
    echo "Error: Faltan parámetros cod_flujo o cod_proceso.";
    exit;
}

// Obtener y limpiar parámetros
$cod_flujo = mysqli_real_escape_string($con, $_GET['cod_flujo']);
$cod_proceso = mysqli_real_escape_string($con, $_GET['cod_proceso']);

// Consultar el flujo para obtener la pantalla a mostrar
$sql = "SELECT * FROM flujo 
        WHERE codflujo='$cod_flujo' 
        AND codproceso='$cod_proceso' 
        LIMIT 1";
        
$resultado = mysqli_query($con, $sql);

// Verificar que la consulta fue exitosa
if (!$resultado) {
    echo "Error en la consulta: " . mysqli_error($con);
    exit;
}

// Obtener datos del proceso
$fila = mysqli_fetch_assoc($resultado);
$pantalla = $fila['pantalla'] ?? null;
$rol = $fila['rol'] ?? 'Sin rol';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Workflow - Proceso <?php echo $cod_proceso; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
        }
        .info-proceso {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .contenido-pantalla {
            background: #fff;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .botones {
            text-align: center;
            margin-top: 20px;
        }
        input[type="submit"] {
            padding: 10px 30px;
            margin: 0 10px;
            font-size: 16px;
            cursor: pointer;
            border-radius: 5px;
            border: none;
        }
        input[name="Anterior"] {
            background-color: #ff9800;
            color: white;
        }
        input[name="Siguiente"] {
            background-color: #4CAF50;
            color: white;
        }
        input[type="submit"]:hover {
            opacity: 0.8;
        }
        label {
            display: inline-block;
            width: 100px;
            font-weight: bold;
        }
        input[type="text"] {
            padding: 5px;
            margin: 5px 0;
            width: 300px;
        }
    </style>
</head>
<body>

    <!-- Información del proceso actual -->
    <div class="info-proceso">
        <h3>Información del Proceso</h3>
        <p><strong>Flujo:</strong> <?php echo htmlspecialchars($cod_flujo); ?></p>
        <p><strong>Proceso:</strong> <?php echo htmlspecialchars($cod_proceso); ?></p>
        <p><strong>Rol:</strong> <?php echo htmlspecialchars($rol); ?></p>
        <p><strong>Pantalla:</strong> <?php echo htmlspecialchars($pantalla ?? 'No definida'); ?></p>
    </div>

    <!-- Formulario con la pantalla cargada dinámicamente -->
    <form action="procesar.php" method="GET">
        
        <div class="contenido-pantalla">
            <?php
            // Cargar la pantalla correspondiente
            if ($pantalla) {
                $archivo_pantalla = $pantalla . '.inc.php';
                
                if (file_exists($archivo_pantalla)) {
                    include $archivo_pantalla;
                } else {
                    echo "<p style='color: red;'>Error: La pantalla '$archivo_pantalla' no existe.</p>";
                }
            } else {
                echo "<p style='color: red;'>No hay pantalla definida para este proceso.</p>";
            }
            ?>
        </div>

        <!-- Campos ocultos para mantener el contexto -->
        <input type="hidden" name="cod_flujo" value="<?php echo htmlspecialchars($cod_flujo); ?>">
        <input type="hidden" name="cod_proceso" value="<?php echo htmlspecialchars($cod_proceso); ?>">
        
        <!-- Botones de navegación -->
        <div class="botones">
            <input type="submit" value="Anterior" name="Anterior"/>
            <input type="submit" value="Siguiente" name="Siguiente"/>
        </div>
    </form>

</body>
</html>