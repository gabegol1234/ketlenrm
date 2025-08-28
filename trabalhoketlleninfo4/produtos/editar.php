<?php
include_once "../class/produtos.class.php";
include_once "../class/produtosDAO.class.php";
$id = $_GET["id"];
$objDAO = new produtosDAO();
$retorno = $objDAO->retornarUm($id);

  include_once "../class/categorias.class.php";
  include_once "../class/categoriasDAO.class.php";
  $objCategorias = new categoriasDao();
  $categorias = $objCategorias->listar();


?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto</title>
</head>

<body>
    <form action="editar_ok.php" method="post">
        <input type="hidden" name="id_produto" value="<?= $retorno["id_produto"] ?>" />
        
        nome:
        <input type="text" name="nome" value="<?= $retorno["nome"] ?>" />
        <br>

        preço:
        <input type="text" name="preço" value="<?= $retorno["preço"] ?>" />
        <br>

        validade:
        <input type="text" name="validade" value="<?= $retorno["validade"] ?>" />
        <br>

        classificaçaõ:
        <input type="text" name="classificação" value="<?= $retorno["classificação"] ?>" />
        <br>

        id_categoria:
        <select name="id_categorias">
        <?php
        foreach($categorias as $linha){
         if($linha["id_categorias"] == $retorno["id_categoria"])
         echo "<option selected value='".$linha["id_categorias"]."'> ".$linha['nome']."</option>";
         else
           echo"<option value='".$linha["id_categorias"]."'>".$linha["nome"]."</option>";
        }
         ?>
        </select>

        <button type="submit">Salvar</button>
    </form>
</body>

</html>
