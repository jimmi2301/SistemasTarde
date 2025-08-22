<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>SALUDO</h1>
    <?php
    $nombre="Juan";
    saludar($nombre);
    
    $nombre1="paola";
    saludar($nombre1);
    
    //Programar la funcion Saludar
    function saludar($n1){
        echo"Hola $n1 , bienvenido a mi pagina web!<br>";

    }
    
    ?>
</body>
</html>