<?php
include_once "../class/produtos.class.php";
include_once "../class/produtosDAO.class.php";

if (!isset($_POST["id_produto"])) {
    die("Erro: id não enviado no formulário.");
}

$obj = new produtos();
$obj->setId_produto($_POST["id_produto"]);
$obj->setId_categorias($_POST["id_categorias"]);
$obj->setClassificação($_POST["classificação"]);
$obj->setValidade($_POST["validade"]);
$obj->setPreço($_POST["preço"]);
$obj->setNome($_POST["nome"]);

$objDAO = new produtosDAO();
$retorno = $objDAO->editar($obj);

if($retorno)
    header("location:listar.php?editarOk");
else
    header("location:listar.php?editarErro");
