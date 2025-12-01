<?php
include 'conexao.php';
session_start();

if (isset($_POST['email'], $_POST['senha'])) {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // Prepara a query para buscar o usuário pelo email
    $stmt = $conn->prepare("SELECT id, nome, senha FROM cadastro WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        // Verifica a senha
        if (password_verify($senha, $user['senha'])) {
            // Armazena os dados do usuário na sessão
            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['usuario_nome'] = $user['nome'];
            $_SESSION['usuario_email'] = $email;

            echo "<script>alert(' Login concluido'); window.location.href='clientes.php';</script>";
            exit;
        } else {
            header("Location: login_caso_tenha_cadastro.php?erro1=1");
        }
    } else {
        header("Location: login_caso_tenha_cadastro.php?erro2=1");
    }
   
   

    $stmt->close();
} else {
    echo "Preencha todos os campos.";
}
