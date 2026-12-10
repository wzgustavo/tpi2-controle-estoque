// Página de produtos: envia o formulário para o PHP
enviarFormulario('formProduto', 'php/produtos.php');

// Deixa o código (SKU) sempre em letra maiúscula
document.getElementById('codigo').addEventListener('input', function () {
    this.value = this.value.toUpperCase();
});
