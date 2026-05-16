<?php
session_start();
require("conector.php");

// Usando a sessão do painel do cliente
if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit();
}

// Buscando o email do usuário logado na sessão
$email = $_SESSION['email'];

// Busca os dados do usuário pelo email
$stmt = $conexao->prepare("SELECT idestagiario, nome, email, telefone, curso, periodo, datanasc FROM estagiario WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();

// Caso o usuário não exista no banco
if(!$usuario){
    echo "Usuário não encontrado!";
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Perfil do Estagiário</title>

<link rel="shortcut icon" href="imagem/favicon.ico" type="image/x-icon">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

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
    min-height: 100vh;
}

/* BOTÃO VOLTAR */
.btn-voltar{
    position: fixed;
    top: 25px;
    left: 25px;
    text-decoration: none;
    background: #0f172a;
    color: white;
    padding: 12px 18px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 500;
    transition: 0.3s;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    z-index: 100;
}

.btn-voltar:hover{
    background: #2563eb;
    transform: translateY(-3px);
}

/* CONTAINER */
.container-perfil{
    width: 100%;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 50px;
}

/* CARD */
.card-perfil{
    width: 100%;
    max-width: 900px;
    background: white;
    border-radius: 25px;
    padding: 40px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.08);
}

/* HEADER */
.header-perfil{
    text-align: center;
    margin-bottom: 35px;
}

.avatar{
    width: 90px;
    height: 90px;
    background: linear-gradient(135deg,#2563eb,#0ea5e9);
    border-radius: 50%;
    margin: 0 auto 15px auto;
    display: flex;
    justify-content: center;
    align-items: center;
    color: white;
    font-size: 35px;
}

.header-perfil h1{
    font-size: 28px;
    color: #0f172a;
    margin-bottom: 5px;
}

.header-perfil p{
    color: #64748b;
}

/* TABELA */
table{
    width: 100%;
    border-collapse: collapse;
    overflow: hidden;
    border-radius: 15px;
}

table th{
    background: #0f172a;
    color: white;
    padding: 16px;
    text-align: left;
    font-size: 14px;
    width: 35%;
}

table td{
    padding: 16px;
    border-bottom: 1px solid #e2e8f0;
    color: #334155;
    font-size: 14px;
}

table tr:nth-child(even){
    background: #f8fafc;
}

/* BOTÃO EDITAR */
.btn-editar{
    display: inline-block;
    margin-top: 25px;
    background: #2563eb;
    color: white;
    padding: 12px 18px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 500;
    transition: 0.3s;
}

.btn-editar:hover{
    background: #1d4ed8;
    transform: translateY(-3px);
}

/* RESPONSIVO */
@media(max-width: 700px){

    .container-perfil{
        padding: 20px;
    }

    .card-perfil{
        padding: 25px;
    }

    table th{
        width: 45%;
    }
}

</style>

</head>

<body>

<a href="sistema.php" class="btn-voltar">
    <i class="fa-solid fa-arrow-left"></i> Voltar
</a>

<div class="container-perfil">

    <div class="card-perfil">

        <!-- HEADER -->
        <div class="header-perfil">

            <div class="avatar">
                <i class="fa-solid fa-user"></i>
            </div>

            <h1>
                <?php echo htmlspecialchars($usuario['nome']); ?>
            </h1>

            <p>
                <?php echo htmlspecialchars($usuario['email']); ?>
            </p>

        </div>

        <!-- DADOS -->
        <table>

            <tr>
                <th>Email</th>
                <td><?php echo htmlspecialchars($usuario['email']); ?></td>
            </tr>

            <tr>
                <th>Telefone</th>
                <td><?php echo htmlspecialchars($usuario['telefone']); ?></td>
            </tr>

            <tr>
                <th>Curso</th>
                <td><?php echo htmlspecialchars($usuario['curso']); ?></td>
            </tr>

            <tr>
                <th>Período</th>
                <td><?php echo htmlspecialchars($usuario['periodo']); ?></td>
            </tr>

            <tr>
                <th>Data de Nascimento</th>
                <td><?php echo htmlspecialchars($usuario['datanasc']); ?></td>
            </tr>

        </table>

        <!-- EDITAR -->
        <a class="btn-editar"
           href="perfiledit.php?id=<?php echo $usuario['idestagiario']; ?>">

            <i class="fa-solid fa-pen-to-square"></i>
            Editar Dados

        </a>

    </div>

</div>

</body>
</html>