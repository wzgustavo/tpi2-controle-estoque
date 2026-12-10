<?php
// Funções usadas por todos os arquivos PHP do sistema.
// Os arquivos PHP só recebem a requisição, validam e devolvem JSON
// (nenhum HTML é gerado aqui).

header('Content-Type: application/json; charset=utf-8');

// Só aceita requisições POST (enviadas pelo fetch do JavaScript)
function verificarMetodoPost()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        responder(false, 'Requisição inválida: os dados devem ser enviados por POST.');
    }
}

// Pega o valor de um campo do formulário já sem espaços nas pontas
function pegarCampo($nome)
{
    if (isset($_POST[$nome])) {
        return trim($_POST[$nome]);
    }
    return '';
}

// Devolve a resposta em JSON para o JavaScript e encerra o PHP
function responder($sucesso, $mensagem, $erros = [], $dados = null)
{
    echo json_encode([
        'sucesso'  => $sucesso,
        'mensagem' => $mensagem,
        'erros'    => $erros,
        'dados'    => $dados
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// Deixa só os números de um texto (ex.: "(34) 99999-0000" vira "34999990000")
function somenteNumeros($texto)
{
    return preg_replace('/\D/', '', $texto);
}

// Aceita número digitado com vírgula ou ponto (ex.: 10,50 ou 10.50)
function paraNumero($texto)
{
    return str_replace(',', '.', $texto);
}

function ehNumeroInteiro($texto)
{
    return preg_match('/^\d+$/', $texto) === 1;
}

function ehNumeroDecimal($texto)
{
    return is_numeric(paraNumero($texto));
}

function emailValido($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Confere se a data veio no formato do input date (AAAA-MM-DD) e se existe
function dataValida($data)
{
    $partes = explode('-', $data);
    if (count($partes) != 3) {
        return false;
    }
    return checkdate((int) $partes[1], (int) $partes[2], (int) $partes[0]);
}

// Converte AAAA-MM-DD para DD/MM/AAAA
function formatarData($data)
{
    $partes = explode('-', $data);
    return $partes[2] . '/' . $partes[1] . '/' . $partes[0];
}

function formatarDinheiro($valor)
{
    return 'R$ ' . number_format($valor, 2, ',', '.');
}

function removerAcentos($texto)
{
    $de   = ['á','à','ã','â','é','ê','í','ó','ô','õ','ú','ç','Á','À','Ã','Â','É','Ê','Í','Ó','Ô','Õ','Ú','Ç'];
    $para = ['a','a','a','a','e','e','i','o','o','o','u','c','A','A','A','A','E','E','I','O','O','O','U','C'];
    return str_replace($de, $para, $texto);
}
