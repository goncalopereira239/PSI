<?php
    $nome = $_GET["nome"];
    if($_SERVER["REQUEST_METHOD"] == "GET"){
    echo "Olá " . $nome . "bem vindo ao meu site";
    }
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="#" method="GET">
        <input type="text" name="nome">
        <input type="submit" value="Enviar">

    </form>
</body>
</html>