// Página de fornecedores: envia o formulário para o PHP
enviarFormulario('formFornecedor', 'php/fornecedores.php');

// Deixa a UF sempre em letra maiúscula enquanto o usuário digita
document.getElementById('uf').addEventListener('input', function () {
    this.value = this.value.toUpperCase();
});
