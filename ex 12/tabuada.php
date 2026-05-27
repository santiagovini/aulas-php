<!DOCTYPE html>
<html>
<head>
    <title>Peso Ideal</title>
</head>
<body>

<form method="post">

    Altura:
    <input type="text" name="altura"><br><br>

    Sexo:
    <select name="sexo">
        <option value="M">Masculino</option>
        <option value="F">Feminino</option>
    </select><br><br>

    <input type="submit" value="Calcular">

</form>

<?php

if($_POST){

    $altura = $_POST["altura"];
    $sexo = $_POST["sexo"];

    if($sexo == "M"){

        $peso = (72.7 * $altura) - 58;

    }else{

        $peso = (62.1 * $altura) - 44.7;
    }

    echo "<br>Peso ideal: " . number_format($peso, 2);
}

?>

</body>
</html>