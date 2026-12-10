<?php
// Recebe o cadastro de usuário, valida os campos, mede a força da senha
// e mostra as permissões do perfil escolhido
require 'comum.php';

verificarMetodoPost();

$nome           = pegarCampo('nome');
$login          = pegarCampo('login');
$email          = pegarCampo('email');
$senha          = isset($_POST['senha']) ? $_POST['senha'] : '';
$confirmarSenha = isset($_POST['confirmar_senha']) ? $_POST['confirmar_senha'] : '';
$perfil         = pegarCampo('perfil');

// O que cada perfil pode fazer no sistema
$permissoes = [
    'Administrador' => 'Acesso total: cadastros, movimentações e usuários',
    'Estoquista'    => 'Produtos, categorias, fornecedores e entradas/perdas de estoque',
    'Vendedor'      => 'Clientes e saídas de estoque (vendas)'
];

$erros = [];

// ---------- Validação dos campos ----------
if ($nome == '') {
    $erros[] = 'Informe o nome do funcionário.';
}

if ($login == '') {
    $erros[] = 'Informe o login.';
} elseif (!preg_match('/^[a-z0-9._]{4,20}$/', $login)) {
    $erros[] = 'O login deve ter de 4 a 20 caracteres: letras minúsculas, números, ponto ou _ (sem espaços).';
}

if ($email == '') {
    $erros[] = 'Informe o e-mail.';
} elseif (!emailValido($email)) {
    $erros[] = 'E-mail em formato inválido.';
}

if ($senha == '') {
    $erros[] = 'Informe a senha.';
} elseif (strlen($senha) < 8) {
    $erros[] = 'A senha deve ter no mínimo 8 caracteres.';
} elseif ($senha != $confirmarSenha) {
    $erros[] = 'A confirmação de senha não confere com a senha.';
} elseif (stripos($senha, $login) !== false && $login != '') {
    $erros[] = 'A senha não pode conter o login.';
}

if (!array_key_exists($perfil, $permissoes)) {
    $erros[] = 'Selecione o perfil de acesso.';
}

if (count($erros) > 0) {
    responder(false, 'Corrija os campos abaixo:', $erros);
}

// ---------- Lógica adicional ----------
// Mede a força da senha contando os tipos de caracteres usados
$pontos = 0;
if (preg_match('/[a-z]/', $senha)) $pontos++;
if (preg_match('/[A-Z]/', $senha)) $pontos++;
if (preg_match('/[0-9]/', $senha)) $pontos++;
if (preg_match('/[^a-zA-Z0-9]/', $senha)) $pontos++;
if (strlen($senha) >= 12) $pontos++;

if ($pontos <= 2) {
    $forca = 'Fraca (use letras maiúsculas, números e símbolos)';
} elseif ($pontos <= 3) {
    $forca = 'Média';
} else {
    $forca = 'Forte';
}

// A senha nunca volta para a tela: quando houver banco de dados,
// será guardada só a versão criptografada (hash)
responder(true, 'Usuário validado com sucesso!', [], [
    'Funcionário'     => $nome,
    'Login'           => $login,
    'Perfil'          => $perfil,
    'Permissões'      => $permissoes[$perfil],
    'Força da senha'  => $forca
]);
