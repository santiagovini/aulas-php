<!DOCTYPE html>
<html>
<head>
    <title>Formulário 4</title>
</head>
<body>

<form action="recebe_dados.php" method="post">

    Nome:
    <input type="text" name="nome"><br><br>

    Email:
    <input type="email" name="email"><br><br>

    <input type="submit" value="Enviar">

</form>
<?php

$nome = $_POST["nome"];
$email = $_POST["email"];

echo "Nome: $nome <br>";
echo "Email: $email";

?>
</body>
</html>