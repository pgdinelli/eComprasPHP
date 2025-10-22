<?php
    class Clientes{
        private int $id;
        private string $nome;
        private string $cpf;

        public function __construct(int $id = 0, string $nome = '', string $cpf = ''){
            $this->id = $id;
            $this->nome = $nome;
            $this->cpf = $cpf;
        }

        public function getId(){
            return $this->id;
        }

        public function getNome(){
            return $this->nome;
        }

        public function getCpf(){
            return $this->cpf;
        }

        public function obterClientes(){
            return $clientes = [
                new Clientes(1, "Fulano de Tal", "001.001.001-01"),
                new Clientes(2, "Ciclano da Silva", "002.002.002-02"),
                new Clientes(3, "Beltrano de Souza", "003.003.003-03")
            ];
        }

    }
?>