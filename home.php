<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <title>Faça Cadastros em estágios On-line</title>
    <link rel="stylesheet" href="estilo/home.css">
    <link rel="shortcut icon" href="imagem/favicon.ico" type="image/x-icon">
</head>
<body>

<header>
    <div class="header-container">
        <h2 class="logo">Estágios On-line</h2>
        <nav>
            <ul class="nav-links">
                <li><a href="#">Página Inicial</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="formulario-estagiario.php">Cadastrar</a></li>
                <li><a href="sobre.php">Sobre</a></li>
            </ul>
        </nav>
    </div>
</header>

<main class="hero">

    <h1>Encontre o seu estágio ideal</h1>

    <p class="descricao-site">
        Plataforma moderna para gestão e candidatura a estágios.
        Conectamos estudantes e empresas de forma simples, rápida e segura.
    </p>
    <?php
require("conector.php");

$sql = "SELECT nome, email FROM empresa ORDER BY id_empresa DESC LIMIT 4";
$result = $conexao->query($sql);
?>

<section class="empresas-section">

    <h2>Empresas Parceiras</h2>

    <div class="empresas-grid">

        <?php while($empresa = $result->fetch_assoc()): ?>

            <div class="empresa-card">
                <div class="logo-circle">
                    🏢
                </div>

                <h3><?= htmlspecialchars($empresa['nome']) ?></h3>
                <p><?= htmlspecialchars($empresa['email']) ?></p>
            </div>

        <?php endwhile; ?>

    </div>

</section>
<br>

    <div class="actions">
        <a href="login.php" class="btn primary">Entrar</a>
        <a href="formulario-estagiario.php" class="btn secondary">Criar conta</a>
    </div>

</main>

</body>
</html>