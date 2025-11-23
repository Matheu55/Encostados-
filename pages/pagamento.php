<?php

session_start();

?>
<!DOCTYPE html>
<html lang="Pt-br">

<head>
    <meta charset="UTF-8">
    <link rel="shortcut icon" href="../img/Logo.webp" type="image/x-icon">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style/Pagamento.css">
    <link rel="stylesheet" href="../style/style.css">
    <title>Encostados</title>
</head>

<body>
    <!-- CABECALHO -->
<footer class="Menu">
        <div>
            <nav>
                <a href="../index.php" class="Texto_Menu_Marca">Encostados</a>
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
                    <a href="sair.php" class="Texto_Menu">Sair</a>
                <?php else: ?>
                    <!-- Usuário não logado -->
                    <a href="formulario.php" class="Texto_Menu">Login</a>
                <?php endif; ?>
            </nav>    
        </div>
        <img class="Logo_Menu" src="../img/Logo.webp" alt="Logo Encostados">
    </footer>
    <div class="wrapper-pagina">
        <div class="container-principal">

            <div id="tela-carregamento">
                <div class="girador"></div>
                <p>Gerando sua chave PIX...</p>
            </div>

            <div id="conteudo-pix" style="display: none;">
                <h1>Pagamento via PIX</h1>
                <p class="descricao">Escaneie o QR Code abaixo para finalizar sua compra de bonés:</p>

                <div class="caixa-qrcode">
                    <img src="../img/pagamento.jpeg" alt="QR Code PIX Fictício" class="imagem-qrcode">
                    <p class="timer-validade">Válido por: <span id="timer">05:00</span></p>
                </div>

                <p class="separador-ou">OU</p>

                <div class="caixa-copia-cola">
                    <p>Use o código Copia e Cola:</p>
                    <div class="grupo-input-copia">
                        <input type="text" id="codigo-pix"
                            value="00020126330014BR.GOV.BC.PIX0111SUALOJADEBONES123456789" readonly>
                        <button id="botao-copiar">Copiar</button>
                    </div>
                </div>

                <p class="instrucoes">Abra o aplicativo do seu banco, escolha a opção PIX e escaneie o código ou cole a
                    chave.</p>
                <a href="produtos.php"><button class="botao-voltar">Voltar aos Produtos</button></a>
            </div>
        </div>
    </div>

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

    <script src="../scripts/Vendas.js"></script>
</body>

</html>