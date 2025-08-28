<?php
session_start();
//verificar se o usuario está logado
if(!isset($_SESSION["login"]))
header("location:login.php");

if(!isset($_SESSION["carrinho"])){
    echo"<h2>carrinho vazio! va gastar!</h2>";
}
else{
    ?>
    <form action="carrinho_ok.php" method="POST">
    <table border>
        <thead>
            <th>Nome</th>
            <th>Preço</th>
            <th>Quantidade</th>
</thead>
<tbody>
<?php
include_once "../class/produtos.class.php";
include_once "../class/produtosDAO.class.php";
$objprodutosDAO = new produtosDAO();

foreach($_SESSION["carrinho"] as $id){
    $retorno=$objprodutosDAO->retornarUm($id);
?>

<tr>
    <td>
        <?=$retorno["nome"];?>
    </td>
    <td>

        <?=$retorno["preço"];?>
        </td>
        <td>
        <input type="number" name="quantidade<?=$id;?>" id="">
        </td>
</tr>
<?php
}
?>
</tbody>
</table>
Forma de pagamento:
<input type="text" name="pagamento"/>
<br>
Endereço de Entrega:
<input type="text" name="endereco"/>
<button type="submit">Finalizar compra</button>
</form>
<?php
}
?>
