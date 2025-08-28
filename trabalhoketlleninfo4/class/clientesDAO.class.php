<?php

include_once "clientes.class.php";
class clientesDAO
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
    public function listar()
    {
        $sql = $this->conexao->prepare(
            "SELECT * FROM clientes"
        );
        $sql->execute();
        return $sql->fetchAll();
    }
    public function inserir(cliente $obj)
    {
        
        $sql = $this->conexao->prepare(
            "INSERT INTO clientes
            (nome,email,endereço,senha)
            VALUES
            (:nome,:email,:endereco,:senha)"
        );
        $sql->bindValue(":nome", $obj->getNome());
        $sql->bindValue(":email", $obj->getEmail());
        $sql->bindValue(":endereco", $obj->getEndereço());
        $sql->bindValue(":senha", $obj->getSenha());
        return $sql->execute();
    }
    public function excluir($id)
    {
        $sql = $this->conexao->prepare("
        DELETE FROM clientes WHERE id_cliente = :id
        ");
        $sql->bindValue(":id", $id);
        return $sql->execute();
    }
    public function retornarUm($id)
    {
        $sql = $this->conexao->prepare("
        SELECT * FROM clientes WHERE id_cliente=:id
        ");
        $sql->bindValue(":id", $id);
        $sql->execute();
        return $sql->fetch();
    }
    public function login(cliente $clientes){
    $sql=$this->conexao->prepare("
    SELECT * FROM clientes WHERE email = :email
    ");
    $sql->bindValue("email", $clientes->getEmail());
    $sql->execute();
    if($sql->rowCount()>0){
         while($retorno = $sql->fetch()){
          if($retorno["senha"]== $clientes->getSenha())
          {
            return $retorno;//tudo ok! Faça o login  
           }
         }
         return 1;//senha incorreta
     }
    else {
        return 2;//email n cadastrado
    }
    }
    public function editar(cliente $clientes){
        print_r($clientes);
        $sql= $this->conexao->prepare("
        UPDATE clientes SET nome=:nome, email=:email, endereço=:endereco, senha =:senha
        WHERE id_cliente=:idclientes");
        $sql->bindValue(":idclientes", $clientes->getIdcliente());
        $sql->bindValue(":nome", $clientes->getNome());
        $sql->bindValue(":email", $clientes->getEmail());
        $sql->bindValue(":endereco", $clientes->getEndereço());
        $sql->bindValue(":senha", $clientes->getSenha());
        return $sql->execute();
        
        
        
    }
}

?>