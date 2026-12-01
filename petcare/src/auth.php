<?php

function login()
{
    $dados = lerCorpo();
    $email = texto($dados['email'] ?? null);
    $senha = $dados['senha'] ?? null;

    $erros = [];
    if ($email === '') {
        $erros[] = 'email é obrigatório';
    }
    if (!is_string($senha) || $senha === '') {
        $erros[] = 'senha é obrigatória';
    }
    if ($erros) {
        responder(422, ['detail' => $erros]);
    }

    $stmt = conectar()->prepare('SELECT id, senha_hash FROM usuarios WHERE email = ?');
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    if (!$usuario || !password_verify($senha, $usuario['senha_hash'])) {
        erro(401, 'E-mail ou senha inválidos');
    }

    $token = bin2hex(random_bytes(32));
    $expiraEm = date('Y-m-d H:i:s', time() + 2 * 60 * 60);

    $stmt = conectar()->prepare(
        'INSERT INTO tokens (usuario_id, token, expira_em) VALUES (?, ?, ?)'
    );
    $stmt->execute([$usuario['id'], $token, $expiraEm]);

    responder(200, [
        'token' => $token,
        'tipo' => 'Bearer',
        'expira_em' => $expiraEm,
    ]);
}

function logout()
{
    $auth = exigirToken();
    $stmt = conectar()->prepare('DELETE FROM tokens WHERE token = ?');
    $stmt->execute([$auth['token']]);
    responder(204);
}
