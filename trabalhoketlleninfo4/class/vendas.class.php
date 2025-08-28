<?php
    class vendas{
        private $status;
        private $id_vendas;
        private $endereço;
        private $pagamentos;
        private $id_cliente;
        private $data;
          
        

        public function getStatus (){
            return $this->status;
        }
        public function setStatus($valor){
            $this->status = $valor;
        }
        public function getId_vendas(){
            return $this->Id_vendas;
        }
        public function setId_vendas($valor){
            $this->Id_vendas = $valor;
        }
        public function getEndereço(){
            return $this->endereço;
        }
        public function setEndereço($valor){
            $this->endereço = $valor;
        }
        
        public function getPagamentos (){
            return $this->pagamentos;
        }
        public function setPagamentos($valor){
            $this->pagamentos = $valor;
        }
        public function getId_cliente(){
            return $this->id_cliente;
        }
        public function setId_cliente($valor){
            $this->id_cliente = $valor;
        }
        public function getData(){
            return $this->data;
        }
        public function setData($valor){
            $this->data = $valor;
        }
       
        
        


        
        
    }

?>