<?php
include_once "../class/categorias.class.php";
include_once "../class/categoriasDAO.class.php";

$id = $_GET["id"];
$objDAO = new categoriasDAO();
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

     <input type="hidden" name="id_categorias" value="<?= $retorno["id_categorias"] ?>" />


    
     <br>
     
     <button type="submit">Salvar</button>
    </form>
    
</body>

</html>