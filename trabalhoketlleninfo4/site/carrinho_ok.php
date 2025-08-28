<?php
session_start();

// Corrigir caminhos dos includes
include_once "../class/vendas.class.php";
include_once "../class/vendasDAO.class.php";
include_once "../class/vendas_has_produtos.class.php";
include_once "../class/vendas_has_produtosDAO.class.php";
include_once "../class/produtosDAO.class.php"; // Incluído corretamente

// Verifica se os campos POST existem antes de usar
$endereco = isset($_POST["endereco"]) ? $_POST["endereco"] : null;
$pagamento = isset($_POST["pagamento"]) ? $_POST["pagamento"] : null;

if (!$endereco || !$pagamento) {
    die("Erro: Campos obrigatórios não foram enviados.");
}

// Criando e preenchendo objeto venda
$objVendas = new vendas();
$objVendas->setStatus("Aguardando");
$objVendas->setEndereço($endereco); // Corrigido método para setEndereco
$objVendas->setPagamentos($pagamento); // Certifique que este método exista
$objVendas->setId_cliente($_SESSION["id"]);
$objVendas->setData(date("Y-m-d")); // Data no formato correto

// Inserir venda no banco
$objDAO = new vendasDAO();
$retorno = $objDAO->inserir($objVendas);

if ($retorno > 0) {
    echo "Venda inserida com sucesso!<br>";

    $objVP = new vendas_has_produtos();
    $objProdutosDao = new produtosDAO(); // Variável corrigida para $objProdutosDao
    $objVPDAO = new vendas_has_produtosDAO();

    $objVP->setId_vendas($retorno);

    if (isset($_SESSION["carrinho"]) && is_array($_SESSION["carrinho"])) {
        foreach ($_SESSION["carrinho"] as $idProduto) {
            // Busca o objeto Produto pelo ID
            $objProduto = $objProdutosDao->retornarUm($idProduto);
            
            // Aqui você pode continuar o código para inserir os produtos na venda
            // Exemplo:
            $objVP->setId_produtos($objProduto["id_produto"]);
            $objVPDAO->inserir($objVP);
        }
    }
} else {
    echo "Erro ao inserir venda.";
}
