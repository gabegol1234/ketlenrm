<?php
//echo"<pre>";
//print_r($_POST);
include_once "../class/categorias.class.php";
include_once "../class/categoriasDAO.class.php";


$obj = new categorias();
$obj->setId_categorias($_POST["id_categorias"]);
$obj->setNome($_POST["nome"]);

$objDAO = new categoriasDAO();
$retorno = $objDAO->editar($obj);
if($retorno)
    header("location:listar.php?editarOk");
else
    header("location:listar.php?editarErro");
?>