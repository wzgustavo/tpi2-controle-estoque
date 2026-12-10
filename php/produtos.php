<?php
// Recebe o cadastro de produto, valida os campos e calcula
// margem de lucro, valor parado em estoque e situação do estoque
require 'comum.php';

verificarMetodoPost();

$nome          = pegarCampo('nome');
$codigo        = strtoupper(pegarCampo('codigo'));
$categoria     = pegarCampo('categoria');
$fornecedor    = pegarCampo('fornecedor');
$precoCusto    = pegarCampo('preco_custo');
$precoVenda    = pegarCampo('preco_venda');
$quantidade    = pegarCampo('quantidade');
$estoqueMinimo = pegarCampo('estoque_minimo');

$categoriasValidas = ['Grãos e cereais', 'Refrigerantes', 'Sucos', 'Produtos de limpeza', 'Higiene pessoal'];
$fornecedoresValidos = ['Distribuidora Triângulo', 'Atacado Minas Alimentos', 'Limpa Bem Distribuidora'];

$erros = [];

// ---------- Validação dos campos ----------
if ($nome == '') {
    $erros[] = 'Informe o nome do produto.';
} elseif (strlen($nome) < 3) {
    $erros[] = 'O nome do produto deve ter pelo menos 3 caracteres.';
}

if ($codigo == '') {
    $erros[] = 'Informe o código (SKU) do produto.';
} elseif (!preg_match('/^[A-Z0-9-]{3,20}$/', $codigo)) {
    $erros[] = 'O código deve ter de 3 a 20 caracteres, só com letras, números e hífen.';
}

if (!in_array($categoria, $categoriasValidas)) {
    $erros[] = 'Selecione a categoria.';
}

if (!in_array($fornecedor, $fornecedoresValidos)) {
    $erros[] = 'Selecione o fornecedor.';
}

if ($precoCusto == '') {
    $erros[] = 'Informe o preço de custo.';
} elseif (!ehNumeroDecimal($precoCusto) || paraNumero($precoCusto) <= 0) {
    $erros[] = 'O preço de custo deve ser um valor maior que zero.';
}

if ($precoVenda == '') {
    $erros[] = 'Informe o preço de venda.';
} elseif (!ehNumeroDecimal($precoVenda) || paraNumero($precoVenda) <= 0) {
    $erros[] = 'O preço de venda deve ser um valor maior que zero.';
}

if ($quantidade == '') {
    $erros[] = 'Informe a quantidade em estoque.';
} elseif (!ehNumeroInteiro($quantidade)) {
    $erros[] = 'A quantidade deve ser um número inteiro (0 ou mais).';
}

if ($estoqueMinimo == '') {
    $erros[] = 'Informe o estoque mínimo.';
} elseif (!ehNumeroInteiro($estoqueMinimo)) {
    $erros[] = 'O estoque mínimo deve ser um número inteiro (0 ou mais).';
}

if (count($erros) > 0) {
    responder(false, 'Corrija os campos abaixo:', $erros);
}

// Regra de negócio: não pode vender abaixo do custo
$custo = (float) paraNumero($precoCusto);
$venda = (float) paraNumero($precoVenda);

if ($venda <= $custo) {
    responder(false, 'Corrija os campos abaixo:', [
        'O preço de venda precisa ser maior que o preço de custo (o produto daria prejuízo).'
    ]);
}

// ---------- Lógica adicional ----------
$quantidade    = (int) $quantidade;
$estoqueMinimo = (int) $estoqueMinimo;

$lucroUnidade = $venda - $custo;
$margem       = ($lucroUnidade / $venda) * 100;
$valorEstoque = $custo * $quantidade;

if ($margem < 10) {
    $avaliacaoMargem = 'Margem baixa: revise o preço de venda';
} elseif ($margem <= 30) {
    $avaliacaoMargem = 'Margem adequada';
} else {
    $avaliacaoMargem = 'Margem alta';
}

if ($quantidade == 0) {
    $situacao = 'Sem estoque: fazer pedido ao fornecedor';
} elseif ($quantidade <= $estoqueMinimo) {
    $faltam = ($estoqueMinimo * 2) - $quantidade;
    $situacao = 'Abaixo do mínimo: sugestão de compra de ' . $faltam . ' unidades';
} else {
    $situacao = 'Estoque OK';
}

responder(true, 'Produto validado com sucesso!', [], [
    'Produto'                 => $codigo . ' - ' . $nome,
    'Lucro por unidade'       => formatarDinheiro($lucroUnidade),
    'Margem de lucro'         => number_format($margem, 1, ',', '.') . '% (' . $avaliacaoMargem . ')',
    'Valor em estoque (custo)' => formatarDinheiro($valorEstoque),
    'Situação do estoque'     => $situacao
]);
