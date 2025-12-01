<?php
// Inclui a conexão com o banco de dados
include 'conexao.php';

// Obtém o ID da encomenda passado na URL (GET)
$id_tarefa = $_GET['id_tarefa'] ?? null;

// Verifica se o ID da encomenda foi fornecido
if ($id_tarefa) {
    // Corrige a consulta para usar a chave primária "id" em vez de "id_tarefa"
    $sql = "SELECT * FROM tarefa WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_tarefa);  // Passa o ID para a consulta
    $stmt->execute();
    $result = $stmt->get_result();
    $tarefa = $result->fetch_assoc();
} else {
    echo "ID da encomenda não informado.";
    exit;
}

// Consulta os clientes cadastrados
$usuarios = $conn->query("SELECT id, nome FROM usuario");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Encomendas</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <header>
        <div class="titulo">Confeitaria Paladar :)</div>
        <nav>
            <a href="clientes.php">Cadastro de Clientes</a>
            <a href="encomendas.php">Cadastro de Encomendas</a>
            <a href="entregas.php">Gerenciar Entregas</a>
        </nav>
    </header>

    <main>
        <h2>Editar Tarefa</h2>
        <form action="atualizar_tarefa.php" method="POST">
            <!-- Campo oculto para passar o ID da tarefa -->
            <input type="hidden" name="id_tarefa" value="<?= $tarefa['id'] ?>">

            <!-- Campo de seleção de usuário -->
            <label>Usuário:</label>
            <select name="usuario_id" required>
                <?php while ($u = $usuarios->fetch_assoc()): ?>
                    <option value="<?= $u['id'] ?>" <?= $u['id'] == $tarefa['usuario_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($u['nome']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <!-- Campo de descrição da tarefa -->
            <label>Descrição:</label>
            <input type="text" name="descricao" value="<?= htmlspecialchars($tarefa['descricao']) ?>" required>

            <!-- Campo de prioridade -->
            <label>Prioridade:</label>
            <select name="prioridade" required>
                <option value="baixa" <?= $tarefa['prioridade'] == 'baixa' ? 'selected' : '' ?>>Baixa</option>
                <option value="média" <?= $tarefa['prioridade'] == 'média' ? 'selected' : '' ?>>Média</option>
                <option value="alta" <?= $tarefa['prioridade'] == 'alta' ? 'selected' : '' ?>>Alta</option>
            </select>

            <!-- Campo de status da tarefa -->
            <label>Status:</label>
            <select name="status" required>
                <option value="a fazer" <?= $tarefa['status'] == 'a fazer' ? 'selected' : '' ?>>A Fazer</option>
                <option value="fazendo" <?= $tarefa['status'] == 'fazendo' ? 'selected' : '' ?>>Fazendo</option>
                <option value="pronto" <?= $tarefa['status'] == 'pronto' ? 'selected' : '' ?>>Pronto</option>
            </select>

            <!-- Campo de data de cadastro -->
            <label>Data Cadastro:</label>
            <input type="date" name="data_cadastro" value="<?= $tarefa['data_cadastro'] ?>" required>

            <!-- Botão de submissão -->
            <button type="submit">Atualizar</button>
        </form>
    </main>
</body>
</html>