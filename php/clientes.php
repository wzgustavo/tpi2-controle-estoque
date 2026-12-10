<?php
// Recebe o cadastro de cliente, valida os campos (inclusive o CPF),
// calcula a idade e define o desconto do cliente
require 'comum.php';

verificarMetodoPost();

$nome           = pegarCampo('nome');
$cpf            = pegarCampo('cpf');
$dataNascimento = pegarCampo('data_nascimento');
$email          = pegarCampo('email');
$telefone       = pegarCampo('telefone');
$cidade         = pegarCampo('cidade');
$tipo           = pegarCampo('tipo');

// Confere os dois dígitos verificadores do CPF
function cpfValido($cpf)
{
    $cpf = somenteNumeros($cpf);

    if (strlen($cpf) != 11) {
        return false;
    }
    // CPF com todos os números iguais (ex.: 111.111.111-11) não é válido
    if (preg_match('/^(\d)\1{10}$/', $cpf)) {
        return false;
    }

    // Calcula o 10º e o 11º dígito e compara com o que foi digitado
    for ($posicao = 9; $posicao < 11; $posicao++) {
        $soma = 0;
        for ($i = 0; $i < $posicao; $i++) {
            $soma += $cpf[$i] * (($posicao + 1) - $i);
        }
        $digito = ($soma * 10) % 11;
        if ($digito == 10) {
            $digito = 0;
        }
        if ($cpf[$posicao] != $digito) {
            return false;
        }
    }
    return true;
}

$erros = [];

// ---------- Validação dos campos ----------
if ($nome == '') {
    $erros[] = 'Informe o nome do cliente.';
} elseif (strpos($nome, ' ') === false) {
    $erros[] = 'Informe o nome completo (nome e sobrenome).';
}

if ($cpf == '') {
    $erros[] = 'Informe o CPF.';
} elseif (!cpfValido($cpf)) {
    $erros[] = 'CPF inválido. Confira os números digitados.';
}

date_default_timezone_set('America/Sao_Paulo');
$idade = 0;

if ($dataNascimento == '') {
    $erros[] = 'Informe a data de nascimento.';
} elseif (!dataValida($dataNascimento)) {
    $erros[] = 'Data de nascimento inválida.';
} else {
    $nascimento = new DateTime($dataNascimento);
    $hoje = new DateTime('today');
    if ($nascimento > $hoje) {
        $erros[] = 'A data de nascimento não pode ser no futuro.';
    } else {
        $idade = $nascimento->diff($hoje)->y;
        // Regra do sistema: só maiores de idade podem ter cadastro (compra a prazo)
        if ($idade < 18) {
            $erros[] = 'O cliente precisa ter 18 anos ou mais para ser cadastrado.';
        }
    }
}

if ($email == '') {
    $erros[] = 'Informe o e-mail.';
} elseif (!emailValido($email)) {
    $erros[] = 'E-mail em formato inválido.';
}

$telefoneNumeros = somenteNumeros($telefone);
if ($telefone == '') {
    $erros[] = 'Informe o telefone.';
} elseif (strlen($telefoneNumeros) < 10 || strlen($telefoneNumeros) > 11) {
    $erros[] = 'O telefone deve ter DDD + número (10 ou 11 dígitos).';
}

if ($cidade == '') {
    $erros[] = 'Informe a cidade.';
}

if ($tipo != 'Varejo' && $tipo != 'Atacado') {
    $erros[] = 'Selecione o tipo de cliente.';
}

if (count($erros) > 0) {
    responder(false, 'Corrija os campos abaixo:', $erros);
}

// ---------- Lógica adicional ----------
// Cliente de atacado ganha 10% de desconto nas compras
if ($tipo == 'Atacado') {
    $desconto = '10% em todas as compras';
} else {
    $desconto = 'Sem desconto (preço de varejo)';
}

// Verifica se o cliente faz aniversário neste mês
$mesNascimento = (int) substr($dataNascimento, 5, 2);
if ($mesNascimento == (int) date('m')) {
    $aniversario = 'Aniversariante do mês! Enviar cupom de 5% pelo WhatsApp';
} else {
    $aniversario = 'Aniversário em ' . substr(formatarData($dataNascimento), 0, 5);
}

$c = somenteNumeros($cpf);
$cpfFormatado = substr($c, 0, 3) . '.' . substr($c, 3, 3) . '.' . substr($c, 6, 3) . '-' . substr($c, 9, 2);

responder(true, 'Cliente validado com sucesso!', [], [
    'Cliente'     => $nome,
    'CPF'         => $cpfFormatado,
    'Idade'       => $idade . ' anos',
    'Tipo'        => $tipo,
    'Desconto'    => $desconto,
    'Aniversário' => $aniversario
]);
