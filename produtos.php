<?php
session_start();
require_once 'conexao.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'GET' && !isset($_SESSION['usuario_id'])) {
    http_response_code(401);
    echo json_encode(['erro' => 'Não autorizado']);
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
        $stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode($stmt->fetch());
    } else {
        $stmt = $pdo->query("SELECT * FROM produtos ORDER BY id DESC");
        echo json_encode($stmt->fetchAll());
    }
}

function criar() {
    global $pdo;
    $dados = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $stmt = $pdo->prepare(
        "INSERT INTO produtos (nome, descricao, preco, categoria, imagem) VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->execute([
        $dados['nome'],
        $dados['descricao'] ?? '',
        $dados['preco'],
        $dados['categoria'] ?? '',
        $dados['imagem'] ?? ''
    ]);
    echo json_encode(['sucesso' => true]);
}

function atualizar() {
    global $pdo;
    $dados = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $stmt = $pdo->prepare(
        "UPDATE produtos SET nome=?, descricao=?, preco=?, categoria=?, imagem=? WHERE id=?"
    );
    $stmt->execute([
        $dados['nome'],
        $dados['descricao'] ?? '',
        $dados['preco'],
        $dados['categoria'] ?? '',
        $dados['imagem'] ?? '',
        $dados['id']
    ]);
    echo json_encode(['sucesso' => true]);
}

function excluir() {
    global $pdo;
    $id = $_GET['id'] ?? null;
    if (!$id) { echo json_encode(['erro' => 'ID não informado']); return; }
    $stmt = $pdo->prepare("DELETE FROM produtos WHERE id = ?");
    $stmt->execute([$id]);
    echo json_encode(['sucesso' => true]);
}