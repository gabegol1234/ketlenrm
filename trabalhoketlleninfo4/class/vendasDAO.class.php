<?php

include_once "vendas.class.php";
class vendasDAO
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
   
    public function inserir(vendas $obj)
    {
        $sql = $this->conexao->prepare(
            "INSERT INTO vendas
            (status,endereco,pagamento,id_cliente,data)
            VALUES
            (:status,:endereco,:pagamento,:id_cliente,:data)"
        );
        $sql-> bindValue(":status", $obj->getStatus());
        $sql-> bindValue(":endereco", $obj->getEndereço());
        $sql-> bindValue(":pagamento", $obj->getPagamentos());
        $sql-> bindValue(":id_cliente", $obj->getId_cliente());
        $sql-> bindValue(":data", $obj->getData());
        $sql->execute();
        return $this->conexao->lastInsertId();   
     }
    public function excluir($id)
    {
        $sql = $this->conexao->prepare("
        DELETE FROM vendas WHERE id_vendas = :id
        ");
        $sql->bindValue(":id", $id);
        return $sql->execute();
    }
    public function retornarUm($id)
    {
        $sql = $this->conexao->prepare("
        SELECT * FROM vendas WHERE id_vendas=:id
        ");
        $sql->bindValue(":id", $id);
        $sql->execute();
        return $sql->fetch();
    }
   
}

?>