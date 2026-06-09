// TECHSTORE — dashboard.js

function mostrarSecao(nome) {
    document.querySelectorAll('.secao').forEach(s => s.classList.remove('ativa'));
    document.querySelectorAll('.nav-item').forEach(b => b.classList.remove('active'));

    const secao = document.getElementById(`secao-${nome}`);
    if (secao) secao.classList.add('ativa');

    const btn = event?.currentTarget;
    if (btn) btn.classList.add('active');

    if (nome === 'produtos') carregarProdutos();
    if (nome === 'usuarios') carregarUsuarios();
}

function escHtml(str = '') {
    const d = document.createElement('div');
    d.textContent = str;
    return d.innerHTML;
}

function mostrarAlerta(secao, msg, tipo = 'sucesso') {
    const el = document.getElementById(`alerta-${secao}`);
    if (!el) return;
    el.innerHTML = `<div class="alerta ${tipo}">${msg}</div>`;
    setTimeout(() => { el.innerHTML = ''; }, 4000);
}

function abrirModal(id) { document.getElementById(id)?.classList.remove('oculto'); }
function fecharModal(id) { document.getElementById(id)?.classList.add('oculto'); }

document.querySelectorAll('.modal').forEach(modal => {
    modal.addEventListener('click', e => {
        if (e.target === modal) fecharModal(modal.id);
    });
});

// ===== PRODUTOS =====
let produtoEditandoId = null;

function carregarProdutos() {
    fetch('produtos.php')
        .then(r => r.json())
        .then(lista => renderTabela(lista))
        .catch(() => mostrarAlerta('produto', 'Erro ao carregar produtos.', 'erro'));
}

function renderTabela(lista) {
    const tbody = document.getElementById('tabela-produtos');
    if (!tbody) return;
    tbody.innerHTML = '';

    if (!lista.length) {
        tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;color:var(--cinza-600);padding:32px">Nenhum produto cadastrado.</td></tr>';
        return;
    }

    lista.forEach(p => {
        const preco = parseFloat(p.preco).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${p.id}</td>
            <td><strong>${escHtml(p.nome)}</strong></td>
            <td>${escHtml(p.categoria || '—')}</td>
            <td>${preco}</td>
            <td>
                <div class="acoes">
                    <button class="btn-editar" onclick="editarProduto(${p.id})">Editar</button>
                    <button class="btn-excluir" onclick="excluirProduto(${p.id}, '${escHtml(p.nome)}')">Excluir</button>
                </div>
            </td>
        `;
        tbody.appendChild(tr);
    });
}

function abrirModalProduto() {
    produtoEditandoId = null;
    document.getElementById('modal-produto-titulo').textContent = 'Novo Produto';
    ['produto-id','produto-nome','produto-descricao','produto-preco','produto-categoria','produto-imagem']
        .forEach(id => { const el = document.getElementById(id); if (el) el.value = ''; });
    abrirModal('modal-produto');
}

function editarProduto(id) {
    fetch(`produtos.php?id=${id}`)
        .then(r => r.json())
        .then(p => {
            produtoEditandoId = p.id;
            document.getElementById('modal-produto-titulo').textContent = 'Editar Produto';
            document.getElementById('produto-id').value        = p.id;
            document.getElementById('produto-nome').value      = p.nome;
            document.getElementById('produto-descricao').value = p.descricao || '';
            document.getElementById('produto-preco').value     = p.preco;
            document.getElementById('produto-categoria').value = p.categoria || '';
            document.getElementById('produto-imagem').value    = p.imagem || '';
            abrirModal('modal-produto');
        });
}

function salvarProduto() {
    const dados = {
        id:        document.getElementById('produto-id').value,
        nome:      document.getElementById('produto-nome').value.trim(),
        descricao: document.getElementById('produto-descricao').value.trim(),
        preco:     document.getElementById('produto-preco').value,
        categoria: document.getElementById('produto-categoria').value.trim(),
        imagem:    document.getElementById('produto-imagem').value.trim(),
    };

    if (!dados.nome || !dados.preco) {
        mostrarAlerta('produto', 'Preencha pelo menos nome e preço.', 'erro');
        return;
    }

    const url = produtoEditandoId ? 'produtos.php?acao=editar' : 'produtos.php';

    fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(dados) })
        .then(r => r.json())
        .then(res => {
            if (res.sucesso) {
                fecharModal('modal-produto');
                carregarProdutos();
                mostrarAlerta('produto', produtoEditandoId ? 'Produto atualizado!' : 'Produto criado!');
            } else {
                mostrarAlerta('produto', res.erro || 'Erro ao salvar.', 'erro');
            }
        });
}

function excluirProduto(id, nome) {
    if (!confirm(`Excluir o produto "${nome}"?`)) return;
    fetch(`produtos.php?id=${id}`, { method: 'DELETE' })
        .then(r => r.json())
        .then(res => {
            if (res.sucesso) {
                carregarProdutos();
                mostrarAlerta('produto', 'Produto excluído.');
            } else {
                mostrarAlerta('produto', res.erro || 'Erro ao excluir.', 'erro');
            }
        });
}

// ===== USUÁRIOS =====
let usuarioEditandoId = null;

function carregarUsuarios() {
    fetch('usuarios.php')
        .then(r => r.json())
        .then(lista => renderTabelaUsuarios(lista))
        .catch(() => mostrarAlerta('usuario', 'Erro ao carregar usuários.', 'erro'));
}

function renderTabelaUsuarios(lista) {
    const tbody = document.getElementById('tabela-usuarios');
    if (!tbody) return;
    tbody.innerHTML = '';

    if (!lista.length) {
        tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;color:var(--cinza-600);padding:32px">Nenhum usuário cadastrado.</td></tr>';
        return;
    }

    lista.forEach(u => {
        const badge = u.perfil === 'admin'
            ? '<span class="badge badge-admin">Admin</span>'
            : '<span class="badge badge-comum">Comum</span>';
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${u.id}</td>
            <td><strong>${escHtml(u.nome)}</strong></td>
            <td>${escHtml(u.email)}</td>
            <td>${badge}</td>
            <td>
                <div class="acoes">
                    <button class="btn-editar" onclick="editarUsuario(${u.id})">Editar</button>
                    <button class="btn-excluir" onclick="excluirUsuario(${u.id}, '${escHtml(u.nome)}')">Excluir</button>
                </div>
            </td>
        `;
        tbody.appendChild(tr);
    });
}

function abrirModalUsuario() {
    usuarioEditandoId = null;
    document.getElementById('modal-usuario-titulo').textContent = 'Novo Usuário';
    document.getElementById('senha-hint').textContent = '(obrigatória)';
    ['usuario-id','usuario-nome','usuario-email','usuario-senha'].forEach(id => {
        const el = document.getElementById(id); if (el) el.value = '';
    });
    document.getElementById('usuario-perfil').value = 'comum';
    abrirModal('modal-usuario');
}

function editarUsuario(id) {
    fetch(`usuarios.php?id=${id}`)
        .then(r => r.json())
        .then(u => {
            usuarioEditandoId = u.id;
            document.getElementById('modal-usuario-titulo').textContent = 'Editar Usuário';
            document.getElementById('senha-hint').textContent = '(deixe em branco para manter)';
            document.getElementById('usuario-id').value     = u.id;
            document.getElementById('usuario-nome').value   = u.nome;
            document.getElementById('usuario-email').value  = u.email;
            document.getElementById('usuario-senha').value  = '';
            document.getElementById('usuario-perfil').value = u.perfil;
            abrirModal('modal-usuario');
        });
}

function salvarUsuario() {
    const dados = {
        id:     document.getElementById('usuario-id').value,
        nome:   document.getElementById('usuario-nome').value.trim(),
        email:  document.getElementById('usuario-email').value.trim(),
        senha:  document.getElementById('usuario-senha').value,
        perfil: document.getElementById('usuario-perfil').value,
    };

    if (!dados.nome || !dados.email) {
        mostrarAlerta('usuario', 'Preencha nome e e-mail.', 'erro');
        return;
    }
    if (!usuarioEditandoId && !dados.senha) {
        mostrarAlerta('usuario', 'A senha é obrigatória para novos usuários.', 'erro');
        return;
    }

    const url = usuarioEditandoId ? 'usuarios.php?acao=editar' : 'usuarios.php';

    fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(dados) })
        .then(r => r.json())
        .then(res => {
            if (res.sucesso) {
                fecharModal('modal-usuario');
                carregarUsuarios();
                mostrarAlerta('usuario', usuarioEditandoId ? 'Usuário atualizado!' : 'Usuário criado!');
            } else {
                mostrarAlerta('usuario', res.erro || 'Erro ao salvar.', 'erro');
            }
        });
}

function excluirUsuario(id, nome) {
    if (!confirm(`Excluir o usuário "${nome}"?`)) return;
    fetch(`usuarios.php?id=${id}`, { method: 'DELETE' })
        .then(r => r.json())
        .then(res => {
            if (res.sucesso) {
                carregarUsuarios();
                mostrarAlerta('usuario', 'Usuário excluído.');
            } else {
                mostrarAlerta('usuario', res.erro || 'Erro ao excluir.', 'erro');
            }
        });
}

carregarProdutos();