
<?php

session_start();


include 'conexao.php';

if (isset($_POST['nome'], $_POST['email'], $_POST['senha'])) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_BCRYPT); // Hash da senha

    // Prepara a query com placeholders
    $stmt = $conn->prepare("INSERT INTO cadastro (nome, email, senha) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nome, $email, $senha);

    if ($stmt->execute()) {
        echo "<script>alert('Cadastro concluído com sucesso.'); window.location.href='clientes.php';</script>";
        exit;
    } else {
        // Se o erro for de duplicidade no email
        if ($stmt->errno == 1062) {
            echo "<script>alert('E-mail já cadastrado. Use outro e-mail.'); window.location.href='clientes.php';</script>";
        } else {
            echo "Erro ao cadastrar usuário: " . $stmt->error;
        }
    }

    $stmt->close();
} else {
    echo "Preencha todos os campos.";
}
$conn->close();
?>