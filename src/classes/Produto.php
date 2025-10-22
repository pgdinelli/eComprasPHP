<?php
    class Produto{
        private int $id;
        private string $descricao;
        private float $preco;
        private string $imagem;

        public function __construct(int $id = 0, string $descricao = '', float $preco = 0.00, string $imagem = ''){
            $this->id = $id;
            $this->descricao = $descricao;
            $this->preco = $preco;
            $this->imagem = $imagem;
        }

        public function getId(){
            return $this->id;
        }

        public function getDescricao(){
            return $this->descricao;
        }

        public function getPreco(){
            return $this->preco;
        }

        public function getImagem(){
            return $this->imagem;
        }

        public function gerarProdutos(){
            return $produtos = [
                new Produto(1, "Notebook", 1890.00, "notebook.png"),
                new Produto(2, "Teclado", 120.00, "teclado.jpg"),
                new Produto(3, "Tablet", 598.99, "tablet.jpg"),
                new Produto(4, "Óculos", 2690.50, "oculos.png"),
                new Produto(5, "Iphone", 8500.00, "iphone.jpg"),
                new Produto(6, "Fone de ouvido", 114.99, "fone.png")
            ];
        }

        public function listarTodosProdutos(){
            return $this->gerarProdutos();
        }

        public function listarProdutoPorId($id){
            $produtos = $this->gerarProdutos();

            foreach($produtos as $prod){
                if($prod->getId() == $id){
                    return $prod;
                }
            }
            return null;
        }
    }
?>