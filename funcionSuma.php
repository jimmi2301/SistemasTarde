<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>OPERACIONES</h1>
    <?php
    suma(80,15);
    resta(80,15);
    multiplicar(80,15);
    divicion(80,15);
    function suma($numero1,$numero2){
        $resultado = $numero1 + $numero2;
        echo"la suma es $resultado<br>";
    }
    function resta($numero1,$numero2){
        $resultado = $numero1 - $numero2;
        echo"la resta es $resultado<br>";
    }
    function multiplicar($numero1, $numero2){
        $resultado = $numero1 * $numero2;
        echo "la multiplicacion es $resultado<br>";
    }
    function divicion($numero1,$numero2){
        $resultado = $numero1 / $numero2;
        echo "la division es $resultado";
    }
    ?>
</body>
</html>