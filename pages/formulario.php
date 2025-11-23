<?php

    if (isset($_POST['submit']))
    {
        //    print_r('Nome: ' . $_POST['nome']);
        //    print_r('<br>');
        //    print_r('Email: ' . $_POST['email']);
        //    print_r('<br>');
        //    print_r('Telefone' . $_POST['telefone']);
        //    print_r('<br>');
        //    print_r('Sexo: ' . $_POST['genero']);
        //    print_r('<br>');
        //    print_r('Data de nascimento: ' . $_POST['data_nascimento']);
        //    print_r('<br>');
        //    print_r('Cep: ' . $_POST['endereco']);
        //    print_r('<br>');
        //    print_r('Numero: ' . $_POST['numero']);
        //    print_r('<br>');
        //    print_r('Senha: ' . $_POST['senha']);

        require "../includes/conexao.php";

        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $telefone = $_POST['telefone'];
        $genero = $_POST['genero'];
        $data_nas = $_POST['data_nascimento'];
        $cep = $_POST['endereco'];
        $numero = $_POST['numero'];
        $senha =  $_POST['senha'];

        $result = mysqli_query($conexao, "INSERT INTO  usuarios(nome,email,telefone,sexo,data_nasc,cep,numero_casa,senha) VALUES('$nome', '$email', '$telefone', '$genero', '$data_nas', '$cep', '$numero', '$senha')");

        // Redireciona para evitar reenvio do formulário
        header('Location: formulario.php?sucesso=1');
        
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="shortcut icon" href="../img/Logo.webp" type="image/x-icon">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="../style/Formulario.css">
    <title>Encostados</title>
</head>

<body class="formulario-page">
    <footer class="Menu">
        <nav>
            <a href="../index.php" class="Texto_Menu_Marca">Encostados</a>
            <a href="produtos.php" class="Texto_Menu">Produtos</a>

        </nav>
        <img class="Logo_Menu" src="../img/Logo.webp" alt="Logo Encostados">
    </footer>
    <br><br><br>
    
    <section  class="box_flex"> 
        <div class="box-cadastro">
            <form action="formulario.php" method="POST" >
                <fieldset>
                    <legend><b>Cadastro</b></legend>
                    <br>
                    <div class="inputBox">
                        <input type="text" name="nome" id="nome" class="inputUser" required>
                        <label for="nome" class="labelInput">Primeiro Nome</label>
                    </div>
                    <br><br>
                    <div class="inputBox">
                        <input type="text" name="email" id="email" class="inputUser" required>
                        <label for="email" class="labelInput">Email</label>
                    </div>
                    <br><br>
                    <div class="inputBox">
                        <input type="tel" name="telefone" id="telefone" class="inputUser" required>
                        <label for="telefone" class="labelInput">Telefone</label>
                    </div>
                    <p>Sexo:</p>
                    <input type="radio" id="feminino" name="genero" value="feminino" required>
                    <label for="feminino">Feminino</label>
                    <br>
                    <input type="radio" id="masculino" name="genero" value="masculino" required>
                    <label for="masculino">Masculino</label>
                    <br><br>
                    <label for="data_nascimento"><b>Data de Nascimento:</b></label>
                    <input type="date" name="data_nascimento" id="data_nascimento" required>
                    <br><br><br>
                    <div class="inputBox">
                        <input type="text" name="endereco" id="endereco" class="inputUser" required>
                        <label for="endereco" class="labelInput">Cep</label>
                    </div>
                    <br><br>
                    <div class="inputBox">
                        <input type="text" name="numero" id="numero" class="inputUser" required>
                        <label for="numero" class="labelInput">Número da Casa</label>
                    </div>
                    <br><br>
                    <div class="inputBox">
                        <input type="password" name="senha" id="senha" class="inputUser" required>
                        <label for="senha" class="labelInput">Senha</label>
                    </div>
                    <br><br>
                    <input type="submit" name="submit" id="submit">
                </fieldset>
            </form>
        </div>
        <div class="box-login">
            <div class="login_container" >
                <p class="login_titulo"><b>Login</b></p> 
                <form action="../includes/testLogin.php" method="POST" >
                    <input class="login_inputUser" type="text" name="email" placeholder="Email" >
                    
                    <br><br>
                    
                    <input class="login_inputUser" type="password" name="senha" placeholder="Senha" >
                    
                    <br><br>
                    
                    <input class="login_inputUser" type="submit" name="submit" value="Enviar" id="submit_login">
                </form>
            </div> 
        </div>
    </section>
    <br>
    <br>
    <br>
    <br>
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
    <script>

    </script>

</body>

</html>