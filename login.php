<?php
require("conector.php");
session_start();

if (isset($_POST['submit'])) {

    $email_digitado    = $_POST['email'];   
    $senha_digitada    = $_POST['senha'];  

    // Busca usuário pelo email
    $stmt = $conexao->prepare("SELECT idestagiario, senha FROM estagiario WHERE email = ?");
    $stmt->bind_param("s", $email_digitado);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id, $senha_banco);
    $stmt->fetch();

    if ($stmt->num_rows > 0) {
      
        if (password_verify($senha_digitada, $senha_banco)) {
            $_SESSION['usuario_id'] = $id;
            header("Location: home.php"); 
            exit;
        } else {
            $erro = "Senha incorreta!";
        }
    } else {
        $erro = "Usuário não encontrado!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
     <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
          <link rel="stylesheet" href="./estilo/login.css">
          <link rel="shortcut icon" href="imagem/favicon.ico" type="image/x-icon">
    
    
    
</head>
<body>
    <?php if (isset($_SESSION['sucesso'])): ?>
<div class="toast-success">
    <?php 
        echo $_SESSION['sucesso']; 
        unset($_SESSION['sucesso']);
    ?>
</div>
<?php endif; ?>
    <a href="home.php" class="btn-voltar">← Voltar</a>

<div class="login-wrapper">

    <div class="login-card">

        <h1>Bem-vindo</h1>
        <p>Faça login para continuar</p>

        <?php if(isset($erro)): ?>
            <div class="msg-erro"><?= $erro ?></div>
        <?php endif; ?>

    <form action="testlogin.php" method="post">

            <div class="input-box">
    <i class="fa-solid fa-envelope"></i>
    <input type="email" name="email" placeholder="Email" required>
    </div>

    <div class="input-box">
    <i class="fa-solid fa-lock"></i>
    <input type="password" name="senha" id="password" placeholder="Senha" required>
    
    <span class="eye" onclick="togglePassword()">
        <i id="eyeIcon" class="fa-solid fa-eye"></i>
    </span>
    </div>

            <button type="submit" name="submit">Entrar</button>

            <a href="formulario-estagiario.php" class="link">
                Criar conta
            </a>

        </form>

    </div>

</div>
    <script>
function togglePassword() {
    const passwordInput = document.getElementById("password");
    const eyeIcon = document.getElementById("eyeIcon");

    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        eyeIcon.classList.remove("fa-eye");
        eyeIcon.classList.add("fa-eye-slash");
    } else {
        passwordInput.type = "password";
        eyeIcon.classList.remove("fa-eye-slash");
        eyeIcon.classList.add("fa-eye");
    }
}
setTimeout(() => {
    const msg = document.querySelector('.toast-success');
    if(msg) msg.style.display = 'none';
}, 3000); // Desaparece depois de 5 segundos
</script>
    
</body>
</html>