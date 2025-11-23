<?php
    session_start();
    require "includes/conexao.php";
    // print_r($_SESSION);
    if((!isset($_SESSION['email']) == true) and (!isset($_SESSION['senha']) == true))
    {
        unset($_SESSION['email']);
        unset($_SESSION['senha']);
    }
    $logado = isset($_SESSION['email']) ? $_SESSION['email'] : null;

    if(!empty($_GET['search']))
    {
        $data = $_GET['search'];
        $sql = "SELECT * FROM usuarios WHERE id LIKE '%$data%' or nome LIKE '%$data%' or email LIKE '%$data%' ORDER BY id DESC";
    }
    else
    {
        $sql = "SELECT * FROM usuarios ORDER BY id DESC";
    }
    $result = $conexao->query($sql);
?>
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
        <div>
            <nav>
                <a href="index.php" class="Texto_Menu_Marca">Encostados</a>
                <a href="pages/produtos.php" class="Texto_Menu">Produtos</a>

            </nav>
        </div>
        <div>
            <nav class="Menulogin">
                <?php if(!empty($_SESSION['nome'])): ?>
                    <!-- Usuário logado -->
                    <p href="pages/perfil.php" class="Texto_Menu_Usuario">
                        <?= htmlspecialchars($_SESSION['nome']); ?>
                    </p>
                    <a href="pages/sair.php" class="Texto_Menu">Sair</a>
                <?php else: ?>
                    <!-- Usuário não logado -->
                    <a href="pages/formulario.php" class="Texto_Menu">Login</a>
                <?php endif; ?>
            </nav>    
        </div>
        <img class="Logo_Menu" src="./img/Logo.webp" alt="Logo Encostados">
    </footer>
    <!-- IMAGENS PASSANDO -->
    <div class="Apresentacao">
        <h1>Mais Vendidos Aqui no Encostados:</h1>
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
    

    $sqlPrimeiros = "SELECT * FROM produtos ORDER BY id ASC LIMIT 4";
    $queryPrimeiros = mysqli_query($conexao, $sqlPrimeiros);

    while ($prim = mysqli_fetch_array($queryPrimeiros)) {
    ?>
        <div class="Produtos">
            <img class="Produtos-img" src="<?php echo $prim['imagem_url']; ?>" alt="">
            <div>
                <p class="Produtos-texto"><?php echo $prim['nome']; ?></p>
                <p class="Produtos-texto-preco">R$ <?php echo number_format($prim['preco'], 2, ',', '.'); ?></p>

                <span class="Produtos-descricao" style="display:none;">
                    Boné preto clássico com ajuste confortável.
                </span>

                <button class="Produtos-botao" 
                        onclick="window.location.href='pages/produto.php?id=<?php echo $prim['id']; ?>'">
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

    while ($ult = mysqli_fetch_array($queryUltimos)) {
    ?>
        <div class="Produtos">
            <img class="Produtos-img" src="<?php echo $ult['imagem_url']; ?>" alt="">
            <div>
                <p class="Produtos-texto"><?php echo $ult['nome']; ?></p>
                <p class="Produtos-texto-preco">R$ <?php echo number_format($ult['preco'], 2, ',', '.'); ?></p>

                <span class="Produtos-descricao" style="display:none;">
                    Boné preto clássico com ajuste confortável.
                </span>

                <button class="Produtos-botao" 
                        onclick="window.location.href='pages/produto.php?id=<?php echo $ult['id']; ?>'">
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