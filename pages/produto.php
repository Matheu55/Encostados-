<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Detalhes do Produto</title>
    <link rel="shortcut icon" href="../img/Logo.webp" type="image/x-icon">
    <link rel="stylesheet" href="../style/Normalize.css">
    <link rel="stylesheet" href="../style/produto.css">
    <link rel="stylesheet" href="../style/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

</head>

<body>
    <!-- CABECALHO -->
    <header class="Menu">
        <nav>
            <a href="../index.php" class="Texto_Menu_Marca">Encostados</a>
            <a href="produtos.php" class="Texto_Menu">Produtos</a>
        </nav>
        <img class="Logo_Menu" src="../img/Logo.webp" alt="Logo Encostados">
    </header>
    <!-- PRODUTO -->
    <section id="container-detalhes">
        <div>
            <img id="imagem-produto" class="alteracao-tamanho" alt="Imagem do Produto" style="max-width: 425px;">
        </div>

        <div >
            <h2 id="nome-produto">Carregando...</h2>
            <p>
                <strong>Preço:</strong> <span id="preco-produto">...</span>
            </p>
            <br>
            <h3>Descrição:</h3>
            <p id="descricao-produto">...</p>

            <hr>
            <a href="pagamento.html"><button  >Comprar Agora</button></a>
        </div>

        <!-- DESCRIÇAO PRODUTO -->

        <section class="detalhes-produto">
            <h2>Detalhes do Produto</h2>

            <div class="linha">
                <span class="titulo">Categoria</span>
                <span class="valor">Bonés · Moda</span>
            </div>

            <div class="linha">
                <span class="titulo">Marca</span>
                <span class="valor">Encostados</span>
            </div>

            <div class="linha">
                <span class="titulo">País de Origem</span>
                <span class="valor">Brasil</span>
            </div>

            <div class="linha">
                <span class="titulo">Material</span>
                <span class="valor">Impermeável, Poliamida</span>
            </div>

            <div class="linha">
                <span class="titulo">Quantidade</span>
                <span class="valor">54</span>
            </div>

            <div class="linha">
                <span class="titulo">Tamanho do Pacote</span>
                <span class="valor">Tamanho Ajustável</span>
            </div>

            <div class="linha">
                <span class="titulo">Envio de</span>
                <span class="valor">São Paulo</span>
            </div>
        </section>

        <section class="descricao-produto">
            <h2>Descrição do Produto</h2>
            <p>
                Boné impermeável premium, confortável e estiloso para o dia a dia.
                Ideal para skate, streetwear e uso casual.
            </p>
        </section>

    </section>

    <footer class="rodape">
        <div class="footer-container">
            <div class="footer-section">
                <h4>Encostados</h4>
                <p>A loja de bonés mais estilosa da cidade. Qualidade e atitude em cada detalhe.</p>
            </div>

            <div class="footer-section">
                <h4>Links</h4>
                <ul>
                    <li><a href="../index.php">Início</a></li>
                    <li><a href="produtos.php">Coleções</a></li>

                </ul>
            </div>

            <div class="footer-section">
                <h4>Contato</h4>
                <p>Email: contato@encostados.com</p>
                <br>
                <p>Tel: (11) 4002-8922</p>
                <div class="socials">
                    <a href="https://www.facebook.com/?locale=pt_BR" aria-label="Facebook" target="_blank">F</a>
                    <a href="https://www.instagram.com/" aria-label="Instagram" target="_blank">I</a>
                    <a href="https://x.com/" aria-label="Twitter" target="_blank">T</a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            © <span id="year"></span> Encostados - Todos os direitos reservados.
        </div>
    </footer>

    <script src="/App.js"></script>
</body>

</html>