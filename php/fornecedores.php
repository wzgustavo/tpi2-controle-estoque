<?php
// Recebe o cadastro de fornecedor, valida os campos (inclusive o CNPJ)
// e calcula a previsão de entrega de um pedido feito hoje
require 'comum.php';

verificarMetodoPost();

$razaoSocial = pegarCampo('razao_social');
$cnpj        = pegarCampo('cnpj');
$telefone    = pegarCampo('telefone');
$email       = pegarCampo('email');
$cidade      = pegarCampo('cidade');
$uf          = strtoupper(pegarCampo('uf'));
$prazo       = pegarCampo('prazo_entrega');

$ufsValidas = ['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA','PB',
               'PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'];

// Confere os dois dígitos verificadores do CNPJ
function cnpjValido($cnpj)
{
    $cnpj = somenteNumeros($cnpj);

    if (strlen($cnpj) != 14) {
        return false;
    }
    // CNPJ com todos os números iguais (ex.: 11111111111111) não é válido
    if (preg_match('/^(\d)\1{13}$/', $cnpj)) {
        return false;
    }

    // Primeiro dígito
    $pesos = [5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];
    $soma = 0;
    for ($i = 0; $i < 12; $i++) {
        $soma += $cnpj[$i] * $pesos[$i];
    }
    $resto = $soma % 11;
    $digito1 = ($resto < 2) ? 0 : 11 - $resto;

    if ($cnpj[12] != $digito1) {
        return false;
    }

    // Segundo dígito
    $pesos = [6, 5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];
    $soma = 0;
    for ($i = 0; $i < 13; $i++) {
        $soma += $cnpj[$i] * $pesos[$i];
    }
    $resto = $soma % 11;
    $digito2 = ($resto < 2) ? 0 : 11 - $resto;

    return $cnpj[13] == $digito2;
}

$erros = [];

// ---------- Validação dos campos ----------
if ($razaoSocial == '') {
    $erros[] = 'Informe a razão social.';
} elseif (strlen($razaoSocial) < 5) {
    $erros[] = 'A razão social deve ter pelo menos 5 caracteres.';
}

if ($cnpj == '') {
    $erros[] = 'Informe o CNPJ.';
} elseif (!cnpjValido($cnpj)) {
    $erros[] = 'CNPJ inválido. Confira os números digitados.';
}

$telefoneNumeros = somenteNumeros($telefone);
if ($telefone == '') {
    $erros[] = 'Informe o telefone.';
} elseif (strlen($telefoneNumeros) < 10 || strlen($telefoneNumeros) > 11) {
    $erros[] = 'O telefone deve ter DDD + número (10 ou 11 dígitos).';
}

if ($email == '') {
    $erros[] = 'Informe o e-mail.';
} elseif (!emailValido($email)) {
    $erros[] = 'E-mail em formato inválido.';
}

if ($cidade == '') {
    $erros[] = 'Informe a cidade.';
}

if ($uf == '') {
    $erros[] = 'Informe a UF.';
} elseif (!in_array($uf, $ufsValidas)) {
    $erros[] = 'UF inválida.';
}

if ($prazo == '') {
    $erros[] = 'Informe o prazo de entrega.';
} elseif (!ehNumeroInteiro($prazo) || (int) $prazo < 1 || (int) $prazo > 60) {
    $erros[] = 'O prazo de entrega deve ser de 1 a 60 dias.';
}

if (count($erros) > 0) {
    responder(false, 'Corrija os campos abaixo:', $erros);
}

// ---------- Lógica adicional ----------
// Formata o CNPJ: 00.000.000/0000-00
$c = somenteNumeros($cnpj);
$cnpjFormatado = substr($c, 0, 2) . '.' . substr($c, 2, 3) . '.' . substr($c, 5, 3) . '/' .
                 substr($c, 8, 4) . '-' . substr($c, 12, 2);

// Classifica o fornecedor pelo prazo de entrega
$prazo = (int) $prazo;
if ($prazo <= 3) {
    $classificacao = 'Entrega rápida';
} elseif ($prazo <= 7) {
    $classificacao = 'Entrega normal';
} else {
    $classificacao = 'Entrega demorada: faça os pedidos com antecedência';
}

// Fornecedor de fora de MG normalmente tem frete interestadual
if ($uf == 'MG') {
    $frete = 'Fornecedor do mesmo estado (MG)';
} else {
    $frete = 'Fornecedor de outro estado: confirme o valor do frete';
}

// Se o pedido fosse feito hoje, quando chegaria?
date_default_timezone_set('America/Sao_Paulo');
$previsao = date('d/m/Y', strtotime('+' . $prazo . ' days'));

responder(true, 'Fornecedor validado com sucesso!', [], [
    'Razão social'                  => $razaoSocial,
    'CNPJ'                          => $cnpjFormatado,
    'Cidade/UF'                     => $cidade . '/' . $uf,
    'Classificação'                 => $classificacao,
    'Frete'                         => $frete,
    'Pedido feito hoje chegaria em' => $previsao
]);
