// Funções usadas por todas as páginas do sistema

// Liga o formulário ao arquivo PHP: quando o usuário clicar em "Salvar",
// os dados são enviados com fetch (sem recarregar a página)
function enviarFormulario(idFormulario, arquivoPhp) {
    const formulario = document.getElementById(idFormulario);
    const divResultado = document.getElementById('resultado');

    formulario.addEventListener('submit', function (evento) {
        evento.preventDefault(); // impede o envio padrão do HTML

        const dados = new FormData(formulario);

        fetch(arquivoPhp, {
            method: 'POST',
            body: dados
        })
            .then(function (resposta) {
                return resposta.json();
            })
            .then(function (json) {
                mostrarResultado(divResultado, json);
            })
            .catch(function (erro) {
                divResultado.className = 'resultado erro';
                divResultado.textContent = 'Não foi possível falar com o servidor. ' +
                    'Verifique se o projeto está rodando no Apache/PHP. (' + erro + ')';
            });
    });

    // Ao limpar o formulário, esconde a resposta anterior
    formulario.addEventListener('reset', function () {
        divResultado.className = 'resultado';
        divResultado.innerHTML = '';
    });
}

// Monta na tela a resposta que veio do PHP
// O PHP sempre devolve: { sucesso, mensagem, erros: [], dados: {} }
function mostrarResultado(div, json) {
    div.innerHTML = '';

    const titulo = document.createElement('p');
    titulo.className = 'titulo-resultado';
    titulo.textContent = json.mensagem;
    div.appendChild(titulo);

    // Lista de erros de validação
    if (json.erros && json.erros.length > 0) {
        const lista = document.createElement('ul');
        json.erros.forEach(function (erro) {
            const item = document.createElement('li');
            item.textContent = erro;
            lista.appendChild(item);
        });
        div.appendChild(lista);
    }

    // Lista com o resultado da lógica feita no servidor
    if (json.dados) {
        const lista = document.createElement('ul');
        Object.keys(json.dados).forEach(function (chave) {
            const item = document.createElement('li');
            item.textContent = chave + ': ' + json.dados[chave];
            lista.appendChild(item);
        });
        div.appendChild(lista);
    }

    if (json.sucesso) {
        div.className = 'resultado sucesso';
    } else {
        div.className = 'resultado erro';
    }
}
