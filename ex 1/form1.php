<!DOCTYPE html>
<html>
<head>
    <title>Formulário 1</title>
</head>
<body>

<form action="action.php" method="post">
    Nome:
    <input type="text" name="nome">

    <input type="submit" value="Enviar">

</form>
   <?php

$nome = $_POST["nome"];

echo "Olá, $nome";

?>
</body>
</html>
