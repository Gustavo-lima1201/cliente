<!-- feito por Gustavo -->

<?php
$nome = filter_input(INPUT_GET, "nome", FILTER_SANITIZE_STRING);
$vip = filter_input(INPUT_GET, "vip", FILTER_SANITIZE_STRING);
$conta = filter_input(INPUT_GET, "conta", FILTER_VALIDATE_FLOAT);

$desconto = 0;
$valorfinal = 0;
$mensagem = "";

if ($vip == "sim") {
    $desconto = $conta * 0.10;
    $valorfinal = $conta - $desconto;
} elseif ($vip == "nao") {
    $valorfinal = $conta;
}

$mensagem = "Certo, " . $nome . ", o valor a pagar da sua conta é de R$ " . number_format($valorfinal, 2, ',', '.');

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado da conta</title>
    <link rel="stylesheet" href="./../css/style.css">
</head>
<body>
    <h1>Resultado da conta</h1>
    <div id="resultado">
        <p><?= $mensagem ?></p>
    </div>
</body>
</html>
