<?php
// Importa a conexão com o banco
include 'conexao.php';

// Verifica se todos os campos foram enviados pelo formulário
if (isset($_POST['descricao'], $_POST['usuario_id'], $_POST['prioridade'])) {
    
    // Armazena os dados recebidos em variáveis
    $descricao   = $_POST['descricao'];
    $usuario_id  = $_POST['usuario_id'];
    $prioridade  = $_POST['prioridade'];
    
    // Status inicial da encomenda será sempre "a fazer"
    $status = 'a fazer';
    
    // Data atual - Mas o banco usa TIMESTAMP, então não precisamos definir isso
    $data_cadastro = date('Y-m-d H:i:s');  // Para fins de envio, embora o banco trate a data

    // Prepara a query para inserir a nova encomenda
    $stmt = $conn->prepare("
        INSERT INTO tarefa (usuario_id, descricao, prioridade, status, data_cadastro) 
        VALUES (?, ?, ?, ?, ?)
    ");
    
    // "issss" → significa: int, string, string, string, string
    $stmt->bind_param("issss", $usuario_id, $descricao, $prioridade, $status, $data_cadastro);

    // Executa a query
    if ($stmt->execute()) {
        echo "<script>alert('encomenda concluída com sucesso.'); window.location.href='encomendas.php';</script>";
        exit; // Encerra o script
    } else {
        echo '<script>alert("Erro ao cadastrar encomenda. Tente novamente."); window.location.href="encomendas.php";</script>';
    }

    // Fecha o statement
    $stmt->close();

} else {
    echo '<script>alert("Preencha todos os campos."); window.location.href="encomendas.php";</script>';
}

// Fecha a conexão com o banco
$conn->close();