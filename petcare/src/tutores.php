<?php

function validarTutor($dados)
{
    $tutor = [
        'nome' => texto($dados['nome'] ?? null),
        'telefone' => texto($dados['telefone'] ?? null),
        'email' => texto($dados['email'] ?? null),
    ];

    $erros = [];
    if (!tamanhoEntre($tutor['nome'], 2, 100)) {
        $erros[] = 'nome deve ter entre 2 e 100 caracteres';
    }
    if ($tutor['telefone'] === '') {
        $erros[] = 'telefone é obrigatório';
    } elseif (mb_strlen($tutor['telefone']) > 20) {
        $erros[] = 'telefone deve ter até 20 caracteres';
    }
    if (!filter_var($tutor['email'], FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'email inválido';
    }

    if ($erros) {
        responder(422, ['detail' => $erros]);
    }
    return $tutor;
}

function buscarTutor($id)
{
    $stmt = conectar()->prepare('SELECT id, nome, telefone, email FROM tutores WHERE id = ?');
    $stmt->execute([$id]);
    $tutor = $stmt->fetch();
    if (!$tutor) {
        erro(404, 'Tutor não encontrado');
    }
    $tutor['id'] = (int) $tutor['id'];
    return $tutor;
}

function listarTutores()
{
    $tutores = conectar()
        ->query('SELECT id, nome, telefone, email FROM tutores ORDER BY nome')
        ->fetchAll();
    foreach ($tutores as &$t) {
        $t['id'] = (int) $t['id'];
    }
    responder(200, ['total' => count($tutores), 'tutores' => $tutores]);
}

function obterTutor($id)
{
    responder(200, buscarTutor($id));
}

function listarPetsDoTutor($id)
{
    $tutor = buscarTutor($id);
    $stmt = conectar()->prepare(
        'SELECT id, nome, especie, raca, data_nascimento, peso_kg, tutor_id
         FROM pets WHERE tutor_id = ? ORDER BY nome'
    );
    $stmt->execute([$id]);
    $pets = array_map('formatarPet', $stmt->fetchAll());

    responder(200, [
        'tutor' => $tutor,
        'total' => count($pets),
        'pets' => $pets,
    ]);
}

function criarTutor()
{
    exigirToken();
    $tutor = validarTutor(lerCorpo());

    try {
        $pdo = conectar();
        $stmt = $pdo->prepare('INSERT INTO tutores (nome, telefone, email) VALUES (?, ?, ?)');
        $stmt->execute([$tutor['nome'], $tutor['telefone'], $tutor['email']]);
    } catch (PDOException $e) {
        if (($e->errorInfo[1] ?? null) == 1062) {
            erro(409, 'Já existe um tutor com este e-mail');
        }
        throw $e;
    }

    responder(201, ['id' => (int) $pdo->lastInsertId()]);
}

function alterarTutor($id)
{
    exigirToken();
    buscarTutor($id);
    $tutor = validarTutor(lerCorpo());

    try {
        $stmt = conectar()->prepare(
            'UPDATE tutores SET nome = ?, telefone = ?, email = ? WHERE id = ?'
        );
        $stmt->execute([$tutor['nome'], $tutor['telefone'], $tutor['email'], $id]);
    } catch (PDOException $e) {
        if (($e->errorInfo[1] ?? null) == 1062) {
            erro(409, 'Já existe um tutor com este e-mail');
        }
        throw $e;
    }

    responder(200, buscarTutor($id));
}

function excluirTutor($id)
{
    exigirToken();
    buscarTutor($id);

    try {
        $stmt = conectar()->prepare('DELETE FROM tutores WHERE id = ?');
        $stmt->execute([$id]);
    } catch (PDOException $e) {
        if (($e->errorInfo[1] ?? null) == 1451) {
            erro(409, 'Tutor possui pets cadastrados e não pode ser excluído');
        }
        throw $e;
    }

    responder(204);
}
