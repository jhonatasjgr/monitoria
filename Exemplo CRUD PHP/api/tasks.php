<?php
require_once __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

function enviarJson(int $codigoHttp, array $conteudo): void
{
    http_response_code($codigoHttp);
    echo json_encode($conteudo, JSON_UNESCAPED_UNICODE);
    exit;
}

function lerCorpoJson(): array
{
    $conteudo = file_get_contents('php://input');
    $decodificado = json_decode($conteudo, true);

    return is_array($decodificado) ? $decodificado : [];
}

function obterIdTarefaDaQuery(): int
{
    return isset($_GET['id_tarefa']) ? (int) $_GET['id_tarefa'] : 0;
}

try {
    $conexao = obterConexao();
    $metodo = $_SERVER['REQUEST_METHOD'];

    if ($metodo === 'GET') {
        $consulta = $conexao->query('SELECT id_tarefa, titulo, concluida, data_criacao, data_atualizacao FROM tarefas ORDER BY id_tarefa DESC');
        $tarefas = $consulta->fetchAll();

        enviarJson(200, ['sucesso' => true, 'dados' => $tarefas]);
    }

    if ($metodo === 'POST') {
        $corpo = lerCorpoJson();
        $titulo = trim((string) ($corpo['titulo'] ?? ''));

        if ($titulo === '') {
            enviarJson(422, ['sucesso' => false, 'mensagem' => 'O titulo e obrigatorio.']);
        }

        $consulta = $conexao->prepare('INSERT INTO tarefas (titulo, concluida) VALUES (:titulo, 0)');
        $consulta->execute([':titulo' => $titulo]);

        $idTarefa = (int) $conexao->lastInsertId();

        $busca = $conexao->prepare('SELECT id_tarefa, titulo, concluida, data_criacao, data_atualizacao FROM tarefas WHERE id_tarefa = :id_tarefa');
        $busca->execute([':id_tarefa' => $idTarefa]);
        $tarefa = $busca->fetch();

        enviarJson(201, ['sucesso' => true, 'mensagem' => 'Tarefa criada.', 'dados' => $tarefa]);
    }

    if ($metodo === 'PUT') {
        $idTarefa = obterIdTarefaDaQuery();

        if ($idTarefa <= 0) {
            enviarJson(422, ['sucesso' => false, 'mensagem' => 'Um id_tarefa valido e obrigatorio.']);
        }

        $corpo = lerCorpoJson();
        $titulo = array_key_exists('titulo', $corpo) ? trim((string) $corpo['titulo']) : null;
        $concluida = array_key_exists('concluida', $corpo) ? (int) ((bool) $corpo['concluida']) : null;

        if ($titulo === null && $concluida === null) {
            enviarJson(422, ['sucesso' => false, 'mensagem' => 'Nada para atualizar.']);
        }

        $partes = [];
        $parametros = [':id_tarefa' => $idTarefa];

        if ($titulo !== null) {
            if ($titulo === '') {
                enviarJson(422, ['sucesso' => false, 'mensagem' => 'O titulo nao pode estar vazio.']);
            }
            $partes[] = 'titulo = :titulo';
            $parametros[':titulo'] = $titulo;
        }

        if ($concluida !== null) {
            $partes[] = 'concluida = :concluida';
            $parametros[':concluida'] = $concluida;
        }

        $sql = 'UPDATE tarefas SET ' . implode(', ', $partes) . ' WHERE id_tarefa = :id_tarefa';
        $consulta = $conexao->prepare($sql);
        $consulta->execute($parametros);

        if ($consulta->rowCount() === 0) {
            $existe = $conexao->prepare('SELECT id_tarefa FROM tarefas WHERE id_tarefa = :id_tarefa');
            $existe->execute([':id_tarefa' => $idTarefa]);
            if (!$existe->fetch()) {
                enviarJson(404, ['sucesso' => false, 'mensagem' => 'Tarefa nao encontrada.']);
            }
        }

        $busca = $conexao->prepare('SELECT id_tarefa, titulo, concluida, data_criacao, data_atualizacao FROM tarefas WHERE id_tarefa = :id_tarefa');
        $busca->execute([':id_tarefa' => $idTarefa]);
        $tarefa = $busca->fetch();

        enviarJson(200, ['sucesso' => true, 'mensagem' => 'Tarefa atualizada.', 'dados' => $tarefa]);
    }

    if ($metodo === 'DELETE') {
        $idTarefa = obterIdTarefaDaQuery();

        if ($idTarefa <= 0) {
            enviarJson(422, ['sucesso' => false, 'mensagem' => 'Um id_tarefa valido e obrigatorio.']);
        }

        $consulta = $conexao->prepare('DELETE FROM tarefas WHERE id_tarefa = :id_tarefa');
        $consulta->execute([':id_tarefa' => $idTarefa]);

        if ($consulta->rowCount() === 0) {
            enviarJson(404, ['sucesso' => false, 'mensagem' => 'Tarefa nao encontrada.']);
        }

        enviarJson(200, ['sucesso' => true, 'mensagem' => 'Tarefa excluida.']);
    }

    enviarJson(405, ['sucesso' => false, 'mensagem' => 'Metodo nao permitido.']);
} catch (PDOException $e) {
    enviarJson(500, ['sucesso' => false, 'mensagem' => 'Erro de banco de dados.', 'erro' => $e->getMessage()]);
} catch (Throwable $e) {
    enviarJson(500, ['sucesso' => false, 'mensagem' => 'Erro no servidor.', 'erro' => $e->getMessage()]);
}
