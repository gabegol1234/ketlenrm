<?php

include_once "produtos.class.php";
class produtosDAO
{
    private $conexao;

    public function __construct()
    {
        $this->conexao = new PDO(
            "mysql:host=localhost; dbname=ketllen_beleza",
            "root",
            ""
        );
    }

    // Agora aceita termo de busca por nome ou descrição
    public function listar($complemento = "")
    {
       
            $sql = $this->conexao->prepare(
                "SELECT produtos.*, categorias.nome as categorias 
                 FROM produtos
                 INNER JOIN categorias 
                    ON produtos.id_categoria = categorias.id_categorias ".$complemento
            );
        
        $sql->execute();
        return $sql->fetchAll();
    }

    public function inserir(produtos $obj)
    {
        $sql = $this->conexao->prepare(
            "INSERT INTO produtos
            (id_categoria, classificação, validade, preço, nome)
            VALUES
            (:id_categoria,:classificacao,:validade,:preco,:nome)"
        );
        $sql->bindValue(":id_categoria", $obj->getId_categorias());
        $sql->bindValue(":classificacao", $obj->getClassificação());
        $sql->bindValue(":validade", $obj->getValidade());
        $sql->bindValue(":preco", $obj->getPreço());
        $sql->bindValue(":nome", $obj->getNome());
        $sql->execute();
        return $this->conexao->lastInsertId();
    }

    public function excluir($id)
    {
        $sql = $this->conexao->prepare("
        DELETE FROM produtos WHERE id_produto = :id
        ");
        $sql->bindValue(":id", $id);
        return $sql->execute();
    }

    public function retornarUm($id)
    {
        $sql = $this->conexao->prepare("
        SELECT * FROM produtos WHERE id_produto=:id
        ");
        $sql->bindValue(":id", $id);
        $sql->execute();
        return $sql->fetch();
    }

    public function editar(produtos $produtos)
    {
        $sql = $this->conexao->prepare("
        UPDATE produtos SET
        id_categoria=:id_categorias, classificação=:classificacao, validade=:validade, preço=:preco, nome=:nome
        WHERE id_produto =:id_produto
        ");

        $sql->bindValue(":id_categorias", $produtos->getId_categorias());
        $sql->bindValue(":id_produto", $produtos->getId_produto());
        $sql->bindValue(":classificacao", $produtos->getClassificação());
        $sql->bindValue(":validade", $produtos->getValidade());
        $sql->bindValue(":preco", $produtos->getPreço());
        $sql->bindValue(":nome", $produtos->getNome());
        return $sql->execute();
    }
}

?>
