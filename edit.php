<?php
require("verifica.php");
require("conector.php");


if (!empty($_GET['id'])) {

    $id = (int) $_GET['id']; // segurança

    $sql = "SELECT * FROM estagiario WHERE idestagiario = $id";
    $result = $conexao->query($sql);

    if ($result && $result->num_rows > 0) {

        $userdata = $result->fetch_assoc();

        $nome     = $userdata['nome'];
        $senha    = $userdata['senha'];
        $email    = $userdata['email'];
        $telefone = $userdata['telefone'];
        $curso    = $userdata['curso'];
        $periodo  = $userdata['periodo'];
        $datanasc = $userdata['datanasc'];

    } else {
        header('Location: estagiario.php');
       
    }
    }
    
    else{
        header('location: estagiario.php');
         exit;
    }

?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Estagiário</title>
    <link rel="stylesheet" href="estilo/perfiledit.css">
    <link rel="shortcut icon" href="imagem/favicon.ico" type="image/x-icon">
    <style>
        body{
            overflow: scroll;
        }
    </style>
</head>

<body>
    <a href="estagiario.php">Voltar</a>
    <div class="caixa-conteiner">
        <div class="caixinha-card">
            <form action="savedit.php" method="post">
            
                    <h1 style="color: black;"> <strong>Atualizar Informações</strong></h1>
                    <div class="caixotes">
                        <input type="text" name="nome" required value="<?php echo $nome; ?>">
                        <label for="nome">Nome Completo</label>
                    </div>
                    
                    <div class="caixotes">
                        <input type="text" id="senha" name="senha" required value="<?php echo $senha; ?>">
                        <label for="senha">Senha</label>
                    </div>
                    
                    <div class="caixotes">
                        <input type="email" name="email"  required value="<?php echo $email; ?>">
                        <label for="email">E-mail</label>
                    </div>
                    
                     <div class="caixotes">
                        <input type="number" name="telefone" required value="<?php echo $telefone; ?>">
                        <label for="telfone">Contacto</label>
                    </div>
                    
                     <div class="caixotes">
                        <input type="text" name="curso" required value="<?php echo $curso; ?>">
                        <label for="curso">Curso</label>
                    </div>
                    
                     <div class="caixotes">
                        <input type="text" name="periodo"  required value="<?php echo $periodo; ?>">
                        <label for="periodo">Período Curricular</label>
                    </div>
                    
                     <div class="caixotes">
                        <input type="date" name="datanasc"  required value="<?php echo $datanasc; ?>">
                        <label for="datanasc">Data de Nascimento</label>
                    </div>
                    <br>
                    <input type="hidden" name="id" value="<?php echo $id; ?>">
                    <button type="submit" name="update" id="update" class="button">Atualizar</button>
            
            </form>
        </div>
    </div>
    
</body>
</html>