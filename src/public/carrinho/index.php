<?php require_once "public/shared/header.php"; ?>

<section class="cart">
    <div class="container">
        <div class="box-6 mg-t-8">
            <form action="index.php?arquivo=Controlador&metodo=finalizarCarrinho" method="POST">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th class="pd-10 bg-p2-azul fonte12 fnc-branco">Código</th>
                            <th class="pd-10 bg-p2-azul fonte12 fnc-branco">Produto</th>
                            <th class="pd-10 bg-p2-azul fonte12 fnc-branco">Quantidade</th>
                            <th class="pd-10 bg-p2-azul fonte12 fnc-branco">Preço</th>
                            <th class="pd-10 bg-p2-azul fonte12 fnc-branco">Imagem</th>
                            <th class="pd-10 bg-p2-azul fonte12 fnc-branco">Subtotal</th>
                            <th class="pd-10 bg-p2-azul fonte12 fnc-branco">Ação</th>
                        </tr>
                    </thead>

                    <tboody>
                        <?php
                        if (isset($_SESSION['carrinho'])):
                            foreach ($_SESSION['carrinho'] as $key => $value):
                                echo $subtotal = $_SESSION['carrinho'][$key]['preco'] * $_SESSION['carrinho'][$key]['qtde']
                        ?>
                                <tr class="zebra">
                                    <td class="fonte12 pd-5 txt-c"><?= $_SESSION['carrinho'][$key]['id']; ?></td>
                                    <td class="fonte12 pd-5 txt-c"><?= $_SESSION['carrinho'][$key]['descricao']; ?></td>
                                    <td class="fonte12 pd-5 txt-c">
                                        <input type="text" class="qtde" rel="<?= $key; ?>" value="<?= $_SESSION['carrinho'][$key]['qtde']; ?>">

                                    </td>
                                    <td class="fonte12 pd-5 txt-c"><?= 'R$ ' . number_format($_SESSION['carrinho'][$key]['preco'], 2, ',', '.'); ?></td>
                                    <td class="fonte12 pd-5 txt-c">
                                        <img src="lib/img/<?= $_SESSION['carrinho'][$key]['imagem']; ?>" class="logo-60 mg-auto" alt="imagem produto">
                                    </td>
                                    <td class="fonte12 pd-5 txt-c"><?= 'R$ ' . number_format($subtotal, 2, ',', '.'); ?></td>
                                    <td class="fonte12 pd-5 txt-c">
                                        <a href="index.php?arquivo=Controlador&metodo=atualizarCarrinho&linha=<?= $key; ?>" class=""><i class="fa-solid fa-trash-can fonte22 fnc-error"></i></a>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                            <tr>
                                <td colspan="6">
                                    <label for="" class="mg-t-1">Selecionar Clientes</label>
                                    <select name="cliente" id="" class="mg-b-3">
                                        <option value="">Selecione um cliente...</option>
                                        <?php
                                        if (isset($cliente) && $cliente > 0):
                                            foreach ($cliente as $valor):

                                        ?>
                                                <option value="<?= $valor->getId(); ?>"><?= $valor->getNome(); ?></option>
                                        <?php
                                            endforeach;
                                        endif;
                                        ?>
                                    </select>

                                    <label for="">Forma de pagamento</label>
                                    <select name="formapagamento" id="" class="mg-b-3">
                                        <option value="">Selecionar pagamento...</option>
                                        <option value="1">Boleto</option>
                                        <option value="2">PayPal</option>
                                        <option value="3">Cartão de crédito</option>
                                    </select>
                                </td>
                            </tr>

                            <tr>
                                <td colspan="6">
                                    <a href="index.php?arquivo=Controlador&metodo=index" class="btn-100 bg-p1-amarelo mg-b-2 fnc-branco fonte14">Comprar mais</a>
                                    <input type="submit" value="Finalizar pedido" class="btn-100 bg-p1-amarelo fnc-branco fonte14">
                                </td>
                            </tr>
                        <?php else:
                        ?>
                            <tr>
                                <td colspan="7">Carrinho vazio!</td>
                            </tr>

                        <?php endif; ?>
                    </tboody>
                </table>
            </form>
        </div>
    </div>
</section>

<script type="text/javascript" src="lib/js/jquery-3.7.1.min.js"></script>
<script>
    $(function() {
        $('.qtde').change(function() {
            var linha = $(this).attr('rel')
            var quantidade = $(this).val()

            $.ajax({
                type: "POST",
                url: "index.php?arquivo=Controlador&metodo=atualizarCarrinho",

                data: "quantidade=" + quantidade + "&linha=" + linha,
                success: function() {
                    location.reload()
                }
            })
        })
    })
</script>

<?php require_once "public/shared/footer.php"; ?>