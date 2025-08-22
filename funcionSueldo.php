<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>PLANILLA DE SUELDOS</h1>
    <form method="POST" action="">
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" required><br> 

        <br>

        <label for="sueldobasico">SUELDO BÁSICO:</label>
        <input type="number" name="sueldobasico" required><br> 

        <br>

        <label for="bono">BONO:</label>
        <input type="number" name="bono" required><br>

        <br>

        <input type="submit" value="Enviar">
        <input type="reset" value="Limpiar">
    </form>

<?php   
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nombre = $_POST['nombre'];
        $sueldobasico = $_POST['sueldobasico'];
        $bono = $_POST['bono'];

        if ($sueldobasico < 0 || $sueldobasico > 8000 || $bono < 0 || $bono > 1000) {
            echo "Por favor, ingresa valores válidos de sueldo y bono.";
            exit;
        } else {
            calcularSueldoFinal($nombre, $sueldobasico, $bono);
        }
    }

    function calcularSueldoFinal($nombre, $sueldobasico, $bono) {
        $descuentoAFP = $sueldobasico * 0.13;
        $sueldoFinal = $sueldobasico + $bono - $descuentoAFP;

        echo "<hr>";
        echo "Nombre del Empleado: $nombre <br>";
        echo "Sueldo Básico: $sueldobasico <br>";
        echo "Bono: $bono <br>";
        echo "Descuento AFP (13%): $descuentoAFP <br>";
        echo "Sueldo Total: $sueldoFinal <br>";
    }
?>
</body>
</html>