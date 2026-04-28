# Tutorial de Introducao ao PHP com CRUD

Este arquivo serve como guia de introducao ao PHP usando o projeto de lista de tarefas do repositório.

O objetivo e mostrar, do zero, como o PHP funciona no lado do servidor e como montar uma aplicacao simples com HTML, CSS, PHP e MySQL usando XAMPP.

## O que e PHP

PHP e uma linguagem de programacao executada no servidor.

Isso significa que:

- o navegador envia uma requisicao;
- o PHP processa a requisicao no servidor;
- o servidor devolve HTML, JSON ou outro tipo de resposta;
- o navegador apenas exibe o resultado.

Em um projeto com PHP, o usuario nao ve o codigo PHP no navegador. Ele ve apenas a pagina pronta gerada pelo servidor.

## O que vamos construir

Vamos construir uma lista de tarefas com as operacoes basicas de CRUD:

- Create: criar tarefa;
- Read: listar tarefas;
- Update: editar tarefa e alternar status;
- Delete: excluir tarefa.

No projeto deste repositorio, o fluxo principal usa formularios HTML e PHP puro, sem JavaScript.

## Estrutura do projeto

```txt
Exemplo CRUD PHP/
  api/
    config.php
    tasks.php
  public/
    index.php
    style.css
  database.sql
  TUTORIAL.md
```

### O papel de cada arquivo

- `api/config.php`: cria a conexao com o banco usando PDO.
- `api/tasks.php`: expoe uma API JSON opcional para listar, criar, atualizar e excluir tarefas.
- `public/index.php`: interface principal da aplicacao.
- `public/style.css`: estilos da interface.
- `database.sql`: cria o banco e a tabela.

## O que precisa instalar

Para rodar o projeto, use um ambiente local como XAMPP.

Voce precisa de Xampp com:

- Apache;
- MySQL;
- PHP;
- phpMyAdmin.

## Passo a passo para criar o projeto do zero

### 1. Criar a pasta do projeto

Crie uma pasta dentro de `C:/xampp/htdocs/` com um nome, por exemplo:

```txt
C:/xampp/htdocs/Exemplo CRUD PHP
```

### 2. Criar a estrutura de pastas

Dentro da pasta principal, crie:

```txt
api/
public/
```

Depois crie os arquivos:

```txt
api/config.php
api/tasks.php
public/index.php
public/style.css
database.sql
```

### 3. Criar o banco de dados

Abra o phpMyAdmin e execute o conteudo de `database.sql`.

Esse arquivo cria:

- o banco `todo_app`;
- a tabela `tarefas`;
- alguns registros iniciais para teste.

### 4. Configurar a conexao com o banco

O arquivo `api/config.php` guarda as informacoes da conexao e cria uma funcao reutilizavel.

Exemplo:

```php
define('BANCO_HOST', '127.0.0.1');
define('BANCO_NOME', 'todo_app');
define('BANCO_USUARIO', 'root');
define('BANCO_SENHA', 'root');

function obterConexao(): PDO
{
    static $conexao = null;

    if ($conexao === null) {
        $dsn = 'mysql:host=' . BANCO_HOST . ';dbname=' . BANCO_NOME . ';charset=utf8mb4';

        $opcoes = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];

        $conexao = new PDO($dsn, BANCO_USUARIO, BANCO_SENHA, $opcoes);
    }

    return $conexao;
}
```

### 5. Criar a interface principal

O arquivo `public/index.php` mostra a lista, o formulario de criacao e os botoes de acao.

Ele faz quatro coisas principais:

- carrega as tarefas do banco;
- cria novas tarefas;
- atualiza o titulo;
- alterna o status de concluida;
- exclui tarefas.

### 6. Criar o estilo visual

O arquivo `public/style.css` deixa a pagina mais legivel para o aluno visualizar o resultado.

## Como o PHP funciona neste projeto

### Fluxo geral

1. O usuario abre a pagina no navegador.
2. O navegador pede `public/index.php`.
3. O PHP executa no servidor.
4. O PHP conecta no MySQL.
5. O PHP busca os dados.
6. O PHP monta o HTML final.
7. O navegador mostra a pagina pronta.

### Importante para explicar

O PHP roda antes da pagina chegar ao navegador.

Por isso, a parte entre `<?php` e `?>` e processada no servidor, enquanto o HTML e enviado ao navegador como resultado final.

## Conceitos basicos que o aluno precisa entender

### Variaveis

Variaveis guardam valores.

```php
$titulo = 'Estudar PHP';
$concluida = 0;
```

### Arrays

Arrays guardam varios valores em uma mesma estrutura.

```php
$dados = [
    'titulo' => 'Ler o conteudo',
    'concluida' => 0,
];
```

### Condicionais

Condicionais permitem tomar decisoes.

```php
if ($titulo === '') {
    redirecionarComMensagem('Informe o titulo da tarefa.', 'erro');
}
```

### Repeticao

O `foreach` percorre listas.

```php
foreach ($tarefas as $tarefa) {
    echo $tarefa['titulo'];
}
```

### Funcoes

Funcoes organizam o codigo e evitam repeticao.

```php
function obterConexao(): PDO
{
    // cria e retorna a conexao
}
```

## Banco de dados e SQL

O projeto usa MySQL para guardar as tarefas.

### Estrutura da tabela

```sql
CREATE TABLE IF NOT EXISTS tarefas (
  id_tarefa INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(120) NOT NULL,
  concluida TINYINT(1) NOT NULL DEFAULT 0,
  data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### O que cada campo significa

- `id_tarefa`: identificador unico;
- `titulo`: descricao da tarefa;
- `concluida`: indica se a tarefa foi finalizada;
- `data_criacao`: data de criacao;
- `data_atualizacao`: data da ultima alteracao.

## CRUD explicado com o projeto

### Create

Quando o usuario envia o formulario de nova tarefa, o PHP executa um `INSERT`.

```php
$consulta = $conexao->prepare('INSERT INTO tarefas (titulo, concluida) VALUES (:titulo, 0)');
$consulta->execute([':titulo' => $titulo]);
```

### Read

Para listar tarefas, o PHP executa um `SELECT`.

```php
$consulta = $conexao->query('SELECT id_tarefa, titulo, concluida FROM tarefas ORDER BY id_tarefa DESC');
$tarefas = $consulta->fetchAll();
```

### Update

Para atualizar, o PHP recebe o id da tarefa e o novo titulo.

```php
$consulta = $conexao->prepare('UPDATE tarefas SET titulo = :titulo WHERE id_tarefa = :id_tarefa');
```

O projeto tambem permite alternar o status de concluida:

```php
$consulta = $conexao->prepare('UPDATE tarefas SET concluida = IF(concluida = 1, 0, 1) WHERE id_tarefa = :id_tarefa');
```

### Delete

Para excluir uma tarefa, o PHP executa um `DELETE`.

```php
$consulta = $conexao->prepare('DELETE FROM tarefas WHERE id_tarefa = :id_tarefa');
```

## Por que usar PDO

PDO e a forma recomendada de acessar o banco em PHP porque:

- facilita o uso de consultas preparadas;
- ajuda a reduzir risco de injecao de SQL;
- funciona com diferentes bancos;
- deixa o codigo mais organizado.

## Formulario HTML e PHP

No projeto, o formulario envia dados com `POST`.

Exemplo simplificado:

```html
<form method="post">
  <input type="hidden" name="acao" value="criar">
  <input type="text" name="titulo" required>
  <button type="submit">Adicionar</button>
</form>
```

No PHP, os dados chegam em `$_POST`:

```php
$acao = $_POST['acao'] ?? '';
$titulo = trim((string) ($_POST['titulo'] ?? ''));
```

## Redirecionamento com mensagem

Depois de uma acao, o projeto redireciona a pagina para evitar reenvio do formulario e mostrar feedback ao aluno.

```php
function redirecionarComMensagem(string $mensagem, string $tipo = 'ok'): void
{
    header('Location: index.php?mensagem=' . urlencode($mensagem) . '&tipo=' . urlencode($tipo));
    exit;
}
```

Isso permite mostrar mensagens como:

- Tarefa adicionada com sucesso.
- Tarefa atualizada com sucesso.
- Tarefa excluida com sucesso.

## Validacoes importantes

O projeto valida alguns pontos antes de salvar no banco:

- o titulo nao pode estar vazio;
- o id da tarefa precisa ser valido;
- requisicoes invalidas retornam erro;
- a conexao com o banco usa tratamento de excecao.

## Versao em API JSON

O arquivo `api/tasks.php` mostra uma segunda forma de usar PHP: como API.

Ele aceita os metodos:

- `GET` para listar;
- `POST` para criar;
- `PUT` para atualizar;
- `DELETE` para excluir.

Isso e util para mostrar que PHP pode servir tanto paginas HTML quanto respostas JSON.

## Roteiro sugerido para seguir

### Parte 1: conceitos

1. O que e PHP.
2. Diferença entre cliente e servidor.
3. O papel do Apache e do MySQL.
4. Como o XAMPP ajuda no ambiente local.

### Parte 2: banco de dados

1. Mostrar a tabela `tarefas`.
2. Explicar chave primaria e campos basicos.
3. Executar o `database.sql`.

### Parte 3: PHP na pratica

1. Explicar `require_once`.
2. Explicar `PDO` e consultas preparadas.
3. Mostrar `SELECT`, `INSERT`, `UPDATE` e `DELETE`.
4. Mostrar `$_POST`, `$_GET` e validacao.

### Parte 4: interface

1. Mostrar o HTML.
2. Mostrar o CSS.
3. Testar criar, editar, concluir e excluir.

### Parte 5: fechamento

1. Revisar o fluxo completo.
2. Mostrar a versao API.
3. Discutir melhorias futuras.


