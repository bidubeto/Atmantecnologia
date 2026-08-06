<?php
require_once 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitização dos inputs
    $nome     = htmlspecialchars(trim($_POST['nome'] ?? ''));
    $email    = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $telefone = htmlspecialchars(trim($_POST['telefone'] ?? ''));
    $mensagem = htmlspecialchars(trim($_POST['mensagem'] ?? ''));

    if (empty($nome) || empty($email) || empty($mensagem)) {
        header("Location: contato.php?status=error&msg=empty_fields");
        exit();
    }

    // Prepara a Query
    $stmt = $conn->prepare("INSERT INTO contatos (nome, email, telefone, mensagem) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nome, $email, $telefone, $mensagem);

    if ($stmt->execute()) {
        header("Location: contato.php?status=success");
    } else {
        header("Location: contato.php?status=error");
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: contato.php");
}
?>