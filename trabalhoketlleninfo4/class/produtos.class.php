<?php
    class produtos{
        private $id_produto;
        private $id_categorias;
        private $classificação;
        private $validade;
        private $preço;
        private $nome;
        
        

        public function getId_produto(){
            return $this->id_produto;
        }
        public function setId_produto($valor){
            $this->id_produto = $valor;
        }
        public function getId_categorias(){
            return $this->id_categorias;
        }
        public function setId_categorias($valor){
            $this->id_categorias = $valor;
        }
        public function getClassificação(){
            return $this->classificação;
        }
        public function setClassificação($valor){
            $this->classificação = $valor;
        }
        public function getValidade(){
            return $this->validade;
        }
        public function setValidade($valor){
            $this->validade = $valor;
        }
        public function getPreço(){
            return $this->preço;
        }
        public function setPreço($valor){
            $this->preço = $valor;     
        }
        public function getNome(){
            return $this->nome;
        }
        public function setNome($valor){
            $this->nome = $valor;     
        }
    }
        


        
    

?>