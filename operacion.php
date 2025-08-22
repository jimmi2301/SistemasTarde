<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operaciones</title>
</head>
<body>
    <h1>OPERACIONES MATEMATICA</h1>
    <?php
     sumar();
    restar();
    multiplicar();
    dividir();

    function sumar(){
        $numero1=20;
        $numero2=18;
        $resultado =$numero1+ $numero2;
        echo "La suma es: $resultado <br>";

    }

    function restar(){
        $numero1=20;
        $numero2=18;
        $resultado =$numero1+ $numero2;
        echo "La resta es: $resultado <br>";
    }

    function multiplicar(){
        $numero1=20;
        $numero2=18;
        $resultado =$numero1+ $numero2;
        echo "La multiplicacion  es: $resultado <br>";
    }

    function dividir(){
        $numero1=20;
        $numero2=18;
        $resultado =$numero1+ $numero2;
        echo "La division  es: $resultado <br>";
    }
     ?>
</body>
</html>