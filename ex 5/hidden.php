<!DOCTYPE html>
<html>
<head>
    <title>Campo Hidden</title>
</head>
<body>

<form action="" method="post">

    Nome:
    <input type="text" name="nome">

    <input type="hidden" name="curso" value="DS">

    <input type="submit" value="Enviar">

</form>

<?php

if($_POST){

    $nome = $_POST["nome"];
    $curso = $_POST["curso"];

    echo "<br>Nome: $nome";
    echo "<br>Curso: $curso";
}

?>

</body>
</html>