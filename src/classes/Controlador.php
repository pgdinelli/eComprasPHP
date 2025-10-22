<?php

session_start();

require_once "classes/Produto.php";
require_once "classes/Notification.php";
require_once "classes/Clientes.php";
require_once "classes/Boleto.php";
require_once "classes/PayPal.php";
require_once "classes/CartaoCredito.php";
class Controlador extends Notification
{
    public function index()
    {
        $prod = new Produto();
        $ret = $prod->gerarProdutos();

        require_once "public/home/home.php";
    }

    public function inserirCarrinho()
    {
        $id = 0;
        $cliente = (new Clientes())->obterClientes();

        if ($_GET && isset($_GET['id'])) {

            $id = $_GET['id'];
            $linha = -1;
            $existe = false;

            //$_SESSION['carrinho'] = [];

            if (isset($_SESSION['carrinho'])) {
                foreach ($_SESSION['carrinho'] as $linha => $value) {
                    if ($value['id'] == $id) {
                        $existe = true;
                    }
                }
            }

            if (!$existe) {
                $produto = (new Produto())->listarProdutoPorId($id);
                if (isset($produto) && $produto !== null):
                    $_SESSION['carrinho'][$linha + 1]['id'] = $produto->getId();
                    $_SESSION['carrinho'][$linha + 1]['descricao'] = $produto->getDescricao();
                    $_SESSION['carrinho'][$linha + 1]['preco'] = $produto->getPreco();
                    $_SESSION['carrinho'][$linha + 1]['imagem'] = $produto->getImagem();
                    $_SESSION['carrinho'][$linha + 1]['qtde'] = 1;
                    if(!isset($_SESSION['qtdeProduto'])):
                        $_SESSION['qtdeProduto'] = 0;
                    endif;
                    $_SESSION['qtdeProduto'] += 1;
                endif;
            }
        }
        require_once "public/carrinho/index.php";
    }

    public function atualizarCarrinho()
    {

        if ($_GET) {
            $linha = $_GET['linha'];

            if (isset($_SESSION['carrinho'][$linha])) {
                $_SESSION['qtdeProduto'] -=  $_SESSION['carrinho'][$linha]['qtde'];
                unset($_SESSION['carrinho'][$linha]);
            }

            header('location:index.php?arquivo=Controlador&metodo=inserirCarrinho');
        }

        if ($_POST) {
            $linha = $_POST['linha'];
            $qtde = $_POST['quantidade'];

            if ($qtde > 0) {
                $_SESSION['carrinho'][$linha]['qtde'] = $qtde;

                $_SESSION['qtdeProduto'] = 0;
                foreach($_SESSION['carrinho'] as $itens):
                    $_SESSION['qtdeProduto'] += $itens['qtde'];
                endforeach;
            }
        }
    }

    public function finalizarCarrinho()
    {
        require_once "public/shared/header.php";
        if($_POST):
            $clienteId = $_POST['cliente'];
            $formaPag = $_POST['formapagamento'];
            
            $cli = (new Clientes())->obterClientes();
            $cliSelecionado = null;
            
            foreach($cli as $valor):
                if($valor->getId() == $clienteId):
                    $cliSelecionado = $valor;
                endif;
            endforeach;
            
            $formaPagamento = null;
            
            switch($formaPag):
                case '1':
                    $formaPagamento = new Boleto();
                    $formaPag = "Boleto";
                    break;
                    case '2':
                        $formaPagamento = new PayPal();
                        $formaPag = "PayPal";
                        break;
                        case '3':
                            $formaPagamento = new CartaoCredito();
                            $formaPag = "CartaoCredito";
                            break;
                        endswitch;

            echo "<div class='container flex justify-center'>
                <div class='box-6 pd-10 bg-branco radius mg-t-10'>
                    <div class='box-12'>
                        <h3 class='poppins-medium fonte24'><strong>Detalhes da Compra</strong></h3>
                        <div class='divider mg-t-2 mg-b-2'></div>
                        <div class='box-12'>
                            <p class='fonte14 espaco-letra poppins-medium'><strong>Cliente:</strong> {$cliSelecionado->getNome()}</p>
                            <p class='fonte14 espaco-letra poppins-medium'><strong>Documento:</strong> {$cliSelecionado->getCpf()}</p>
                        </div>
                        <div class='limpar'></div>
                        <div class='divider mg-t-2 mg-b-2'></div>
                        
                        <div class='box-12 mg-t-1'>
                            <h3 class='poppins-medium fonte24 mg-b-2'>Itens no Carrinho:</h3>
                            <div class='box-12'>

                            </div>
                        </div>
                    </div>
                </div>
            </div>";
        endif;

        if(isset($_SESSION['carrinho'])):
            $total = 0;
            foreach($_SESSION['carrinho'] as $key => $value):
                $subtotal = $value['qtde'] * $value['preco'];
                $total += $subtotal;
                echo 
                "<div class='box-12 bg-p3-paper radius pd-10 mg-b-2'>
                    <div class='box-2'>
                        <img src='lib/img/{$value["imagem"]}' class='logo-40'>
                    </div>
                    <div class='box-10'>
                        <p class='fonte14 espaco-letra poppins-medium'><strong>Descrição:</strong> {$value['descricao']}</p>
                        <p class='fonte14 espaco-letra poppins-medium'><strong>Quantidade:</strong> {$value['qtde']}</p>
                        <p class='fonte14 espaco-letra poppins-medium'><strong>Subtotal:</strong> R$ ". number_format($subtotal, 2, ",", ".") ."</p>
                    </div>
                </div>";
            endforeach;
            echo 
            "<div class='box-12'>
                <h4 class='txt-d fonte16 poppins-black fnc-cinza'>Total: <span class='poppins-medium'>R$ " .number_format($total, 2, ",", ".") ."</span></h4>
            </div>";
            echo 
            "<div class='box-12 mg-t-2 bg-p1-verde2 radius pd-10'>
                <p class='txt-c fnc-verde'>Pagamento realizado via {$formaPag} </p>
            </div>";
            echo 
            "<div class='box-12 mg-t-2'>
                <a href='index.php?arquivo=$formaPag&metodo=pagar&parametro=$total' class='btn-100 bg-p1-amarelo fnc-branco'>Finalizar Carrinho</a>
            </div>";
            unset($_SESSION['carrinho']);
            unset($_SESSION['qtdeProduto']);
        endif;

        require_once "public/shared/footer.php";
    }
}
