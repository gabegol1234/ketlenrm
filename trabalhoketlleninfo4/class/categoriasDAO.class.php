<?php

include_once "categorias.class.php";
class categoriasDAO{



  

     private $conexao;

    public function __construct()
    {
        $this->conexao = new PDO(
            "mysql:host=localhost; dbname=ketllen_beleza",
            "root",
            ""
        );
    }

    public function listar()
    {
        $sql = $this->conexao->prepare(
            "SELECT * FROM categorias"
        );
        $sql->execute();
        return $sql->fetchAll();
    }

    public function inserir(categorias $obj)
    {
        $sql = $this->conexao->prepare(
            "INSERT INTO categorias
            (nome)
            VALUES
            (:nome)"
        );
        $sql->bindValue(":nome", $obj->getNome());
       
        return $sql->execute();
    }

    public function excluir($id)
    {
        $sql = $this->conexao->prepare("
        DELETE FROM categorias WHERE id_categorias = :id_categorias
        ");
        $sql->bindValue(":id_categorias",  $id);
        return $sql->execute();
    }

    public function retornarUm($id)
    {
        $sql = $this->conexao->prepare("
        SELECT * FROM categorias WHERE id_categorias=:id
        ");
        $sql->bindValue(":id", $id);
        $sql->execute();
        return $sql->fetch();
    }

    public function editar(categorias $categorias)
    {
        $sql = $this->conexao->prepare("
        UPDATE categorias SET
        nome = :nome
        WHERE id_categorias = :id_categorias
        ");
        $sql->bindValue(":id_categorias", $categorias->getId_categorias());
        $sql->bindValue(":nome", $categorias->getNome());
     
    
        return $sql->execute();
    }
}
?>
