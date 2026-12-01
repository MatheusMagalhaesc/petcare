<?php

header('Content-Type: application/json; charset=utf-8');
date_default_timezone_set('America/Sao_Paulo');

require __DIR__ . '/src/funcoes.php';
require __DIR__ . '/src/auth.php';
require __DIR__ . '/src/tutores.php';
require __DIR__ . '/src/pets.php';

$metodo = $_SERVER['REQUEST_METHOD'];
$caminho = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$base = '/petcare';
if (strpos($caminho, $base) === 0) {
    $caminho = substr($caminho, strlen($base));
}
$caminho = '/' . trim($caminho, '/');

try {
    if ($metodo === 'POST' && $caminho === '/login') {
        login();
    }
    if ($metodo === 'POST' && $caminho === '/logout') {
        logout();
    }

    if ($caminho === '/tutores') {
        if ($metodo === 'GET') listarTutores();
        if ($metodo === 'POST') criarTutor();
    }
    if (preg_match('#^/tutores/(\d+)$#', $caminho, $m)) {
        $id = (int) $m[1];
        if ($metodo === 'GET') obterTutor($id);
        if ($metodo === 'PUT') alterarTutor($id);
        if ($metodo === 'DELETE') excluirTutor($id);
    }
    if ($metodo === 'GET' && preg_match('#^/tutores/(\d+)/pets$#', $caminho, $m)) {
        listarPetsDoTutor((int) $m[1]);
    }

    if ($caminho === '/pets') {
        if ($metodo === 'GET') listarPets();
        if ($metodo === 'POST') criarPet();
    }
    if (preg_match('#^/pets/(\d+)$#', $caminho, $m)) {
        $id = (int) $m[1];
        if ($metodo === 'GET') obterPet($id);
        if ($metodo === 'PUT') alterarPet($id);
        if ($metodo === 'DELETE') excluirPet($id);
    }

    erro(404, 'Rota não encontrada');
} catch (PDOException $e) {
    erro(500, 'Erro no banco de dados');
}
