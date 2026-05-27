<!DOCTYPE html>
<html>
<head>
    <title>Form6</title>
</head>
<body>

<form method="post">

    Escolha uma cor:
    <select name="cor">
        <option value="Azul">Azul</option>
        <option value="Verde">Verde</option>
        <option value="Vermelho">Vermelho</option>
    </select>

    <input type="submit" value="Enviar">

</form>

<?php

if($_POST){

    $cor = $_POST["cor"];

    echo "<br>Cor escolhida: $cor";
}

?>

</body>
</html>