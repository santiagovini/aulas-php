<!DOCTYPE html>
<html>
<head>
    <title>Checkbox</title>
</head>
<body>

<form action="checkbox.php" method="post">

    <input type="checkbox" name="esporte[]" value="Futebol"> Futebol <br>

    <input type="checkbox" name="esporte[]" value="Vôlei"> Vôlei <br>

    <input type="checkbox" name="esporte[]" value="Basquete"> Basquete <br><br>

    <input type="submit" value="Enviar">

</form>
<?php

if(isset($_POST["esporte"])){

    echo "Esportes escolhidos:<br>";

    foreach($_POST["esporte"] as $esporte){

        echo $esporte . "<br>";
    }
}

?>
</body>
</html>