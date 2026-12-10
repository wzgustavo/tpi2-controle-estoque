# Sistema de Controle de Estoque - Mercearia Bom Preço

Trabalho Momento I da disciplina **Tecnologias para Internet II** (Uniube) - Prof. Luiz Carlos Felix Carvalho.

Alunos:
- Gustavo Henrique Souza de Melo (branch-aluno-1)
- Eduardo Fernandes de Lima (branch-aluno-2)

## O que é o sistema

Pequeno sistema administrativo para controlar o estoque de uma mercearia.
Nesta etapa o servidor (PHP) apenas recebe as requisições, valida os campos
e executa uma pequena lógica em cada formulário. O banco de dados ainda não foi criado.

## Como rodar

O JavaScript envia os formulários com `fetch`, então o projeto precisa rodar em um servidor com PHP
(não funciona abrindo o arquivo direto no navegador).

- **XAMPP:** copie a pasta do projeto para `C:\xampp\htdocs\`, ligue o Apache e acesse
  `http://localhost/tpi2-controle-estoque/`
- **PHP instalado:** dentro da pasta do projeto rode `php -S localhost:8000` e acesse `http://localhost:8000`

## Estrutura

```
index.html            página inicial com o menu
*.html                uma página para cada formulário (só HTML)
css/estilo.css        estilo de todas as páginas
js/comum.js           função que envia o formulário com fetch e mostra a resposta
js/<pagina>.js        liga cada formulário ao seu PHP
php/comum.php         funções de validação usadas por todos os PHP
php/<pagina>.php      recebe a requisição, valida e devolve JSON (sem HTML)
```

## Entidades planejadas (7 tabelas)

| Entidade        | Formulário            |
|-----------------|-----------------------|
| categorias      | categorias.html       |
| fornecedores    | fornecedores.html     |
| produtos        | produtos.html         |
| clientes        | clientes.html         |
| usuarios        | usuarios.html         |
| movimentacoes   | movimentacoes.html    |
| historico       | (gerado pelo sistema) |
