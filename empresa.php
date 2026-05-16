<?php
require("verifica.php");
require("conector.php");


$result = $conexao->query("SELECT * FROM empresa");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Empresas</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: 'Poppins', sans-serif;
}

body{
    background: #f1f5f9;
}

.container{
    max-width: 1200px;
    margin-top: 40px;
}

/* HEADER */
header{
    margin-bottom: 20px;
}

header h1{
    font-weight: 700;
    color: #0f172a;
}

/* TABLE */
table{
    width: 100%;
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
    font-size: 14px;
    padding: 15px;
}

td{
    padding: 15px;
    font-size: 14px;
    color: #334155;
}

/* HOVER */
tbody tr:hover{
    background: #f1f5ff;
    transition: 0.2s;
}

/* BOTÃO VOLTAR */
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
    z-index: 9999;
}

.btn-voltar:hover{
    background: #2563eb;
}

/* BADGE NIVEL */
.badge{
    background: #dbeafe;
    color: #1d4ed8;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
}

/* BOTÃO DELETE */
.btn-danger{
    border-radius: 10px;
}

</style>

</head>

<body>

<a href="admin.php" class="btn-voltar">← Voltar</a>

<div class="container">

    <header>
        <h1>Gestão de Empresas</h1>
        <p class="text-muted">Controle das empresas registadas no sistema</p>
    </header>

    <?php if ($result && $result->num_rows > 0): ?>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Email</th>
                <th>NIF</th>
                <th>Endereço</th>
                <th>Telefone</th>
                <th>Nível</th>
                <th>Ações</th>
            </tr>
        </thead>

        <tbody>

        <?php while($row = $result->fetch_assoc()): ?>

            <tr>

                <td><?= $row['id_empresa']; ?></td>
                <td><?= $row['nome']; ?></td>
                <td><?= $row['email']; ?></td>
                <td><?= $row['nif']; ?></td>
                <td><?= $row['endereco']; ?></td>
                <td><?= $row['telefone']; ?></td>

                <td>
                    <span class="badge">
                        <?= $row['nivel']; ?>
                    </span>
                </td>

                <td>

                    <a class="btn btn-sm btn-danger"
                       href="deleteedit.php?id=<?= $row['id_empresa']; ?>"
                       onclick="return confirm('Tem certeza que deseja apagar esta empresa?');">
                       
                       🗑️
                    </a>

                </td>

            </tr>

        <?php endwhile; ?>

        </tbody>

    </table>

    <?php else: ?>

        <p class="text-center">Nenhuma empresa encontrada.</p>

    <?php endif; ?>

</div>

</body>
</html>