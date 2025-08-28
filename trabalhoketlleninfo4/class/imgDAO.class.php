<?php

include_once "img.class.php";

class imgDAO
{
    private $conexao;
    private $con;

    public function __construct()
    {
        $this->conexao = new PDO(
            "mysql:host=localhost; dbname=ketllen_beleza",
            "root",
            ""
        );
        $this->con = mysqli_connect("localhost", "root", "", "ketllen_beleza");
    }

    public function listar()
    {
        $sql = $this->conexao->prepare("SELECT * FROM imagem");
        $sql->execute();
        return $sql->fetchAll();
    }

    public function inserir(img $obj)
    {
        $sql = $this->conexao->prepare(
            "INSERT INTO imagens
            (nome, id_produtos)
            VALUES
            (:nome, :id_produtos)"
        );
        $sql->bindValue(":nome", $obj->getNome());
        $sql->bindValue(":id_produtos", $obj->getId_produtos());
        return $sql->execute();
    }

    public function excluir($id)
    {
        $sql = $this->conexao->prepare("
            DELETE FROM imagens WHERE id_imagem = :id
        ");
        $sql->bindValue(":id", $id);
        return $sql->execute();
    }

    public function retornarUm($id)
    {
        $sql = $this->conexao->prepare("
            SELECT * FROM imagens WHERE id_produtos = :id LIMIT 1
        ");
        $sql->bindValue(":id", $id);
        $sql->execute();
        return $sql->fetch();
    }

    public function editar(img $obj)
    {
        $sql = $this->conexao->prepare("
            UPDATE imagens SET
            nome = :nome,
            id_filmes = :id_produtos
            WHERE id_imagem = :id_imagem
        ");
        $sql->bindValue(":id_imagens", $obj->getId_imagem());
        $sql->bindValue(":nome", $obj->getNome());
        $sql->bindValue(":id_produtos", $obj->getId_produtos());
        return $sql->execute();
    }
}
?>
