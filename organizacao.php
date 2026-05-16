<?php
session_start();

if(
    !isset($_SESSION['id_empresa']) ||
    $_SESSION['nivel'] != 'empresa'
){
    header("Location: login.php");
    exit();
}

$id_empresa = $_SESSION['id_empresa'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Empresa</title>

<link rel="shortcut icon" href="imagem/favicon.ico" type="image/x-icon">

<!-- Ícones -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body{
    background: #f1f5f9;
}

/* DASHBOARD */
.dashboard{
    display: flex;
    min-height: 100vh;
}

/* SIDEBAR */
.sidebar{
    width: 260px;
    background: linear-gradient(180deg,#0f172a,#1e293b);
    color: white;
    padding: 30px 20px;
    position: fixed;
    height: 100vh;
}

.sidebar h1{
    text-align: center;
    font-size: 26px;
    margin-bottom: 40px;
    color: #38bdf8;
}

.sidebar nav{
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.sidebar nav a{
    text-decoration: none;
    color: #e2e8f0;
    padding: 14px 16px;
    border-radius: 12px;
    transition: 0.3s;
    display: flex;
    align-items: center;
    gap: 10px;
}

.sidebar nav a:hover{
    background: rgba(255,255,255,0.1);
    color: #38bdf8;
    transform: translateX(5px);
}

/* CONTENT */
.content{
    margin-left: 260px;
    width: calc(100% - 260px);
    padding: 40px;
}

/* HEADER */
.header{
    margin-bottom: 30px;
}

.header h2{
    font-size: 32px;
    color: #0f172a;
}

.header p{
    color: #64748b;
    margin-top: 5px;
}

/* CARDS */
.cards{
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(250px,1fr));
    gap: 25px;
    margin-bottom: 40px;
}

.card{
    background: white;
    padding: 25px;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.05);
    transition: 0.3s;
}

.card:hover{
    transform: translateY(-6px);
}

.card i{
    font-size: 30px;
    color: #2563eb;
    margin-bottom: 15px;
}

.card h3{
    color: #0f172a;
    margin-bottom: 8px;
}

.card p{
    color: #64748b;
    font-size: 14px;
}

/* BOTÃO PRINCIPAL */
.btn-primary{
    display: inline-block;
    background: #2563eb;
    color: white;
    padding: 14px 20px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 500;
    transition: 0.3s;
}

.btn-primary:hover{
    background: #1d4ed8;
    transform: translateY(-3px);
}

</style>

</head>

<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        

        <nav>
            <a href="vagaestagio.php">
                <i class="fa-solid fa-briefcase"></i>
                Vagas de Estágio
            </a>

            <a href="formulario-vagaestagio.php">
                <i class="fa-solid fa-plus"></i>
                Criar Vaga
            </a>

            <a href="candidatos_vaga.php">
                <i class="fa-solid fa-users"></i>
                Estagiários
            </a>

            <a href="sair.php">
                <i class="fa-solid fa-right-from-bracket"></i>
                Sair
            </a>
        </nav>

    </aside>

    <!-- CONTENT -->
    <main class="content">

        <!-- HEADER -->
        <div class="header">
            <h2>Área Empresarial</h2>
            <p>Gerencie vagas, candidatos e oportunidades de estágio</p>
        </div>

        <!-- CARDS -->
        <div class="cards">

            <div class="card">
                <i class="fa-solid fa-briefcase"></i>
                <h3>Criar Vagas</h3>
                <p>Publique novas oportunidades de estágio para estudantes.</p>
            </div>

            <div class="card">
                <i class="fa-solid fa-users"></i>
                <h3>Candidatos</h3>
                <p>Veja todos os estagiários que se candidataram às vagas.</p>
            </div>

            <div class="card">
                <i class="fa-solid fa-chart-line"></i>
                <h3>Gestão</h3>
                <p>Acompanhe o desempenho das suas vagas publicadas.</p>
            </div>

        </div>

        <!-- BOTÃO -->
        <a href="formulario-vagaestagio.php" class="btn-primary">
            <i class="fa-solid fa-plus"></i>
            Cadastrar Nova Vaga
        </a>

    </main>

</div>

</body>
</html>