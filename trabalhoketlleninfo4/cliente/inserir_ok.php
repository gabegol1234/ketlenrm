<?php
//echo"<pre>";
//print_r($_POST);
include_once "../class/clientes.class.php";
include_once "../class/clientesDAO.class.php";


$obj = new cliente();
$obj->setNome($_POST["nome"]);
$obj->setEmail($_POST["email"]);
$obj->setEndereço($_POST["endereço"]);
$obj->setSenha($_POST["senha"]);
$objDAO = new clientesDAO();
$retorno = $objDAO->inserir($obj);
if($retorno)
    echo "adicionado com sucesso";
else
    echo "Erro!por favor,consulte um adm";
?>