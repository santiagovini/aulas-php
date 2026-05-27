<!DOCTYPE html>
<html>
<head>
    <title>Tabuada</title>
</head>
<body>

<form action="tabuada.php" method="post">

    Digite um número de 1 a 10:
    <input type="number" name="numero">

    <input type="submit" value="Calcular">

</form>
<?php

$numero = $_POST["numero"];

if($numero < 1 || $numero > 10){

    echo "Número inválido";

}else{

    for($i = 1; $i <= 10; $i++){

        echo "$numero x $i = " . ($numero * $i) . "<br>";
    }
}

?>
</body>
</html>
