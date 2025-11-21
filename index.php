<!DOCTYPE html>
<html lang="Pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encostados</title>
    <link rel="shortcut icon" href="./img/Logo.webp" type="image/x-icon">
    <link rel="stylesheet" href="./style/Enchimeno.css">
    <link rel="stylesheet" href="./style/Venda.css">    
    <link rel="stylesheet" href="./style/style.css">  
</head>

<body> 
    <!-- CABECALHO -->
    <footer class="Menu">
        <nav>
            <a href="index.php" class="Texto_Menu_Marca">Encostados</a>
            <a href="pages/produtos.php" class="Texto_Menu">Produtos</a>

        </nav>
        <img class="Logo_Menu" src="./img/Logo.webp" alt="Logo Encostados">
    </footer>
    <!-- IMAGENS PASSANDO -->
    <div class="Apresentacao">
        <h1>Mais vendidos Aqui no Encostados:</h1>
    </div>
    <section class="carrossel_imagens">

        <div class="grupo">

            <div>
                <img class="imagem-card" src="./img/Boné1.png" alt="Descrição do Produto 1">
            </div>
            <div>
                <img class="imagem-card" src="./img/Boné2.png" alt="Descrição do Produto 2">
            </div>
            <div>
                <img class="imagem-card" src="./img/BonéBege.png" alt="Descrição do Produto 3">
            </div>

            <div>
                <img class="imagem-card" src="./img/Boné4.png" alt="Descrição do Produto 1">
            </div>

            <div>
                <img class="imagem-card" src="./img/Boné1.png" alt="Descrição do Produto 1">
            </div>
            <div>
                <img class="imagem-card" src="./img/Boné2.png" alt="Descrição do Produto 2">
            </div>
            <div>
                <img class="imagem-card" src="./img/BonéBege.png" alt="Descrição do Produto 3">
            </div>

            <div>
                <img class="imagem-card" src="./img/Boné4.png" alt="Descrição do Produto 1">
            </div>

        </div>
    </section>
    <br>
    <!-- 4 PREDUTOS TITULADOS COMO "MELHORES"-->
    <div>
        <h2 class="Apresentacao">Produtos</h2>
    </div>
    <section class="Compre-tamb">
    <?php
    require "conexao.php";

    $sqlPrimeiros = "SELECT * FROM produtos ORDER BY id ASC LIMIT 4";
    $queryPrimeiros = mysqli_query($conexao, $sqlPrimeiros);

    while ($p = mysqli_fetch_array($queryPrimeiros)) {
    ?>
        <div class="Produtos">
            <img class="Produtos-img" src="<?php echo $p['imagem_url']; ?>" alt="">
            <div>
                <p class="Produtos-texto"><?php echo $p['nome']; ?></p>
                <p class="Produtos-texto-preço">R$ <?php echo number_format($p['preco'], 2, ',', '.'); ?></p>

                <span class="Produtos-descricao" style="display:none;">
                    Boné preto clássico com ajuste confortável.
                </span>

                <button class="Produtos-botao" 
                        onclick="window.location.href='pages/produto.php?id=<?php echo $p['id']; ?>'">
                    Compre já
                </button>

            </div>
        </div>
    <?php
    }
    ?>
        
    </section>
    <!-- SECAO PARA ENCHER DE LINGUICA -->
    <h3 class="Apresentacao">SUA HORA CHEGOU </h3>
    <section class="Enchimento">
        <div>
            <img class="Enchimento-img" src="./img/Banner.png" alt="">
        </div>
        <div>
            <h2 class="Enchimento-titulo">O CHEFE FICOU MALUCO, PAGUE 4 E LEVE 2</h2>
            <br>
            <br>
            <h6 class="Enchimento-titulo">Aproveite nossa promoção exclusiva! </h6>
        </div>
    </section>
    <br>
    <!-- MAIS PRODUTOS -->
    <div>
        <h2 class="Apresentacao">NOVA LINHA :</h2>
    </div>
    <section class="Compre-tamb">
    <?php
    $sqlUltimos = "SELECT * FROM produtos ORDER BY id DESC LIMIT 4";
    $queryUltimos = mysqli_query($conexao, $sqlUltimos);

    while ($u = mysqli_fetch_array($queryUltimos)) {
    ?>
        <div class="Produtos">
            <img class="Produtos-img" src="<?php echo $u['imagem_url']; ?>" alt="">
            <div>
                <p class="Produtos-texto"><?php echo $u['nome']; ?></p>
                <p class="Produtos-texto-preço">R$ <?php echo number_format($u['preco'], 2, ',', '.'); ?></p>

                <span class="Produtos-descricao" style="display:none;">
                    Boné preto clássico com ajuste confortável.
                </span>

                <button class="Produtos-botao" 
                        onclick="window.location.href='pages/produto.php?id=<?php echo $p['id']; ?>'">
                    Compre já
                </button>
              
            </div>
        </div>
    <?php
    }
    ?>
        
    </section>
    <br>
    <br>
    <!-- RODAPE -->
    <footer class="rodape">
        <div class="footer-container">
            <div class="footer-section">
                <h4>Encostados</h4>
                <p>A loja de bonés mais estilosa da cidade. Qualidade e atitude em cada detalhe.</p>
            </div>

            <div class="footer-section">
                <h4>Links</h4>
                <ul>
                    <li><a href="#">Início</a></li>
                    <li><a href="pages/produtos.php">Coleções</a></li>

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


</body>

</html>