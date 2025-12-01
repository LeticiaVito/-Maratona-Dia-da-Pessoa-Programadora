<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

$nome_usuario = $_SESSION['usuario_nome'] ?? 'Usuário';
$email_usuario = $_SESSION['usuario_email'] ?? '';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Clientes</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <header>
        <div class="titulo">Confeitaria Paladar :)</div>
        <p class="bemvindo">Bem vindo(a)<?php echo htmlspecialchars($nome_usuario) ?><br><?php echo htmlspecialchars($email_usuario) ?></p>
        <style>
            .bemvindo {
    color: white;
    font-size: 20px;
    margin-top: -10px;
    margin-bottom: 10px;;
    font-family: 'Arial', 'Verdana', 'Helvetica', sans-serif;
    color: #ffffffff; /* saddleBrown */
    background-color: #8B4513; /* LtGoldenrodYellow */
   margin-top: 15px;
}
        </style>
        <nav>
            <a href="clientes.php">Cadastro de Clientes</a>
            <a href="encomendas.php">Cadastro de pedidos</a>
            <a href="entregas.php">Gerenciar Entregas</a>
          <a href="logout.php">Sair</a>
        </nav>
    </header>

    <main>
        <form action="processa_cadastro.php" method="POST">
            <h2>Cadastro de Clientes</h2><br>
            
            <label for="nome">Nome:</label>
            <input type="text" name="nome" id="nome" required>

            <label for="celular">Celular:</label>
            <input type="text" name="celular" id="celular" required>

            <label for="endereco">Endereço:</label>
            <input type="text" name="endereco" id="endereco" required>

            <input type="submit" value="Cadastrar">
        </form>
    </main>
</body>
</html>