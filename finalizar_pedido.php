<?php
session_start();
require_once 'conexao.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['erro' => 'Método inválido']);
    exit;
}

if (empty($_SESSION['carrinho'])) {
    echo json_encode(['erro' => 'Carrinho vazio']);
    exit;
}

$dados = json_decode(file_get_contents('php://input'), true);

$obrigatorios = ['nome','email','telefone','cep','endereco','numero','bairro','cidade','estado','forma_pagamento'];
foreach ($obrigatorios as $campo) {
    if (empty($dados[$campo])) {
        echo json_encode(['erro' => "Campo obrigatório: $campo"]);
        exit;
    }
}

$total = 0;
foreach ($_SESSION['carrinho'] as $item) {
    $total += $item['preco'] * $item['quantidade'];
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("
        INSERT INTO pedidos (nome, email, telefone, cep, endereco, numero, bairro, cidade, estado, forma_pagamento, total)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $dados['nome'], $dados['email'], $dados['telefone'],
        $dados['cep'], $dados['endereco'], $dados['numero'],
        $dados['bairro'], $dados['cidade'], $dados['estado'],
        $dados['forma_pagamento'], $total
    ]);

    $pedido_id = $pdo->lastInsertId();

    $stmtItem = $pdo->prepare("
        INSERT INTO itens_pedido (pedido_id, produto_id, nome_produto, preco, quantidade)
        VALUES (?, ?, ?, ?, ?)
    ");

    foreach ($_SESSION['carrinho'] as $item) {
        $stmtItem->execute([
            $pedido_id, $item['id'], $item['nome'], $item['preco'], $item['quantidade']
        ]);
    }

    $pdo->commit();
    $_SESSION['carrinho'] = [];

    echo json_encode(['sucesso' => true, 'pedido_id' => $pedido_id, 'total' => $total]);

} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['erro' => 'Erro ao salvar pedido: ' . $e->getMessage()]);
}