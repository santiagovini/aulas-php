<!DOCTYPE html>
<html>
<head>
    <title>Formulário 2</title>
</head>
<body>

<form action="acao.php" method="post">
    Idade:
    <input type="number" name="idade">

    <input type="submit" value="Enviar">
</form>
<?php

$idade = $_POST["idade"];

echo "Sua idade é: $idade anos";

?>
</body>
</html>