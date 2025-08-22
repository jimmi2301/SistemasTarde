<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>OPERACIONES</h1>
    <form method="POST" action="">
        <label for="nombre">Nombre :</label>
        <input type="text" id="nombre" name="nombre" required>
        <br><br>
        <label for="numero1">Numero1 :</label>
        <input type="number" id="numero1" name="numero1" required>
        <br><br>
        <label for="numero2">Numero2 :</label>
        <input type="number" id="numero2" name="numero2" required>
        <br><br>
        <label for="numero3">Numero3 :</label>
        <input type="number" id="numero3" name="numero3" required>
        <br><br>
        <input type="submit" value="Calcular">
        <input type="reset" value="Vaciar">
    </form>

    <?php
function calcularPromedio($nombre, $n1, $n2, $n3) {
    if (!is_numeric($n1) || !is_numeric($n2) || !is_numeric($n3)) {
        return "Por favor, ingrese números válidos.";
    }

    if ($n1 < 0 || $n2 < 0 || $n3 < 0) {
        return "Error: No se permiten números negativos.";
    }

    if ($n1 < 0 || $n1 > 100 || $n2 < 0 || $n2 > 100 || $n3 < 0 || $n3 > 100) {
        return "Error: Las notas deben estar entre 0 y 100.";
    }

    $promedio = ($n1 + $n2 + $n3) / 3;

    if ($promedio >= 61) {
        $estado = "Aprobado";
        return "El promedio es: $promedio<br>Estado: $estado<br>
        <strong>El estudiante $nombre ha aprobado.</strong>";
    } else {
        $estado = "Reprobado";
        return "El promedio es: $promedio<br>Estado: $estado<br>
        <strong>El estudiante $nombre ha reprobado.</strong>";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $numero1 = $_POST['numero1'];
    $numero2 = $_POST['numero2'];
    $numero3 = $_POST['numero3'];

    echo "<h2>RESULTADOS</h2>";
    echo calcularPromedio($nombre, $numero1, $numero2, $numero3);
}
?>

</body>
</html>
