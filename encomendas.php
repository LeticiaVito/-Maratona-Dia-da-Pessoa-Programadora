<?php
include 'conexao.php';
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

// Consulta os clientes cadastrados para preencher o <select>
$usuarios = $conn->query("SELECT id, nome FROM usuario");

$nome_usuario = $_SESSION['usuario_nome'] ?? 'Usuário';
$email_usuario = $_SESSION['usuario_email'] ?? '';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de pedidos</title>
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
    <form action="processa_encomendas.php" method="POST">
        <h2>Cadastro de pedidos</h2><br>
        
        <label for="descricao">Descrição:</label>
        <input type="text" name="descricao" id="descricao" required>

            <label for="prioridade">Prioridade:</label>
            <select name="prioridade" id="prioridade" required>
                <option value="baixa" selected>Baixa</option>
                <option value="média">Média</option>
                <option value="alta">Alta</option>
            </select>

            <label for="usuario_id">Usuário:</label>
            <select name="usuario_id" id="usuario_id" required>
                <option value="" disabled selected>Selecione o usuário</option>
                <?php while ($u = $usuarios->fetch_assoc()): ?>
                    <option value="<?= $u['id'] ?>">
                        <?= htmlspecialchars($u['nome']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <input type="submit" value="Cadastrar">
        </form>
    </main>
</body>
</html>