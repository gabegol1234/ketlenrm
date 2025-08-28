<?php
// echo "<pre>";
// print_r($_POST);

include_once "../class/produtos.class.php";
include_once "../class/produtosDAO.class.php";
include_once "../class/img.class.php";
include_once "../class/imgDAO.class.php";

// Criar objeto produto e setar dados
$produto = new produtos();
$produto->setNome($_POST["nome"]);
$produto->setPreço($_POST["preço"]);
$produto->setValidade($_POST["validade"]);
$produto->setClassificação($_POST["classificação"]);
$produto->setId_categorias($_POST["id_categoria"]);

// Inserir produto no banco
$produtoDAO = new produtosDAO();
$retorno = $produtoDAO->inserir($produto);

if ($retorno) {
    // Criar objeto imagem
    $imagem = new img();
    $imagem->setId_produtos($retorno);
    $imagemDAO = new imgDAO();

    // Inserir imagens no banco
    for ($i = 0; $i < count($_FILES["imagem"]["name"]); $i++) {
        $nome = $_FILES["imagem"]["name"][$i];
        $nomeTmp = $_FILES["imagem"]["tmp_name"][$i];
        $diretorio = "../imagens/" . $nome;

        if (move_uploaded_file($nomeTmp, $diretorio)) {
            $imagem->setNome($nome);
            $imagemDAO->inserir($imagem);
        }
    }

    echo "Adicionado com sucesso";
} else {
    echo "Erro! Por favor, consulte um administrador.";
}
