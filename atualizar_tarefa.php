<?php
// Conexão com o banco de dados
include 'conexao.php';

// Verifica se todos os campos esperados foram enviados via POST
if (
    isset($_POST['id_tarefa']) &&
    isset($_POST['usuario_id']) &&
    isset($_POST['descricao']) &&
    isset($_POST['prioridade']) &&
    isset($_POST['status']) &&
    isset($_POST['data_cadastro'])
) {
    // Sanitização básica dos dados recebidos (trim para remover espaços extras)
    $id_tarefa = (int) $_POST['id_tarefa'];
    $id_usuario = (int) $_POST['usuario_id'];
    $descricao = trim($_POST['descricao']);
    $prioridade = trim($_POST['prioridade']);
    $status = trim($_POST['status']);
    $data_cadastro = trim($_POST['data_cadastro']);

    // Validar valores permitidos para prioridade e status (evita dados inválidos)
    $prioridades_validas = ['baixa', 'média', 'alta'];
    $status_validos = ['a fazer', 'fazendo', 'pronto'];

    if (!in_array($prioridade, $prioridades_validas)) {
        die("Prioridade inválida.");
    }

    if (!in_array($status, $status_validos)) {
        die("Status inválido.");
    }

    // Validar formato da data (YYYY-MM-DD)
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data_cadastro)) {
        die("Data inválida.");
    }

    // Preparar query segura para evitar SQL Injection
    // Correção: Alteração de "id_tarefa" para "id"
    $stmt = $conn->prepare("UPDATE tarefa SET usuario_id=?, descricao=?, prioridade=?, status=?, data_cadastro=? WHERE id=?");

    // Vincula os parâmetros (i = integer, s = string)
    $stmt->bind_param(
        "issssi",  // Altere para "issssi" pois id é int
        $id_usuario,
        $descricao,
        $prioridade,
        $status,
        $data_cadastro,
        $id_tarefa  // A chave primária agora é "id"
    );

    // Executa a query e verifica resultado
    if ($stmt->execute()) {
        echo "<script>alert('Tarefa atualizado com sucesso'); window.location.href='entregas.php';</script>";
    } else {
        echo "Erro ao atualizar: " . $stmt->error;
    }

    // Fecha o statement
    $stmt->close();
} else {
    // Caso algum campo não tenha sido preenchido
    echo "Todos os campos devem ser preenchidos.";
}

// Fecha conexão com o banco
$conn->close();
?>