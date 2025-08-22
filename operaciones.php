<html lang="en">
    <body>
    <h1> OPERACIONES </h1>
    <form method="POST" action=""></form>
    <label for="numero1">Numero1:</label>
    <input type="number" id="numero1" name="numero1" required>
    <br><br>
    <label for="numero2">Numero2:</label>
    <input type="number" id="numero2" name="numero2" required>
    <br><br>
    <input type="submit" value="Calcular">
    </form>
    </body>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        //VEREFICA si se han enviado los datos del formulario
        //Capta los datos del formulario y los almacena en variables
        $numero1 = $_POST[`numero1`];
        $numero2 = $_POST[`numero2`];

        // Realiza las operaciones

        $suma=$numero1+$nuero2;
        $resta=$numero1-$numero2;
        $multiplicacion=$numero1*$numero2;
        $division=$numero1/$numero2;
        $modulo=$numero1%$numero2;
        $potencia=pow($numero1,$$numero2);
        $raiz=sqrt($numero1);

        //Mostrar resultados
        echo "<h2>Resultados</h2>";
        echo "<ul>";
        echo "<li><strongs"
    }
