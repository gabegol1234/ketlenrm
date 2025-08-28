<?php
include_once "../class/clientes.class.php";
include_once "../class/clientesDAO.class.php";
$id = $_GET["id"];
$objDAO = new clientesDAO();
$retorno = $objDAO->retornarUm($id);
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=<, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="editar_ok.php" method="post">
        nome:
        <input type="text" name="nome" value="<?=$retorno["nome"]?>" />
        <br>
        <input type="hidden" name="clientes" value="<?=$retorno["id_cliente"]?>" />
        email:
        <input type="text" name="email" value="<?=$retorno["email"]?>" />
        <br>
        endereço:
        <input type="text" name="endereço"value="<?=$retorno["endereço"]?>" />
        <br>
        senha:
        <input type="text" name="senha"value="<?=$retorno["senha"]?>" />
        <br>
        <button type="submit">Enviar </button>
</body>

</html>