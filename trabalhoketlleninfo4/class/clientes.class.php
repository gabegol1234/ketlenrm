<?php
    class cliente{
        private $idcliente;
        private $nome;
        private $email;
        private $endereço;
        private $senha;

        public function getIdcliente(){
            return $this->idcliente;
        }
        public function setIdcliente($valor){
            $this->idcliente = $valor;
        }
        public function getNome(){
            return $this->nome;
        }
        public function setNome($valor){
            $this->nome = $valor;
        }
        public function getEmail(){
            return $this->email;
        }
        public function setEmail($valor){
            $this->email = $valor;
        }
        public function getEndereço(){
            return $this->endereço;
        }
        public function setEndereço($valor){
            $this->endereço = $valor;
        }

        public function getSenha(){
            return $this->senha;
        }
        public function setSenha($valor){
            $this->senha = $valor;
        }


        
    }

?>