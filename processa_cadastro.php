<?php
include 'conexao.php';

if (isset($_POST['nome'], $_POST['celular'], $_POST['endereco'])) {
    $nome = $_POST['nome'];
    $celular = $_POST['celular'];
    $endereco = $_POST['endereco'];

    // Prepara a query com placeholders
    $stmt = $conn->prepare("INSERT INTO usuario (nome, celular, endereco) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nome, $celular, $endereco);

    if ($stmt->execute()) {
        echo "<script>alert('Cadastro concluído com sucesso.'); window.location.href='clientes.php';</script>";
        exit;
    } else {
        // Se o erro for de duplicidade no celular
        if ($stmt->errno == 1062) {
            echo "Celular já cadastrado. Use outro número.";
        } else {
            echo "Erro ao cadastrar usuário: " . $stmt->error;
        }
    }

    $stmt->close();
} else {
    echo "Preencha todos os campos.";
}

$conn->close();