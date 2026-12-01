<?php

const ESPECIES = ['cachorro', 'gato', 'ave', 'roedor', 'outro'];

function formatarPet($pet)
{
    $pet['id'] = (int) $pet['id'];
    $pet['peso_kg'] = (float) $pet['peso_kg'];
    $pet['tutor_id'] = (int) $pet['tutor_id'];
    return $pet;
}

function tutorExiste($id)
{
    $stmt = conectar()->prepare('SELECT 1 FROM tutores WHERE id = ?');
    $stmt->execute([$id]);
    return (bool) $stmt->fetch();
}

function validarPet($dados)
{
    $erros = [];

    $nome = texto($dados['nome'] ?? null);
    if (!tamanhoEntre($nome, 2, 60)) {
        $erros[] = 'nome deve ter entre 2 e 60 caracteres';
    }

    $especie = texto($dados['especie'] ?? null);
    if (!in_array($especie, ESPECIES, true)) {
        $erros[] = 'especie deve ser uma de: ' . implode(', ', ESPECIES);
    }

    $raca = $dados['raca'] ?? null;
    if ($raca !== null) {
        if (!is_string($raca)) {
            $erros[] = 'raca deve ser texto ou null';
        } else {
            $raca = trim($raca);
            if ($raca === '') {
                $raca = null;
            } elseif (mb_strlen($raca) > 60) {
                $erros[] = 'raca deve ter até 60 caracteres';
            }
        }
    }

    $data = texto($dados['data_nascimento'] ?? null);
    $d = DateTime::createFromFormat('!Y-m-d', $data);
    if (!$d || $d->format('Y-m-d') !== $data) {
        $erros[] = 'data_nascimento deve estar no formato AAAA-MM-DD';
    } elseif ($d > new DateTime('today')) {
        $erros[] = 'data_nascimento não pode ser futura';
    }

    $peso = $dados['peso_kg'] ?? null;
    if ((!is_int($peso) && !is_float($peso)) || $peso <= 0 || $peso > 200) {
        $erros[] = 'peso_kg deve ser um número maior que 0 e até 200';
    }

    $tutorId = $dados['tutor_id'] ?? null;
    if (!is_int($tutorId) || $tutorId <= 0) {
        $erros[] = 'tutor_id deve ser um número inteiro';
    } elseif (!tutorExiste($tutorId)) {
        $erros[] = 'tutor_id não corresponde a um tutor existente';
    }

    if ($erros) {
        responder(422, ['detail' => $erros]);
    }

    return [
        'nome' => $nome,
        'especie' => $especie,
        'raca' => $raca,
        'data_nascimento' => $data,
        'peso_kg' => $peso,
        'tutor_id' => $tutorId,
    ];
}

function buscarPet($id)
{
    $stmt = conectar()->prepare(
        'SELECT p.id, p.nome, p.especie, p.raca, p.data_nascimento, p.peso_kg,
                p.tutor_id, t.nome AS tutor_nome
         FROM pets p
         JOIN tutores t ON t.id = p.tutor_id
         WHERE p.id = ?'
    );
    $stmt->execute([$id]);
    $pet = $stmt->fetch();
    if (!$pet) {
        erro(404, 'Pet não encontrado');
    }
    return formatarPet($pet);
}

function listarPets()
{
    $especie = $_GET['especie'] ?? null;

    $sql = 'SELECT id, nome, especie, raca, data_nascimento, peso_kg, tutor_id FROM pets';
    $params = [];
    if (is_string($especie) && $especie !== '') {
        $sql .= ' WHERE especie = ?';
        $params[] = $especie;
    }
    $sql .= ' ORDER BY nome';

    $stmt = conectar()->prepare($sql);
    $stmt->execute($params);
    $pets = array_map('formatarPet', $stmt->fetchAll());

    responder(200, ['total' => count($pets), 'pets' => $pets]);
}

function obterPet($id)
{
    responder(200, buscarPet($id));
}

function salvarPet($sql, $params)
{
    try {
        $stmt = conectar()->prepare($sql);
        $stmt->execute($params);
    } catch (PDOException $e) {
        if (($e->errorInfo[1] ?? null) == 1452) {
            responder(422, ['detail' => ['tutor_id não corresponde a um tutor existente']]);
        }
        throw $e;
    }
}

function criarPet()
{
    exigirToken();
    $p = validarPet(lerCorpo());

    salvarPet(
        'INSERT INTO pets (nome, especie, raca, data_nascimento, peso_kg, tutor_id)
         VALUES (?, ?, ?, ?, ?, ?)',
        [$p['nome'], $p['especie'], $p['raca'], $p['data_nascimento'], $p['peso_kg'], $p['tutor_id']]
    );

    responder(201, ['id' => (int) conectar()->lastInsertId()]);
}

function alterarPet($id)
{
    exigirToken();
    buscarPet($id);
    $p = validarPet(lerCorpo());

    salvarPet(
        'UPDATE pets SET nome = ?, especie = ?, raca = ?, data_nascimento = ?,
                         peso_kg = ?, tutor_id = ?
         WHERE id = ?',
        [$p['nome'], $p['especie'], $p['raca'], $p['data_nascimento'], $p['peso_kg'], $p['tutor_id'], $id]
    );

    responder(200, buscarPet($id));
}

function excluirPet($id)
{
    exigirToken();
    buscarPet($id);
    $stmt = conectar()->prepare('DELETE FROM pets WHERE id = ?');
    $stmt->execute([$id]);
    responder(204);
}
