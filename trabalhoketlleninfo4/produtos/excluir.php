<?php
include_once "../class/produtos.class.php";
include_once "../class/produtosDAO.class.php";
$id_produtos = isset($_GET["id"]) ? $_GET["id"] : null;
$objDAO = new produtosDAO();
$retorno = $objDAO->excluir($id_produtos);

if($retorno)
    header("location:listar.php?editarOk");
else
    header("location:listar.php?editarErro");
?>