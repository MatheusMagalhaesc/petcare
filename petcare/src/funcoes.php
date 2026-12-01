<?php

function conectar()
{
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=localhost;port=3306;dbname=petcare;charset=utf8mb4',
            'root',
            '',
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
        $pdo->exec("SET time_zone = '" . date('P') . "'");
    }
    return $pdo;
}

function responder($status, $dados = null)
{
    http_response_code($status);
    if ($status !== 204) {
        echo json_encode($dados, JSON_UNESCAPED_UNICODE);
    }
    exit;
}

function erro($status, $mensagem)
{
    responder($status, ['detail' => $mensagem]);
}

function lerCorpo()
{
    $bruto = file_get_contents('php://input');
    $dados = json_decode($bruto, true);
    if (!is_array($dados)) {
        erro(400, 'Corpo da requisição não é um JSON válido');
    }
    return $dados;
}

function exigirToken()
{
    $cabecalho = $_SERVER['HTTP_AUTHORIZATION']
        ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION']
        ?? '';

    if (!preg_match('/^Bearer\s+(\S+)$/i', trim($cabecalho), $m)) {
        erro(401, 'Token não informado');
    }

    $stmt = conectar()->prepare(
        'SELECT usuario_id FROM tokens WHERE token = ? AND expira_em > NOW()'
    );
    $stmt->execute([$m[1]]);
    $linha = $stmt->fetch();

    if (!$linha) {
        erro(401, 'Token inválido ou expirado');
    }

    return ['usuario_id' => (int) $linha['usuario_id'], 'token' => $m[1]];
}

function texto($valor)
{
    return is_string($valor) ? trim($valor) : '';
}

function tamanhoEntre($valor, $min, $max)
{
    $n = mb_strlen($valor);
    return $n >= $min && $n <= $max;
}
