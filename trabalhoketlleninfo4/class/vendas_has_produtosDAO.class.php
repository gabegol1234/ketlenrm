<?php
include_once "vendas_has_produtos.class.php";
   class vendas_has_produtosDAO{

    public function __construct(){
        $this-> conexao = new PDO(
            "mysql:host=localhost; dbname=ketllen_beleza",
            "root", "");
        }
            public function inserir(vendas_has_produtos $obj){
                $sql = $this->conexao->prepare(
                    "INSERT INTO vendas_has_produtos
                    (id_vendas,id_produtos,preço, quantidade)
                    VALUES
                    (:id_vendas, :id_produtos,:preco, :quantidade)"
                );
                $sql->bindValue(":id_vendas",$obj->getId_vendas());
                $sql->bindValue(":id_produtos",$obj->getId_produtos());
                $sql->bindValue(":preco",$obj->getPreço());
                $sql->bindValue(":quantidade",$obj->getQuantidade());
                return $sql->execute();
            }
        
    }

  