<?php
    require_once "classes/PagamentoInterface.php";
    require_once "classes/Notification.php";
    class PayPal extends Notification implements PagamentoInterface{
        public function pagar($valor){
            if($_GET){
                $_GET['parametro'] ? (float) $_GET['parametro'] : 0;
                $valor = $_GET['parametro'];
            }
            $msg = "Pagamento no valor de R$ ". number_format($valor, 2, ",", ".") ." realizado via PayPal.<br>";
            return $this->success($msg, 'Controlador', 'index');
        }
    }
?>