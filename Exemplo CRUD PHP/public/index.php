<?php
require_once __DIR__ . '/../api/config.php';

$mensagemRetorno = '';
$tipoRetorno = 'ok';

function redirecionarComMensagem(string $mensagem, string $tipo = 'ok'): void
{
  header('Location: index.php?mensagem=' . urlencode($mensagem) . '&tipo=' . urlencode($tipo));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $conexao = obterConexao();
        $acao = $_POST['acao'] ?? '';

        if ($acao === 'criar') {
          $titulo = trim((string) ($_POST['titulo'] ?? ''));

          if ($titulo === '') {
            redirecionarComMensagem('Informe o titulo da tarefa.', 'erro');
            }

          $consulta = $conexao->prepare('INSERT INTO tarefas (titulo, concluida) VALUES (:titulo, 0)');
          $consulta->execute([':titulo' => $titulo]);

          redirecionarComMensagem('Tarefa adicionada com sucesso.');
        }

        if ($acao === 'atualizar') {
          $idTarefa = (int) ($_POST['id_tarefa'] ?? 0);
          $titulo = trim((string) ($_POST['titulo'] ?? ''));

          if ($idTarefa <= 0 || $titulo === '') {
            redirecionarComMensagem('Dados invalidos para atualizacao.', 'erro');
            }

          $consulta = $conexao->prepare('UPDATE tarefas SET titulo = :titulo WHERE id_tarefa = :id_tarefa');
          $consulta->execute([
            ':id_tarefa' => $idTarefa,
            ':titulo' => $titulo,
            ]);

          redirecionarComMensagem('Tarefa atualizada com sucesso.');
        }

        if ($acao === 'alternar_status') {
          $idTarefa = (int) ($_POST['id_tarefa'] ?? 0);

          if ($idTarefa <= 0) {
            redirecionarComMensagem('Id da tarefa invalido para alternar status.', 'erro');
            }

          $consulta = $conexao->prepare('UPDATE tarefas SET concluida = IF(concluida = 1, 0, 1) WHERE id_tarefa = :id_tarefa');
          $consulta->execute([':id_tarefa' => $idTarefa]);

          redirecionarComMensagem('Status da tarefa atualizado.');
        }

        if ($acao === 'excluir') {
          $idTarefa = (int) ($_POST['id_tarefa'] ?? 0);

          if ($idTarefa <= 0) {
            redirecionarComMensagem('Id da tarefa invalido para exclusao.', 'erro');
            }

          $consulta = $conexao->prepare('DELETE FROM tarefas WHERE id_tarefa = :id_tarefa');
          $consulta->execute([':id_tarefa' => $idTarefa]);

          redirecionarComMensagem('Tarefa excluida com sucesso.');
        }

        redirecionarComMensagem('Acao invalida.', 'erro');
    } catch (Throwable $e) {
        redirecionarComMensagem('Erro no servidor: ' . $e->getMessage(), 'erro');
    }
}

try {
      $conexao = obterConexao();
      $consulta = $conexao->query('SELECT id_tarefa, titulo, concluida FROM tarefas ORDER BY id_tarefa DESC');
      $tarefas = $consulta->fetchAll();
} catch (Throwable $e) {
      $tarefas = [];
      $mensagemRetorno = 'Erro ao carregar tarefas: ' . $e->getMessage();
      $tipoRetorno = 'erro';
}

    if (isset($_GET['mensagem'])) {
      $mensagemRetorno = (string) $_GET['mensagem'];
      $tipoRetorno = (($_GET['tipo'] ?? 'ok') === 'erro') ? 'erro' : 'ok';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lista de Tarefas CRUD (PHP + MySQL)</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="aplicacao">
    <h1>To Do List - CRUD Sem JavaScript</h1>

    <form method="post" class="form-tarefa">
      <input type="hidden" name="acao" value="criar">
      <input type="text" name="titulo" placeholder="Digite uma tarefa" required maxlength="120">
      <button type="submit">Adicionar</button>
    </form>

    <?php if ($mensagemRetorno !== ''): ?>
      <p class="feedback <?= $tipoRetorno === 'erro' ? 'retorno-erro' : 'retorno-ok' ?>">
        <?= htmlspecialchars($mensagemRetorno, ENT_QUOTES, 'UTF-8') ?>
      </p>
    <?php endif; ?>

    <ul class="lista-tarefas">
      <?php if (count($tarefas) === 0): ?>
        <li class="item-tarefa vazia">Nenhuma tarefa cadastrada.</li>
      <?php endif; ?>

      <?php foreach ($tarefas as $tarefa): ?>
        <li class="item-tarefa">
          <div class="principal-tarefa">
            <span class="titulo-tarefa <?= ((int) $tarefa['concluida'] === 1) ? 'concluida' : '' ?>">
              <?= htmlspecialchars($tarefa['titulo'], ENT_QUOTES, 'UTF-8') ?>
            </span>
          </div>

          <div class="acoes-tarefa">
            <form method="post" class="form-linha">
              <input type="hidden" name="acao" value="alternar_status">
              <input type="hidden" name="id_tarefa" value="<?= (int) $tarefa['id_tarefa'] ?>">
              <button type="submit" class="alternar">
                <?= ((int) $tarefa['concluida'] === 1) ? 'Desfazer' : 'Concluir' ?>
              </button>
            </form>

            <form method="post" class="form-linha edicao-linha">
              <input type="hidden" name="acao" value="atualizar">
              <input type="hidden" name="id_tarefa" value="<?= (int) $tarefa['id_tarefa'] ?>">
              <input type="text" name="titulo" value="<?= htmlspecialchars($tarefa['titulo'], ENT_QUOTES, 'UTF-8') ?>" maxlength="120" required>
              <button type="submit" class="editar">Salvar</button>
            </form>

            <form method="post" class="form-linha">
              <input type="hidden" name="acao" value="excluir">
              <input type="hidden" name="id_tarefa" value="<?= (int) $tarefa['id_tarefa'] ?>">
              <button type="submit" class="excluir">Excluir</button>
            </form>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </main>
</body>
</html>