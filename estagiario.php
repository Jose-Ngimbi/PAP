<?php
require("verifica.php");
include_once("conector.php");

$sq = "SELECT * FROM estagiario ORDER BY idestagiario DESC ";
$ver = $conexao->query($sq);
//print_r($ver);


if (isset($_POST['update'])) {

    echo "<pre>";
    var_dump($_POST);
    echo "</pre>";
    exit;

}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Estagiários</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background: #f1f5f9;
}

.container-box{
    margin: 40px auto;
    max-width: 1200px;
}

/* HEADER */
.header{
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.header h2{
    font-weight: 700;
    color: #0f172a;
}

/* TABLE */
.table{
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
}

thead{
    background: linear-gradient(135deg,#2563eb,#0ea5e9);
    color: white;
}

th{
    font-weight: 600;
    font-size: 14px;
}

td{
    font-size: 14px;
    vertical-align: middle;
}

/* HOVER */
tbody tr:hover{
    background: #f1f5ff;
}

/* BOTÕES */
.btn{
    border-radius: 10px;
}

/* SENHA OCULTA */
.senha{
    font-family: monospace;
    color: #94a3b8;
}

/* VOLTAR */
.btn-voltar{
    position: fixed;
    top: 20px;
    left: 20px;
    background: #0f172a;
    color: white;
    padding: 10px 15px;
    border-radius: 10px;
    text-decoration: none;
    transition: 0.3s;
}

.btn-voltar:hover{
    background: #2563eb;
}

.badge{
    background: #dbeafe;
    color: #1d4ed8;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
}

</style>

</head>

<body>

<a href="admin.php" class="btn-voltar">← Voltar</a>

<div class="container container-box">

    <!-- HEADER -->
    <div class="header">
        <h2>Gestão de Estagiários</h2>
        <span class="badge">Admin Panel</span>
    </div>

    <div class="table-responsive">

        <table class="table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Telefone</th>
                    <th>Curso</th>
                    <th>Período</th>
                    <th>Nascimento</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>

            <?php
            while($user_data = mysqli_fetch_assoc($ver))
            {
                echo "<tr>";

                echo "<td>".$user_data['idestagiario']."</td>";
                echo "<td>".$user_data['nome']."</td>";

                echo "<td>".$user_data['email']."</td>";
                echo "<td>".$user_data['telefone']."</td>";
                echo "<td>".$user_data['curso']."</td>";
                echo "<td>".$user_data['periodo']."</td>";
                echo "<td>".$user_data['datanasc']."</td>";

                echo "<td>

                <a class='btn btn-sm btn-primary' href='edit.php?id=$user_data[idestagiario]'>
                ✏️
                </a>

                <a class='btn btn-sm btn-danger' href='delete.php?id=$user_data[idestagiario]'>
                🗑️
                </a>

                </td>";

                echo "</tr>";
            }
            ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>