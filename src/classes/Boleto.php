<?php
require_once "classes/PagamentoInterface.php";
require_once "classes/Notification.php";
class Boleto extends Notification implements PagamentoInterface
{
    public function pagar($valor)
    {
        if ($_GET) {
            $_GET['parametro'] ? (float) $_GET['parametro'] : 0;
            $valor = $_GET['parametro'];
        }
        $msg = "Pagamento no valor de R$ " . number_format($valor, 2, ",", ".") . " realizado via Boleto.<br>";
        return $this->success($msg, 'Controlador', 'index');
    }
}
