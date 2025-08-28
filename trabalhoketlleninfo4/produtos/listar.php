<?php
include_once "../class/produtos.class.php";
include_once "../class/produtosDAO.class.php";

$objprodutosDAO = new produtosDAO();

// Recebe a pesquisa (se houver)
$busca = isset($_GET['busca']) ? $_GET['busca'] : '';
$retorno = $objprodutosDAO->listar($busca); // listar com filtro

// Mensagens
if (isset($_POST["editarOK"])) {
    echo "<h2>Editado com sucesso!</h2>";
}
if (isset($_POST["editarErro"])) {
    echo "<h2>Erro ao editar!</h2>";
}

if (isset($_POST["ofertaOK"])) {
    echo "<h2>Produto colocado em oferta com sucesso!</h2>";
}
if (isset($_POST["ofertaErro"])) {
    echo "<h2>Erro ao colocar produto em oferta!</h2>";
}

// Formulário de pesquisa
?>
<form method="GET" action="">
    <input type="text" name="busca" placeholder="Pesquisar por nome ou descrição"
           value="<?php echo htmlspecialchars($busca); ?>">
    <button type="submit">Pesquisar</button>
</form>
<br>
<?php

echo "<a href='inserir.php'>Inserir novo produto</a><br>";

// Listagem dos produtos
foreach($retorno as $linha){
    echo "nome: ".$linha["nome"];
    echo "<br/>preço: " .$linha["preço"];
    echo "<br/>validade: " .$linha["validade"];
    echo "<br/>classificação: " .$linha["classificação"];
    echo "<br/>categoria: " .$linha["id_categoria"];
    echo "<br/>
        <a href='editar.php?id=".$linha["id_produto"]."'>editar</a>
        <a href='excluir.php?id=".$linha["id_produto"]."'>excluir</a>
        <br /><br />";
}
?>
