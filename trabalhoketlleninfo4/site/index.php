<?php
session_start();
if(isset($_GET["carrinho"])){
    if(!isset($_SESSION["carrinho"])){
        $_SESSION["carrinho"]=[];
    }
    if(!in_array($_GET["id"],$_SESSION["carrinho"])){
        array_push($_SESSION["carrinho"], $_GET["id"]);
        echo"<h2>adicionado ao carrinho</h2>";
    }
    

else{
    echo"<h2>produto já adicionado ao carrinho anteriormente</h2>";
}
print_r($_SESSION["carrinho"]);
}
//session_destroy();

include_once "../class/categorias.class.php";
include_once "../class/categoriasDAO.class.php";
include_once "../class/produtos.class.php";
include_once "../class/produtosDAO.class.php";
include_once "../class/img.class.php";
include_once "../class/imgDAO.class.php";



$objcategoriasDAO = new categoriasDAO();
$categorias = $objcategoriasDAO->listar();

?>
<ul>
    <?php
    foreach($categorias as $linha){
        echo "<li><a href='listar.php?id=".
        $linha["id_categorias"]." '>".$linha["nome"]."</a></li>";
    }
    ?>
    <li><a href="carrinho.php">carrinho de compras</a></li>
    </ul>
    <?php
    $objprodutosDAO = new produtosDAO();
    $retorno = $objprodutosDAO->listar(" ORDER BY produtos.id_produto DESC LIMIT 3");
    $objimgDAO = new imgDAO();
    foreach($retorno as $linha){
    
     ?>
     <div>
        <h3><?=$linha["nome"]?></h3>
        <h4><?=$linha["preço"]?></h4>
        <h5><?=$linha["categorias"]?></h5>
       <?php
       
       $retornoimg = $objimgDAO->retornarUm($linha["id_produto"]);
       if($retornoimg>0)
       echo "<img src='../imagens/".$retornoimg["nome"]."'/>";
    ?>
     <br>
     <a href="?id=<?=$linha['id_produto'];?>&carrinho">
        Adcionar ao Carrinho</a>
     </div>
     <?php } ?>