# Projeto CRM Senai - Central de Atendimento

Sistema simples em PHP feito para organizar, limpar e validar dados de uma lista de clientes, além de gerar o relatório financeiro final. O projeto separa as funções do sistema da tela principal para não repetir código.

## Arquivos do Projeto

- `utilitarios.php`: Arquivo com as funções de limpar nome, tratar CPF, validar dados e fazer os cálculos.
- `index.php`: Tela do sistema em HTML com a tabela de clientes, o select de busca e o formulário de cadastro.
- `images.png`: Logo do SENAI.

## Como Rodar o Sistema

1. Jogue a pasta do projeto dentro do `htdocs` do XAMPP (ou na pasta equivalente do seu servidor local).
2. Abra o navegador e digite: `http://localhost/nome_da_sua_pasta/index.php`.
3. Certifique-se de que a imagem `images.png` está na mesma pasta.

## Testes que o Sistema Faz

- **Limpeza de Nome e CPF:** Tira os espaços do começo/fim dos nomes e remove os pontos e traços dos CPFs.
- **Campos Vazios:** Se tentar cadastrar sem nome, o sistema barra e avisa na tela.
- **CPF e E-mail Inválidos:** Se o CPF não tiver 11 números ou o e-mail não tiver `@`, o cadastro não avança.
- **Contrato Zerado:** O formulário não aceita valores menores ou iguais a zero.
- **Busca por Select:** Quando você escolhe o cliente no menu, a tela atualiza com os dados dele.
- **Reajuste por Referência:** O contrato do Carlos Souza recebe 10% de aumento direto na memória assim que a página carrega.

## Respostas das Perguntas do Projeto

- **O que seria pior se estivesse repetido?**
A formatação de moeda ou a limpeza de CPF. Se mudasse qualquer regra, teríamos que caçar o código em várias páginas para arrumar.

- **Por que a busca retorna null se não achar nada?**
Para a tela saber exatamente que o cliente não existe e mostrar o aviso "Cliente não encontrado" de forma simples.

- **Onde usou a passagem por referência (&) e o que mudaria sem ela?**
Usamos na função de reajuste do contrato. Sem o `&`, o PHP só mudaria o valor em uma cópia na memória e a tabela continuaria mostrando o valor antigo sem o aumento.

- **Como a tipagem ajudou?**
Evitou misturar texto com número na hora de somar os contratos ou validar os dados, travando o erro logo de início.

- **Que função daria para criar a mais?**
Uma função chamada `salvarCliente()` apenas para colocar o novo registro no array, tirando essa lógica de dentro do HTML do `index.php`.
