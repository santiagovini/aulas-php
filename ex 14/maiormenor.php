<!DOCTYPE html>
<html>
<head>
    <title>Maior e Menor</title>
</head>
<body>

<form method="post">

    Número 1:
    <input type="number" name="n1"><br><br>

    Número 2:
    <input type="number" name="n2"><br><br>

    Número 3:
    <input type="number" name="n3"><br><br>

    Número 4:
    <input type="number" name="n4"><br><br>

    <input type="submit" value="Verificar">

</form>

<?php

if($_POST){

    $numeros = [
        $_POST["n1"],
        $_POST["n2"],
        $_POST["n3"],
        $_POST["n4"]
    ];

    echo "<br>Maior número: " . max($numeros);
    echo "<br>Menor número: " . min($numeros);
}

?>

</body>
</html>