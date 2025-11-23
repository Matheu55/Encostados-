<?php
session_start();
?>
<!DOCTYPE html>
<html lang="Pt-br">

<head>
    <meta charset="UTF-8">
    <title>Encostados</title>
    <link rel="shortcut icon" href="../img/Logo.webp" type="image/x-icon">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="../style/Enchimeno.css">
    <link rel="stylesheet" href="../style/Rodape.css">
    <link rel="stylesheet" href="../style/Produtos.css">
    <link rel="stylesheet" href="../style/Venda.css">
</head>

<body>
    <!-- CABECALHO -->
    <footer class="Menu">
        <div>
            <nav>
                <a href="../index.php" class="Texto_Menu_Marca">Encostados</a>
            </nav>
        </div>
        <div>
            <nav class="Menulogin">
                <?php if(!empty($_SESSION['nome'])): ?>
                    <!-- Usuário logado -->
                    <p href="pages/perfil.php" class="Texto_Menu_Usuario">
                        <?= htmlspecialchars($_SESSION['nome']); ?>
                    </p>
                    <a href="sair.php" class="Texto_Menu">Sair</a>
                <?php else: ?>
                    <!-- Usuário não logado -->
                    <a href="formulario.php" class="Texto_Menu">Login</a>
                <?php endif; ?>
            </nav>    
        </div>
        <img class="Logo_Menu" src="../img/Logo.webp" alt="Logo Encostados">
    </footer>

    <!-- Produtos -->
    <br>
    <h1>Produtos disponíveis no estoque:</h1>
    <br>
    <section class="Compre-tamb">
        <?php 
        require "../includes/conexao.php";

        $sql = "SELECT * FROM produtos LIMIT 4";
        $query = mysqli_query($conexao, $sql);

        while ($p = mysqli_fetch_array($query)) {
        ?>
            <div class="Produtos">
                <img class="Produtos-img" src="../<?php echo $p['imagem_url']; ?>" alt="">
                <p class="Produtos-texto"><?php echo $p['nome']; ?></p>
                <p class="Produtos-texto-preco">R$ <?php echo number_format($p['preco'], 2, ',', '.'); ?></p>
                <button class="Produtos-botao"
                onclick="window.location.href='produto.php?id=<?php echo $p['id']; ?>'">
                    Compre já
                </button>                   
            </div>
        <?php } ?>
    </section>
    <section class="Compre-tamb">
        <?php 
        $sql = "SELECT * FROM produtos LIMIT 4 OFFSET 4";
        $query = mysqli_query($conexao, $sql);

        while ($p = mysqli_fetch_array($query)) {
        ?>
            <div class="Produtos">
                <img class="Produtos-img" src="../<?php echo $p['imagem_url']; ?>" alt="">
                <p class="Produtos-texto"><?php echo $p['nome']; ?></p>
                <p class="Produtos-texto-preco">R$ <?php echo number_format($p['preco'], 2, ',', '.'); ?></p>
                <button class="Produtos-botao"
                onclick="window.location.href='produto.php?id=<?php echo $p['id']; ?>'">
                    Compre já
                </button>                
            </div>
        <?php } ?>
    </section>

    <br>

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


</body>
<script >
    document.getElementById('year').textContent = new Date().getFullYear();
</script>

</html>