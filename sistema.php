<?php
require("conector.php");
session_start();

if(!isset($_SESSION['email']) || $_SESSION['nivel'] !== "estagiario"){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Ícones -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="shortcut icon" href="imagem/favicon.ico" type="image/x-icon">

    <title>Dashboard Estagiário</title>

<style>

*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body{
    background: #f4f7fb;
}

/* DASHBOARD */
.dashboard{
    display: flex;
    min-height: 100vh;
}

/* SIDEBAR */
.sidebar{
    width: 270px;
    background: linear-gradient(180deg,#0f172a,#1e293b);
    color: white;
    padding: 30px 20px;
    position: fixed;
    height: 100vh;
    box-shadow: 4px 0 20px rgba(0,0,0,0.1);
}

.logo{
    text-align: center;
    margin-bottom: 40px;
}

.logo h1{
    font-size: 28px;
    font-weight: bold;
    color: #38bdf8;
}

.logo p{
    font-size: 14px;
    color: #cbd5e1;
}

.sidebar nav{
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.sidebar nav a{
    text-decoration: none;
    color: #e2e8f0;
    padding: 14px 18px;
    border-radius: 12px;
    transition: 0.3s;
    font-size: 16px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.sidebar nav a:hover{
    background: rgba(255,255,255,0.1);
    color: #38bdf8;
    transform: translateX(5px);
}

/* CONTENT */
.content{
    margin-left: 270px;
    width: calc(100% - 270px);
    padding: 40px;
}

/* TOPBAR */
.topbar{
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 35px;
}

.topbar h2{
    font-size: 30px;
    color: #0f172a;
    font-weight: bold;
}

.topbar .perfil{
    background: white;
    padding: 10px 18px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    font-weight: 500;
}

/* HERO */
.hero{
    background: linear-gradient(135deg,#2563eb,#0ea5e9);
    border-radius: 25px;
    padding: 60px;
    color: white;
    position: relative;
    overflow: hidden;
    margin-bottom: 35px;
    box-shadow: 0 10px 30px rgba(37,99,235,0.2);
}

.hero::before{
    content: '';
    position: absolute;
    width: 300px;
    height: 300px;
    background: rgba(255,255,255,0.08);
    border-radius: 50%;
    top: -100px;
    right: -80px;
}

.hero h1{
    font-size: 42px;
    font-weight: bold;
    margin-bottom: 15px;
}

.hero p{
    font-size: 18px;
    width: 60%;
    color: #e0f2fe;
}

.hero button{
    margin-top: 25px;
    padding: 14px 28px;
    border: none;
    border-radius: 12px;
    background: white;
    color: #2563eb;
    font-weight: bold;
    transition: 0.3s;
}

.hero button:hover{
    transform: scale(1.05);
    background: #dbeafe;
}

/* CARDS */
.cards{
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(250px,1fr));
    gap: 25px;
}

.card-dashboard{
    background: white;
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.05);
    transition: 0.3s;
}

.card-dashboard:hover{
    transform: translateY(-8px);
}

.card-dashboard i{
    font-size: 35px;
    margin-bottom: 20px;
    color: #2563eb;
}

.card-dashboard h3{
    font-size: 20px;
    margin-bottom: 10px;
    color: #0f172a;
}

.card-dashboard p{
    color: #64748b;
    font-size: 15px;
}

</style>

</head>

<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">
        
            <p>Portal de Estágios</p>
        </div>

        <nav>
            <a href="sistema.php">
                <i class="fa-solid fa-house"></i>
                Home
            </a>

            <a href="meus_estagios.php">
                <i class="fa-solid fa-graduation-cap"></i>
                Meus Estágios
            </a>

            <a href="vagas_disponivel.php">
                <i class="fa-solid fa-briefcase"></i>
                Vagas Disponíveis
            </a>

            <a href="perfil.php">
                <i class="fa-solid fa-user"></i>
                Perfil
            </a>

            <a href="sair.php">
                <i class="fa-solid fa-right-from-bracket"></i>
                Sair
            </a>
        </nav>

    </aside>

    <!-- CONTENT -->
    <main class="content">

        <!-- TOPBAR -->
        <div class="topbar">
            <h2>Dashboard</h2>

            <div class="perfil">
                👋 Bem-vindo,
                <?php echo $_SESSION['email']; ?>
            </div>
        </div>

        <!-- HERO -->
        <section class="hero">

            <h1>Encontre o estágio ideal</h1>

            <p>
                Conectamos estudantes às melhores oportunidades
                profissionais para desenvolver competências,
                ganhar experiência e crescer no mercado de trabalho.
            </p>

            <button>
                Procurar Vagas
            </button>

        </section>

        <!-- CARDS -->
        <section class="cards">

            <div class="card-dashboard">
                <i class="fa-solid fa-briefcase"></i>

                <h3>Vagas Abertas</h3>

                <p>
                    Explore novas oportunidades de estágio
                    disponíveis para sua área.
                </p>
            </div>

            <div class="card-dashboard">
                <i class="fa-solid fa-file-circle-check"></i>

                <h3>Candidaturas</h3>

                <p>
                    Acompanhe todas as candidaturas feitas
                    diretamente pelo sistema.
                </p>
            </div>

            <div class="card-dashboard">
                <i class="fa-solid fa-user-graduate"></i>

                <h3>Perfil Profissional</h3>

                <p>
                    Atualize seus dados e destaque
                    suas competências profissionais.
                </p>
            </div>

        </section>

    </main>

</div>

</body>
</html>