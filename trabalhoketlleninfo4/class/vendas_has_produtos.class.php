<?php
class vendas_has_produtos{
    private $id_produtos;
    private $id_vendas;
    private $preço;
    private $quantidade;

    public function getId_produtos(){
        return $this->id_produtos;
    }
    public function setId_produtos($valor){
        $this->id_produtos = $valor;
    }
    public function getId_vendas(){
        return $this->id_vendas;
    }
    public function setId_vendas($valor){
        $this->id_vendas = $valor;
    }
    public function getPreço(){
        return $this->preço;
    }
    public function setPreço($valor){
        $this->preço = $valor;
    }
    public function getQuantidade(){
        return $this->quantidade;
    }
    public function setQuantidade($valor){
        $this->validade = $valor;
    }
    
}
