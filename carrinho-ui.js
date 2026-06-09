// carrinho-ui.js

function atualizarContador() {
    fetch('carrinho.php?acao=listar')
        .then(r => r.json())
        .then(data => {
            document.querySelectorAll('#contador-carrinho').forEach(el => {
                el.textContent = data.total_itens || 0;
            });
        })
        .catch(() => {});
}

function adicionarAoCarrinho(id) {
    fetch('carrinho.php?acao=adicionar', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id })
    })
    .then(r => r.json())
    .then(res => {
        if (res.sucesso) {
            mostrarToast('Produto adicionado ao carrinho! 🛒');
            document.querySelectorAll('#contador-carrinho').forEach(el => {
                el.textContent = res.total_itens;
            });
        } else {
            mostrarToast(res.erro || 'Erro ao adicionar', 'erro');
        }
    })
    .catch(() => mostrarToast('Erro de conexão', 'erro'));
}

function mostrarToast(msg, tipo = 'sucesso') {
    const toast = document.createElement('div');
    toast.className = `toast toast-${tipo}`;
    toast.textContent = msg;
    document.body.appendChild(toast);
    setTimeout(() => toast.classList.add('toast-visivel'), 10);
    setTimeout(() => {
        toast.classList.remove('toast-visivel');
        setTimeout(() => toast.remove(), 400);
    }, 3000);
}

function renderizarCarrinho() {
    const itensEl  = document.getElementById('carrinho-itens');
    const vazioEl  = document.getElementById('carrinho-vazio');
    const resumoEl = document.getElementById('carrinho-resumo');
    if (!itensEl) return;

    fetch('carrinho.php?acao=listar')
        .then(r => r.json())
        .then(data => {
            if (!data.itens || data.itens.length === 0) {
                itensEl.classList.add('oculto');
                resumoEl?.classList.add('oculto');
                vazioEl?.classList.remove('oculto');
                return;
            }

            itensEl.classList.remove('oculto');
            resumoEl?.classList.remove('oculto');
            vazioEl?.classList.add('oculto');

            itensEl.innerHTML = data.itens.map(item => `
                <div class="carrinho-item" id="item-${item.id}">
                    ${item.imagem
                        ? `<img src="${item.imagem}" alt="${item.nome}" class="item-img">`
                        : `<div class="item-img-placeholder">📦</div>`
                    }
                    <div class="item-info">
                        <h4>${item.nome}</h4>
                        <p class="item-preco">${parseFloat(item.preco).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' })}</p>
                    </div>
                    <div class="item-qty">
                        <button onclick="mudarQty(${item.id}, ${item.quantidade - 1})">−</button>
                        <span>${item.quantidade}</span>
                        <button onclick="mudarQty(${item.id}, ${item.quantidade + 1})">+</button>
                    </div>
                    <div class="item-subtotal">
                        ${(parseFloat(item.preco) * item.quantidade).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' })}
                    </div>
                    <button class="item-remover" onclick="removerItem(${item.id})">✕</button>
                </div>
            `).join('');

            const total = parseFloat(data.total);
            const fmt   = total.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
            if (document.getElementById('resumo-subtotal')) document.getElementById('resumo-subtotal').textContent = fmt;
            if (document.getElementById('resumo-total'))    document.getElementById('resumo-total').textContent    = fmt;
        });
}

function mudarQty(id, qty) {
    fetch('carrinho.php?acao=atualizar', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id, quantidade: qty })
    })
    .then(r => r.json())
    .then(() => renderizarCarrinho());
}

function removerItem(id) {
    fetch(`carrinho.php?acao=remover&id=${id}`)
        .then(r => r.json())
        .then(() => renderizarCarrinho());
}

atualizarContador();
if (document.getElementById('carrinho-itens')) {
    renderizarCarrinho();
}