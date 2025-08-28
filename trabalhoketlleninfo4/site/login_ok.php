<?php
//echo"<pre>";
//print_r($_POST);
include_once "../class/clientes.class.php";
include_once "../class/clientesDAO.class.php";


$obj = new cliente();
$obj->setEmail($_POST["email"]);
$obj->setSenha($_POST["senha"]);
$objDAO = new clientesDAO();
$retorno = $objDAO->login($obj);
if($retorno == 2)
    echo "email não cadastrado";
else if($retorno == 1)
    echo "senha incorreta";
else{
  session_start();
  $_SESSION["id"] = $retorno["id_cliente"];
  $_SESSION["login"] = true;
  header("location:index.php?loginOk");
}
?>