<?php
session_start();
require_once 'conexao.php';

header('Content-Type: application/json');

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

$acao = $_GET['acao'] ?? '';

switch ($acao) {
    case 'adicionar': adicionar(); break;
    case 'remover':   remover();   break;
    case 'atualizar': atualizar(); break;
    case 'listar':    listar();    break;
    case 'limpar':    limpar();    break;
    default: echo json_encode(['erro' => 'Ação inválida']);
}

function adicionar() {
    $dados = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $id    = intval($dados['id'] ?? 0);
    if (!$id) { echo json_encode(['erro' => 'Produto inválido']); return; }

    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM produtos WHERE id = ?');
    $stmt->execute([$id]);
    $produto = $stmt->fetch();

    if (!$produto) { echo json_encode(['erro' => 'Produto não encontrado']); return; }

    if (isset($_SESSION['carrinho'][$id])) {
        $_SESSION['carrinho'][$id]['quantidade']++;
    } else {
        $_SESSION['carrinho'][$id] = [
            'id'         => $produto['id'],
            'nome'       => $produto['nome'],
            'preco'      => $produto['preco'],
            'imagem'     => $produto['imagem'],
            'quantidade' => 1
        ];
    }

    echo json_encode(['sucesso' => true, 'total_itens' => contarItens()]);
}

function remover() {
    $id = intval($_GET['id'] ?? 0);
    unset($_SESSION['carrinho'][$id]);
    echo json_encode(['sucesso' => true, 'total_itens' => contarItens()]);
}

function atualizar() {
    $dados = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $id    = intval($dados['id'] ?? 0);
    $qty   = intval($dados['quantidade'] ?? 1);

    if ($qty <= 0) {
        unset($_SESSION['carrinho'][$id]);
    } elseif (isset($_SESSION['carrinho'][$id])) {
        $_SESSION['carrinho'][$id]['quantidade'] = $qty;
    }

    echo json_encode(['sucesso' => true, 'total_itens' => contarItens()]);
}

function listar() {
    $carrinho = $_SESSION['carrinho'];
    $total    = 0;
    foreach ($carrinho as $item) {
        $total += $item['preco'] * $item['quantidade'];
    }
    echo json_encode([
        'itens'       => array_values($carrinho),
        'total'       => $total,
        'total_itens' => contarItens()
    ]);
}

function limpar() {
    $_SESSION['carrinho'] = [];
    echo json_encode(['sucesso' => true]);
}

function contarItens() {
    $total = 0;
    foreach ($_SESSION['carrinho'] as $item) {
        $total += $item['quantidade'];
    }
    return $total;
}