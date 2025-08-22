<?php
include 'classcliente.php';

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $cliente1 = new Cliente($_POST['nombre1'], $_POST['nit1'], $_POST['correo']);
    echo "<h2>MOSTRAR DATOS DEL CLIENTE. </h2>";
    $cliente1->MostrarCliente;
}
else{
    ?>
    <link rel="stylesheet" href="ESTILO.CSS">
    <form method="post">
        <h2>Datos del Cliente</h2>
        Nombre: <input type="text" name="nombre1" required><br>
        NIT: <input type="Number" name="nit1" required><br>
        Correo: <input type="Email" name="correo" required><br>
        <input type="submit" value="Registrar Clientes">
    </form>
    <?php
}
?>