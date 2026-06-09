// TECHSTORE — main.js

const header = document.getElementById('header');

window.addEventListener('scroll', () => {
    header?.classList.toggle('scrolled', window.scrollY > 20);
});

const navToggle = document.getElementById('nav-toggle');
const navLinks  = document.getElementById('nav-links');

navToggle?.addEventListener('click', () => {
    navLinks?.classList.toggle('aberto');
});

(function iniciarCarrossel() {
    const track   = document.getElementById('carrossel-track');
    const slides  = track?.querySelectorAll('.slide');
    const dotsEl  = document.getElementById('carrossel-dots');
    const btnPrev = document.getElementById('btn-prev');
    const btnNext = document.getElementById('btn-next');

    if (!track || !slides || slides.length === 0) return;

    let atual = 0;
    let intervalo;

    slides.forEach((_, i) => {
        const dot = document.createElement('button');
        dot.classList.add('dot');
        if (i === 0) dot.classList.add('ativo');
        dot.addEventListener('click', () => irPara(i));
        dotsEl?.appendChild(dot);
    });

    function irPara(indice) {
        atual = (indice + slides.length) % slides.length;
        track.style.transform = `translateX(-${atual * 100}%)`;
        document.querySelectorAll('.dot').forEach((d, i) => {
            d.classList.toggle('ativo', i === atual);
        });
    }

    function avancar() { irPara(atual + 1); }
    function voltar()  { irPara(atual - 1); }

    btnNext?.addEventListener('click', () => { avancar(); reiniciar(); });
    btnPrev?.addEventListener('click', () => { voltar();  reiniciar(); });

    function reiniciar() {
        clearInterval(intervalo);
        intervalo = setInterval(avancar, 5000);
    }

    reiniciar();
})();

(function carregarProdutos() {
    const grid = document.getElementById('produtos-grid');
    if (!grid) return;

    fetch('produtos.php')
        .then(response => {
            if (!response.ok) throw new Error('Erro ao carregar produtos');
            return response.json();
        })
        .then(produtos => {
            grid.innerHTML = '';

            if (!Array.isArray(produtos) || produtos.length === 0) {
                grid.innerHTML = '<p style="grid-column:1/-1;text-align:center;">Nenhum produto cadastrado.</p>';
                return;
            }

            produtos.forEach(produto => {
                const preco = parseFloat(produto.preco || 0).toLocaleString('pt-BR', {
                    style: 'currency', currency: 'BRL'
                });

                const card = document.createElement('article');
                card.className = 'card-produto';
                card.innerHTML = `
                    ${produto.imagem
                        ? `<img src="${escHtml(produto.imagem)}" class="card-imagem" alt="${escHtml(produto.nome)}">`
                        : `<div class="card-imagem-placeholder">📦</div>`
                    }
                    <div class="card-corpo">
                        <p class="card-categoria">${escHtml(produto.categoria || 'Geral')}</p>
                        <h3 class="card-nome">${escHtml(produto.nome)}</h3>
                        <p class="card-descricao">${escHtml(produto.descricao || '')}</p>
                        <div class="card-rodape">
                            <span class="card-preco">${preco}</span>
                            <button class="card-btn" onclick="adicionarAoCarrinho(${produto.id})">
                                🛒 Comprar
                            </button>
                        </div>
                    </div>
                `;
                grid.appendChild(card);
            });
        })
        .catch(error => {
            console.error(error);
            grid.innerHTML = '<p style="grid-column:1/-1;text-align:center;color:#777;">Não foi possível carregar os produtos.</p>';
        });
})();

function escHtml(texto = '') {
    const div = document.createElement('div');
    div.textContent = texto;
    return div.innerHTML;
}