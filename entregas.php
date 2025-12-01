<?php
// Inclui o arquivo de conexão com o banco de dados
include 'conexao.php';

// Consulta todas as tarefas junto com o nome do usuário responsável
$sql = "SELECT t.id, t.descricao, t.prioridade, t.status, u.nome AS usuario
        FROM tarefa t
        JOIN usuario u ON t.usuario_id = u.id";  // Ajuste no nome da coluna 'usuario_id'
$result = $conn->query($sql);

// Cria um array para armazenar as tarefas separadas por status
$tarefas = [
    "a fazer" => [],
    "fazendo" => [],
    "pronto"  => []
];

// Percorre o resultado da consulta e organiza as tarefas no array por status
while ($row = $result->fetch_assoc()) {
    // Garante que o status existe no array antes de adicionar
    if (isset($tarefas[$row['status']])) {
        $tarefas[$row['status']][] = $row;
    }
}

// Define rótulos amigáveis para exibição no título das colunas
$rotulos = [
    "a fazer" => "A Fazer",
    "fazendo" => "Fazendo",
    "pronto"  => "Pronto"
];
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
    <title>Gerenciamento de Entregas</title>
    <!-- Importa o arquivo de estilos -->
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <!-- Cabeçalho com título e menu de navegação -->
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
        <h2>Entregas</h2>

        <!-- Container principal das colunas -->
        <div class="tarefas-container">
            <?php foreach ($tarefas as $status => $lista): ?>
                
                <!-- Cada coluna representa um status -->
                <section class="coluna" aria-label="<?= $rotulos[$status] ?>">
                    <h3><?= $rotulos[$status] ?></h3>

                    <!-- Caso não haja tarefas neste status -->
                    <?php if (empty($lista)): ?>
                        <p class="sem-tarefas">Nenhuma tarefa nesta coluna</p>
                    <?php endif; ?>

                    <!-- Lista de tarefas da coluna -->
                    <?php foreach ($lista as $t): ?>
                        <article class="tarefa" data-prioridade="<?= htmlspecialchars($t['prioridade']) ?>">
                            

                            <!-- Descrição e detalhes da tarefa -->
                            <strong><?= htmlspecialchars($t['descricao']) ?></strong>
                            <p><strong>Prioridade:</strong> <?= ucfirst(htmlspecialchars($t['prioridade'])) ?></p>
                            <p><strong>Vinculado a:</strong> <?= htmlspecialchars($t['usuario']) ?></p>

                            <!-- Botões de ação -->
                            <div class="acoes">
                                <!-- Botão Editar -->
                                <form action="editar_tarefa.php" method="GET" style="display:inline;">
                                    <input type="hidden" name="id_tarefa" value="<?= $t['id'] ?>">
                                    <button type="submit" aria-label="Editar tarefa">Editar</button>
                                </form>

                                <!-- Botão Excluir -->
                                <form action="excluir_tarefa.php" method="POST" 
                                      onsubmit="return confirm('Confirmar exclusão?')" style="display:inline;">
                                    <input type="hidden" name="id_tarefa" value="<?= $t['id'] ?>">
                                    <button type="submit" aria-label="Excluir tarefa">Excluir</button>
                                </form>

                                <!-- Alterar status (apenas se não estiver em 'pronto') -->
                                <?php if ($status === 'a fazer' || $status === 'fazendo'): ?>
                                    <p><strong>Alterar status:</strong></p>
                                    <form action="atualizar_status.php" method="POST" style="display:inline;">
                                        <input type="hidden" name="id_tarefa" value="<?= $t['id'] ?>">
                                        <!-- Define o próximo status com base no status atual -->
                                        <input type="hidden" name="novo_status" 
                                               value="<?= $status === 'a fazer' ? 'fazendo' : 'pronto' ?>">
                                        <button type="submit">
                                            <?= $status === 'a fazer' ? 'Mover para Fazendo' : 'Mover para Pronto' ?>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </section>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>