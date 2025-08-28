<?php
    class img {
        private $id_imagem;
        private $id_produtos;
        private $nome;

        public function getId_imagem(){
            return $this->id_imagem;
        }
        public function setId_imagem($valor){
            $this->id_imagem = $valor;
        }

        public function getId_produtos(){
            return $this->id_produtos;
        }
        public function setId_produtos($valor){
            $this->id_produtos = $valor;
        }

        public function getNome(){
            return $this->nome;
        }
        public function setNome($valor){
            $this->nome = $valor;
        }
    }
?>

    
