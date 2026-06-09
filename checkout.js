// checkout.js

document.querySelectorAll('input[name="pagamento"]').forEach(radio => {
    radio.addEventListener('change', () => {
        document.getElementById('campos-cartao').classList.add('oculto');
        document.getElementById('campos-pix').classList.add('oculto');
        document.getElementById('campos-boleto').classList.add('oculto');
        document.getElementById(`campos-${radio.value}`)?.classList.remove('oculto');
    });
});

document.getElementById('telefone')?.addEventListener('input', function() {
    let v = this.value.replace(/\D/g, '');
    v = v.replace(/^(\d{2})(\d)/g, '($1) $2');
    v = v.replace(/(\d)(\d{4})$/, '$1-$2');
    this.value = v;
});

document.getElementById('cep')?.addEventListener('input', function() {
    let v = this.value.replace(/\D/g, '');
    v = v.replace(/(\d{5})(\d)/, '$1-$2');
    this.value = v;
    if (v.replace('-','').length === 8) buscarCep(v.replace('-',''));
});

function buscarCep(cep) {
    fetch(`https://viacep.com.br/ws/${cep}/json/`)
        .then(r => r.json())
        .then(data => {
            if (!data.erro) {
                document.getElementById('endereco').value = data.logradouro || '';
                document.getElementById('bairro').value   = data.bairro     || '';
                document.getElementById('cidade').value   = data.localidade  || '';
                document.getElementById('estado').value   = data.uf          || '';
            }
        })
        .catch(() => {});
}

document.getElementById('cartao-numero')?.addEventListener('input', function() {
    let v = this.value.replace(/\D/g,'').substring(0,16);
    v = v.replace(/(.{4})/g, '$1 ').trim();
    this.value = v;
});

document.getElementById('cartao-validade')?.addEventListener('input', function() {
    let v = this.value.replace(/\D/g,'');
    if (v.length >= 2) v = v.substring(0,2) + '/' + v.substring(2,4);
    this.value = v;
});

function carregarResumoCheckout() {
    fetch('carrinho.php?acao=listar')
        .then(r => r.json())
        .then(data => {
            if (!data.itens || data.itens.length === 0) {
                window.location.href = 'pagina_carrinho.html';
                return;
            }
            const resumoEl = document.getElementById('resumo-itens');
            if (resumoEl) {
                resumoEl.innerHTML = data.itens.map(item => `
                    <div class="resumo-item">
                        <span>${item.nome} × ${item.quantidade}</span>
                        <span>${(parseFloat(item.preco) * item.quantidade).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' })}</span>
                    </div>
                `).join('') + '<hr class="resumo-divider">';
            }
            const fmt = parseFloat(data.total).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
            if (document.getElementById('resumo-total')) document.getElementById('resumo-total').textContent = fmt;
        });
}

carregarResumoCheckout();

function finalizarPedido() {
    const alerta          = document.getElementById('alerta-checkout');
    const nome            = document.getElementById('nome').value.trim();
    const email           = document.getElementById('email').value.trim();
    const telefone        = document.getElementById('telefone').value.trim();
    const cep             = document.getElementById('cep').value.trim();
    const endereco        = document.getElementById('endereco').value.trim();
    const numero          = document.getElementById('numero').value.trim();
    const bairro          = document.getElementById('bairro').value.trim();
    const cidade          = document.getElementById('cidade').value.trim();
    const estado          = document.getElementById('estado').value;
    const forma_pagamento = document.querySelector('input[name="pagamento"]:checked')?.value;

    if (!nome || !email || !telefone || !cep || !endereco || !numero || !bairro || !cidade || !estado) {
        alerta.innerHTML = '<div class="alerta erro">Preencha todos os campos obrigatórios.</div>';
        alerta.scrollIntoView({ behavior: 'smooth' });
        return;
    }

    const btn = document.querySelector('.btn-finalizar');
    btn.disabled    = true;
    btn.textContent = 'Processando...';

    fetch('finalizar_pedido.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ nome, email, telefone, cep, endereco, numero, bairro, cidade, estado, forma_pagamento })
    })
    .then(r => r.json())
    .then(res => {
        if (res.sucesso) {
            sessionStorage.setItem('pedido_confirmado', JSON.stringify({
                pedido_id: res.pedido_id, total: res.total,
                nome, email, endereco, numero, cidade, estado, forma_pagamento
            }));
            window.location.href = 'confirmacao.html';
        } else {
            alerta.innerHTML = `<div class="alerta erro">${res.erro}</div>`;
            btn.disabled    = false;
            btn.textContent = '✅ Confirmar pedido';
        }
    })
    .catch(() => {
        alerta.innerHTML = '<div class="alerta erro">Erro de conexão. Tente novamente.</div>';
        btn.disabled    = false;
        btn.textContent = '✅ Confirmar pedido';
    });
}