<?php
session_start();
require_once 'conexao.php';

header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id']) || $_SESSION['perfil'] !== 'admin') {
    http_response_code(401);
    echo json_encode(['erro' => 'Acesso restrito a administradores']);
    exit;
}

$metodo = $_SERVER['REQUEST_METHOD'];
$acao   = $_GET['acao'] ?? '';

switch ($metodo) {
    case 'GET':    listar();   break;
    case 'POST':   $acao === 'editar' ? atualizar() : criar(); break;
    case 'DELETE': excluir();  break;
    default: echo json_encode(['erro' => 'Método não permitido']);
}

function listar() {
    global $pdo;
    $id = $_GET['id'] ?? null;
    if ($id) {
        $stmt = $pdo->prepare('SELECT id, nome, email, perfil, criado_em FROM usuarios WHERE id = ?');
        $stmt->execute([$id]);
        echo json_encode($stmt->fetch());
    } else {
        $stmt = $pdo->query('SELECT id, nome, email, perfil, criado_em FROM usuarios ORDER BY criado_em DESC');
        echo json_encode($stmt->fetchAll());
    }
}

function criar() {
    global $pdo;
    $dados = json_decode(file_get_contents('php://input'), true) ?? $_POST;

    $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = ?');
    $stmt->execute([$dados['email']]);
    if ($stmt->fetch()) { echo json_encode(['erro' => 'E-mail já cadastrado']); return; }

    $senha = password_hash($dados['senha'], PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO usuarios (nome, email, senha, perfil) VALUES (?, ?, ?, ?)');
    $stmt->execute([$dados['nome'], $dados['email'], $senha, $dados['perfil'] ?? 'comum']);
    echo json_encode(['sucesso' => true, 'id' => $pdo->lastInsertId()]);
}

function atualizar() {
    global $pdo;
    $dados = json_decode(file_get_contents('php://input'), true) ?? $_POST;

    if (!empty($dados['senha'])) {
        $senha = password_hash($dados['senha'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('UPDATE usuarios SET nome=?, email=?, senha=?, perfil=? WHERE id=?');
        $stmt->execute([$dados['nome'], $dados['email'], $senha, $dados['perfil'], $dados['id']]);
    } else {
        $stmt = $pdo->prepare('UPDATE usuarios SET nome=?, email=?, perfil=? WHERE id=?');
        $stmt->execute([$dados['nome'], $dados['email'], $dados['perfil'], $dados['id']]);
    }
    echo json_encode(['sucesso' => true]);
}

function excluir() {
    global $pdo;
    $id = $_GET['id'] ?? null;
    if (!$id) { echo json_encode(['erro' => 'ID não informado']); return; }
    if ($id == $_SESSION['usuario_id']) { echo json_encode(['erro' => 'Você não pode excluir sua própria conta']); return; }
    $stmt = $pdo->prepare('DELETE FROM usuarios WHERE id = ?');
    $stmt->execute([$id]);
    echo json_encode(['sucesso' => true]);
}