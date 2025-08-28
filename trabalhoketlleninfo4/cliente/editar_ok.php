<?php
//echo"<pre>";
//print_r($_POST);
include_once "../class/clientes.class.php";
include_once "../class/clientesDAO.class.php";


$obj = new cliente();
$obj->setIdcliente($_POST["clientes"]);
$obj->setNome($_POST["nome"]);
$obj->setEmail($_POST["email"]);
$obj->setEndereço($_POST["endereço"]);
$obj->setSenha($_POST["senha"]);;
$objDAO = new clientesDAO();
$retorno = $objDAO->editar($obj);
if($retorno)
    header("location:listar.php?editarOk");
else
    header("location:listar.php?editarErro");
?>