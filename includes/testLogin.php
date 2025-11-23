<?php
session_start();
include('../includes/conexao.php'); 

if(isset($_POST['submit']) && !empty($_POST['email']) && !empty($_POST['senha'])){
    $email = mysqli_real_escape_string($conexao, $_POST['email']);
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuarios WHERE email = '$email'";
    $result = $conexao->query($sql);

    if(mysqli_num_rows($result) === 1){
        $usuario = mysqli_fetch_assoc($result);

        if($senha === $usuario['senha']) { 
            $_SESSION['email'] = $usuario['email'];
            $_SESSION['nome']  = $usuario['nome'];
            header('Location: ../index.php');

        } else {
            header('Location: ../pages/formulario.php?erro=1'); // senha incorreta

        }
    } else {
        header('Location: ../pages/formulario.php?erro=2'); // usuário não encontrado

    }

} else {
    header('Location: ../pages/formulario.php?erro=3'); // campos vazios
    exit;
}
?>


