<?php
session_start();
include_once("conector.php");

if (!isset($_SESSION['email']) || $_SESSION['nivel'] !== 'admin') {
    // Se não for admin, redireciona para login
    header('Location: login.php');
    exit();
}

$sq = "SELECT * FROM estagiario ORDER BY idestagiario DESC ";
$ver = $conexao->query($sq);
//print_r($ver);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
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
    grid-template-columns: repeat(auto-fit,minmax(240px,1fr));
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

/* RESUMO */
.resumo{
    background: white;
    padding: 30px;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.05);
}

.resumo h3{
    margin-bottom: 20px;
    color: #0f172a;
}

.resumo ul{
    list-style: none;
}

.resumo ul li{
    padding: 12px 0;
    border-bottom: 1px solid #e2e8f0;
    color: #334155;
}

.badge{
    float: right;
    background: #dbeafe;
    color: #1d4ed8;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

</style>

</head>
<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <h1></h1>

        <nav>
            <a href="admin.php">
                <i class="fa-solid fa-house"></i>
                Home
            </a>

            <a href="estagiario.php">
                <i class="fa-solid fa-user"></i>
                Estagiários
            </a>

            <a href="estagios.php">
                <i class="fa-solid fa-graduation-cap"></i>
                Estágios
            </a>

            <a href="empresa.php">
                <i class="fa-solid fa-briefcase"></i>
                Empresas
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
            <h2>Painel Administrativo</h2>
            <p>Gerencie todo o sistema de estágios</p>
        </div>

        <!-- CARDS -->
        <div class="cards">

            <div class="card">
                <i class="fa-solid fa-users"></i>
                <h3>Estagiários</h3>
                <p>Gerir todos os estudantes registados no sistema.</p>
            </div>

            <div class="card">
                <i class="fa-solid fa-building"></i>
                <h3>Empresas</h3>
                <p>Controlar empresas e organizações cadastradas.</p>
            </div>

            <div class="card">
                <i class="fa-solid fa-briefcase"></i>
                <h3>Vagas</h3>
                <p>Monitorar todas as vagas publicadas no sistema.</p>
            </div>

        </div>

        <!-- RESUMO -->
        <div class="resumo">

            <h3>Resumo do Sistema</h3>

            <ul>
                <li>
                    Total de Estagiários
                    <span class="badge">--</span>
                </li>

                <li>
                    Total de Empresas
                    <span class="badge">--</span>
                </li>

                <li>
                    Vagas Publicadas
                    <span class="badge">--</span>
                </li>

                <li>
                    Candidaturas
                    <span class="badge">--</span>
                </li>
            </ul>

        </div>

    </main>

</div>

</body>
</html>