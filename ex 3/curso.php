<!DOCTYPE html>
<html>
<head>
    <title>Formulário 3</title>
</head>
<body>

<form action="curso.php" method="post">

    Nome:
    <input type="text" name="nome"><br><br>

    Curso:
    <input type="text" name="curso"><br><br>

    <input type="submit" value="Enviar">

</form>
<?php

$nome = $_POST["nome"];
$curso = $_POST["curso"];

echo "Aluno: $nome <br>";
echo "Curso: $curso";

?>
</body>
</html>