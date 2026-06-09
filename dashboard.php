<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}
$nome   = htmlspecialchars($_SESSION['nome']);
$perfil = $_SESSION['perfil'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — TechStore</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body class="dashboard-page">

<aside class="sidebar">
    <div class="sidebar-brand">
        <a href="index.html" class="logo">Tech<span>Store</span></a>
    </div>
    <nav class="sidebar-nav">
        <button class="nav-item active" onclick="mostrarSecao('produtos')">
            <span class="nav-icon">📦</span> Produtos
        </button>
        <?php if ($perfil === 'admin'): ?>
        <button class="nav-item" onclick="mostrarSecao('usuarios')">
            <span class="nav-icon">👥</span> Usuários
        </button>
        <?php endif; ?>
    </nav>
    <div class="sidebar-footer">
        <span class="usuario-nome">👤 <?= $nome ?></span>
        <a href="logout.php" class="btn-logout">Sair</a>
    </div>
</aside>

<main class="dashboard-main">

    <section id="secao-produtos" class="secao ativa">
        <div class="secao-header">
            <h1>Produtos</h1>
            <button class="btn-primary" onclick="abrirModalProduto()">+ Novo Produto</button>
        </div>
        <div id="alerta-produto"></div>
        <div class="tabela-wrapper">
            <table class="tabela">
                <thead>
                    <tr><th>#</th><th>Nome</th><th>Categoria</th><th>Preço</th><th>Ações</th></tr>
                </thead>
                <tbody id="tabela-produtos"></tbody>
            </table>
        </div>
    </section>

    <?php if ($perfil === 'admin'): ?>
    <section id="secao-usuarios" class="secao">
        <div class="secao-header">
            <h1>Usuários</h1>
            <button class="btn-primary" onclick="abrirModalUsuario()">+ Novo Usuário</button>
        </div>
        <div id="alerta-usuario"></div>
        <div class="tabela-wrapper">
            <table class="tabela">
                <thead>
                    <tr><th>#</th><th>Nome</th><th>E-mail</th><th>Perfil</th><th>Ações</th></tr>
                </thead>
                <tbody id="tabela-usuarios"></tbody>
            </table>
        </div>
    </section>
    <?php endif; ?>

</main>

<!-- MODAL PRODUTO -->
<div id="modal-produto" class="modal oculto">
    <div class="modal-box">
        <div class="modal-header">
            <h3 id="modal-produto-titulo">Novo Produto</h3>
            <button onclick="fecharModal('modal-produto')" class="modal-fechar">✕</button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="produto-id">
            <div class="campo"><label>Nome</label><input type="text" id="produto-nome" placeholder="Nome do produto"></div>
            <div class="campo"><label>Descrição</label><textarea id="produto-descricao" rows="3" placeholder="Descrição do produto"></textarea></div>
            <div class="campos-inline">
                <div class="campo"><label>Preço (R$)</label><input type="number" id="produto-preco" step="0.01" placeholder="0,00"></div>
                <div class="campo"><label>Categoria</label><input type="text" id="produto-categoria" placeholder="Ex: Notebooks"></div>
            </div>
            <div class="campo"><label>URL da Imagem</label><input type="url" id="produto-imagem" placeholder="https://..."></div>
        </div>
        <div class="modal-footer">
            <button class="btn-secundario" onclick="fecharModal('modal-produto')">Cancelar</button>
            <button class="btn-primary" onclick="salvarProduto()">Salvar</button>
        </div>
    </div>
</div>

<!-- MODAL USUÁRIO -->
<div id="modal-usuario" class="modal oculto">
    <div class="modal-box">
        <div class="modal-header">
            <h3 id="modal-usuario-titulo">Novo Usuário</h3>
            <button onclick="fecharModal('modal-usuario')" class="modal-fechar">✕</button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="usuario-id">
            <div class="campo"><label>Nome</label><input type="text" id="usuario-nome" placeholder="Nome completo"></div>
            <div class="campo"><label>E-mail</label><input type="email" id="usuario-email" placeholder="email@exemplo.com"></div>
            <div class="campos-inline">
                <div class="campo"><label>Senha <span id="senha-hint">(obrigatória)</span></label><input type="password" id="usuario-senha" placeholder="Mínimo 6 caracteres"></div>
                <div class="campo"><label>Perfil</label>
                    <select id="usuario-perfil">
                        <option value="comum">Comum</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secundario" onclick="fecharModal('modal-usuario')">Cancelar</button>
            <button class="btn-primary" onclick="salvarUsuario()">Salvar</button>
        </div>
    </div>
</div>

<script src="dashboard.js"></script>
</body>
</html>