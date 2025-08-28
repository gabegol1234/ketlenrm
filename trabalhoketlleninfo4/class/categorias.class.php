<?php
    class categorias{
        private $id_categorias;
        private $nome;
       
        

        public function getId_categorias(){
            return $this->id_categorias;
        }
        public function setId_categorias($valor){
            $this->id_categorias = $valor;
        }
        public function getNome(){
            return $this->nome;
        }
        public function setNome($valor){
            $this->nome = $valor;
        }
        
    
        


        
    }

?>