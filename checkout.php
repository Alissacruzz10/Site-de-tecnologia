<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout — TechStore</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body class="pagina-interna">

<header class="header scrolled">
    <nav class="nav container">
        <a href="index.html" class="logo">Tech<span>Store</span></a>
        <div class="nav-acoes">
            <a href="pagina_carrinho.html" class="btn-carrinho">
                🛒 <span id="contador-carrinho">0</span>
            </a>
        </div>
    </nav>
</header>

<main class="checkout-page container">
    <h1 class="checkout-titulo">Finalizar Compra</h1>

    <div class="checkout-grid">
        <div class="checkout-form">

            <div class="checkout-bloco">
                <h3>📋 Dados pessoais</h3>
                <div class="campos-inline">
                    <div class="campo"><label>Nome completo</label><input type="text" id="nome" placeholder="Seu nome completo"></div>
                    <div class="campo"><label>E-mail</label><input type="email" id="email" placeholder="seu@email.com"></div>
                </div>
                <div class="campo"><label>Telefone</label><input type="tel" id="telefone" placeholder="(11) 99999-0000" maxlength="15"></div>
            </div>

            <div class="checkout-bloco">
                <h3>📍 Endereço de entrega</h3>
                <div class="campos-inline">
                    <div class="campo"><label>CEP</label><input type="text" id="cep" placeholder="00000-000" maxlength="9"></div>
                    <div class="campo"><label>Número</label><input type="text" id="numero" placeholder="123"></div>
                </div>
                <div class="campo"><label>Endereço</label><input type="text" id="endereco" placeholder="Rua, Avenida..."></div>
                <div class="campos-inline">
                    <div class="campo"><label>Bairro</label><input type="text" id="bairro" placeholder="Bairro"></div>
                    <div class="campo"><label>Cidade</label><input type="text" id="cidade" placeholder="Cidade"></div>
                </div>
                <div class="campo">
                    <label>Estado</label>
                    <select id="estado">
                        <option value="">Selecione...</option>
                        <option value="AC">Acre</option><option value="AL">Alagoas</option>
                        <option value="AM">Amazonas</option><option value="BA">Bahia</option>
                        <option value="CE">Ceará</option><option value="DF">Distrito Federal</option>
                        <option value="ES">Espírito Santo</option><option value="GO">Goiás</option>
                        <option value="MA">Maranhão</option><option value="MG">Minas Gerais</option>
                        <option value="MS">Mato Grosso do Sul</option><option value="MT">Mato Grosso</option>
                        <option value="PA">Pará</option><option value="PB">Paraíba</option>
                        <option value="PE">Pernambuco</option><option value="PI">Piauí</option>
                        <option value="PR">Paraná</option><option value="RJ">Rio de Janeiro</option>
                        <option value="RN">Rio Grande do Norte</option><option value="RO">Rondônia</option>
                        <option value="RR">Roraima</option><option value="RS">Rio Grande do Sul</option>
                        <option value="SC">Santa Catarina</option><option value="SE">Sergipe</option>
                        <option value="SP">São Paulo</option><option value="TO">Tocantins</option>
                    </select>
                </div>
            </div>

            <div class="checkout-bloco">
                <h3>💳 Forma de pagamento</h3>
                <div class="pagamento-opcoes">
                    <label class="pagamento-opcao">
                        <input type="radio" name="pagamento" value="cartao" checked>
                        <div class="pagamento-card"><span class="pagamento-icon">💳</span><span>Cartão</span></div>
                    </label>
                    <label class="pagamento-opcao">
                        <input type="radio" name="pagamento" value="pix">
                        <div class="pagamento-card"><span class="pagamento-icon">⚡</span><span>PIX</span></div>
                    </label>
                    <label class="pagamento-opcao">
                        <input type="radio" name="pagamento" value="boleto">
                        <div class="pagamento-card"><span class="pagamento-icon">📄</span><span>Boleto</span></div>
                    </label>
                </div>

                <div id="campos-cartao">
                    <div class="campo"><label>Número do cartão</label><input type="text" id="cartao-numero" placeholder="0000 0000 0000 0000" maxlength="19"></div>
                    <div class="campo"><label>Nome no cartão</label><input type="text" id="cartao-nome" placeholder="NOME SOBRENOME"></div>
                    <div class="campos-inline">
                        <div class="campo"><label>Validade</label><input type="text" id="cartao-validade" placeholder="MM/AA" maxlength="5"></div>
                        <div class="campo"><label>CVV</label><input type="text" id="cartao-cvv" placeholder="000" maxlength="3"></div>
                    </div>
                    <div class="campo">
                        <label>Parcelas</label>
                        <select id="cartao-parcelas">
                            <option value="1">1x sem juros</option>
                            <option value="2">2x sem juros</option>
                            <option value="3">3x sem juros</option>
                            <option value="6">6x sem juros</option>
                            <option value="12">12x sem juros</option>
                        </select>
                    </div>
                </div>

                <div id="campos-pix" class="oculto">
                    <div class="pix-info">
                        <p>⚡ Após confirmar, você receberá o QR Code do PIX.</p>
                        <p>O pedido é confirmado automaticamente após o pagamento.</p>
                    </div>
                </div>

                <div id="campos-boleto" class="oculto">
                    <div class="pix-info">
                        <p>📄 O boleto será gerado após a confirmação e vence em 3 dias úteis.</p>
                    </div>
                </div>
            </div>

            <div id="alerta-checkout"></div>
            <button class="btn-primary btn-full btn-finalizar" onclick="finalizarPedido()">✅ Confirmar pedido</button>
        </div>

        <div class="checkout-resumo">
            <h3>Resumo do pedido</h3>
            <div id="resumo-itens"></div>
            <div class="resumo-linha">
                <span>Frete</span>
                <span class="frete-gratis">Grátis</span>
            </div>
            <div class="resumo-linha resumo-total">
                <span>Total</span>
                <span id="resumo-total">R$ 0,00</span>
            </div>
        </div>
    </div>
</main>

<script src="carrinho-ui.js"></script>
<script src="checkout.js"></script>
</body>
</html>