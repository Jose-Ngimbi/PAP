<?php
session_start();
require("conector.php");

if(isset($_POST['submit']) && !empty($_POST['email']) && !empty($_POST['senha'])) {

    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);

    // ============================
    //  VERIFICAÇÃO DE ESTAGIÁRIO
    // ============================
    $stmt = $conexao->prepare("SELECT * FROM estagiario WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if($resultado->num_rows > 0){

        $usuario = $resultado->fetch_assoc();
      

        if(password_verify($senha, $usuario['senha'])){

            $_SESSION['email'] = $usuario['email'];
            $_SESSION['nivel'] = trim($usuario['nivel']);
            $_SESSION['id'] = $usuario['idestagiario'];

            if($_SESSION['nivel'] === 'admin'){
                header('Location: admin.php');
            } else {
                header('Location: sistema.php');
            }
            exit();
        }
    }

    // ============================
    // VERIFICAÇÃO DE EMPRESA
    // ============================
    $stmt2 = $conexao->prepare("SELECT * FROM empresa WHERE email = ?");
    $stmt2->bind_param("s", $email);
    $stmt2->execute();
    $resultado2 = $stmt2->get_result();

    if($resultado2->num_rows > 0){

        $empresa = $resultado2->fetch_assoc();

        // Senha Sem Hash:
        if($senha === $empresa['senha']){

        $_SESSION['email'] = $empresa['email'];
        $_SESSION['nivel'] = 'empresa';
        $_SESSION['id_empresa'] = $empresa['id_empresa'];

        header('Location: organizacao.php');
        exit();
        }
    }

    // Se não achou em nenhuma tabela
    echo "<script>alert('Email ou senha incorretos');window.location='login.php';</script>";
    exit();

} else {
    header('Location: login.php');
    exit();
}
?>