<?php
// Recebe o cadastro de categoria, valida os campos e gera o código da categoria
require 'comum.php';

verificarMetodoPost();

$nome          = pegarCampo('nome');
$descricao     = pegarCampo('descricao');
$setor         = pegarCampo('setor');
$unidade       = pegarCampo('unidade');
$estoqueMinimo = pegarCampo('estoque_minimo');
$situacao      = pegarCampo('situacao');

$setoresValidos  = ['Alimentos', 'Bebidas', 'Limpeza', 'Higiene', 'Hortifruti'];
$unidadesValidas = ['UN', 'KG', 'L', 'CX'];

$erros = [];

// ---------- Validação dos campos ----------
if ($nome == '') {
    $erros[] = 'Informe o nome da categoria.';
} elseif (strlen($nome) < 3) {
    $erros[] = 'O nome da categoria deve ter pelo menos 3 letras.';
}

if ($descricao == '') {
    $erros[] = 'Informe a descrição da categoria.';
} elseif (strlen($descricao) < 10) {
    $erros[] = 'A descrição deve ter pelo menos 10 caracteres.';
}

if (!in_array($setor, $setoresValidos)) {
    $erros[] = 'Selecione o setor da loja.';
}

if (!in_array($unidade, $unidadesValidas)) {
    $erros[] = 'Selecione a unidade de medida.';
}

if ($estoqueMinimo == '') {
    $erros[] = 'Informe o estoque mínimo padrão.';
} elseif (!ehNumeroInteiro($estoqueMinimo)) {
    $erros[] = 'O estoque mínimo deve ser um número inteiro maior ou igual a zero.';
}

if ($situacao != 'Ativa' && $situacao != 'Inativa') {
    $erros[] = 'Selecione a situação da categoria.';
}

if (count($erros) > 0) {
    responder(false, 'Corrija os campos abaixo:', $erros);
}

// ---------- Lógica adicional ----------
// Gera um código para a categoria: 3 letras do setor + 3 letras do nome
// Ex.: setor Bebidas + nome Refrigerantes = BEB-REF
$parteSetor = strtoupper(substr(removerAcentos($setor), 0, 3));
$nomeSemEspaco = preg_replace('/[^A-Za-z]/', '', removerAcentos($nome));
$parteNome = strtoupper(substr($nomeSemEspaco, 0, 3));
$codigo = $parteSetor . '-' . $parteNome;

// Aviso sobre o estoque mínimo
if ((int) $estoqueMinimo == 0) {
    $aviso = 'Estoque mínimo zero: o sistema não vai avisar quando os produtos desta categoria acabarem.';
} else {
    $aviso = 'Produtos desta categoria vão gerar alerta com menos de ' . $estoqueMinimo . ' ' . $unidade . '.';
}

if ($situacao == 'Inativa') {
    $aviso .= ' Categoria inativa não aparece no cadastro de produtos.';
}

responder(true, 'Categoria validada com sucesso!', [], [
    'Código gerado'    => $codigo,
    'Nome'             => $nome,
    'Setor'            => $setor,
    'Unidade'          => $unidade,
    'Situação'         => $situacao,
    'Observação'       => $aviso
]);
