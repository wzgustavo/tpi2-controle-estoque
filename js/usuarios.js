// Página de usuários: envia o formulário para o PHP
enviarFormulario('formUsuario', 'php/usuarios.php');

// O login não pode ter letras maiúsculas nem espaços
document.getElementById('login').addEventListener('input', function () {
    this.value = this.value.toLowerCase().replace(/\s/g, '');
});
