<!DOCTYPE html>
<html>
<head>
    <title>Média</title>
</head>
<body>

<form method="post">

    Nota 1:
    <input type="number" step="0.1" name="n1"><br><br>

    Nota 2:
    <input type="number" step="0.1" name="n2"><br><br>

    Nota 3:
    <input type="number" step="0.1" name="n3"><br><br>

    <input type="submit" value="Calcular">

</form>

<?php

if($_POST){

    $media = ($_POST["n1"] + $_POST["n2"] + $_POST["n3"]) / 3;

    echo "<br>Média: " . number_format($media, 2);

    if($media >= 7){

        echo "<br>APROVADO";

    }else{

        echo "<br>REPROVADO";
    }
}

?>

</body>
</html>