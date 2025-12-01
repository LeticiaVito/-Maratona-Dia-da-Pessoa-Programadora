<?php
// Inclui a conexão com o banco de dados
include 'conexao.php';

// Verifica se os dados foram enviados via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitiza e valida o ID da tarefa
    $id_tarefa = isset($_POST['id_tarefa']) ? (int) $_POST['id_tarefa'] : 0;

    if ($id_tarefa > 0) {
        // Prepara a query para excluir a encomenda
        $stmt = $conn->prepare("DELETE FROM tarefa WHERE id = ?");
        $stmt->bind_param("i", $id_tarefa); // Ajuste no nome do campo (id)

        if ($stmt->execute()) {
            // Se a encomenda foi excluída com sucesso, redireciona para a página de gerenciamento
            header("Location: entregas.php?ok=1");  // Adicionando parâmetro ok=1 para feedback
            exit;
        } else {
            echo "Erro ao excluir encomenda: " . $conn->error;
        }
    } else {
        echo "ID de encomenda inválido.";
    }
} else {
    echo "Método de requisição inválido.";
}

// Fecha a conexão com o banco
$conn->close();
?>