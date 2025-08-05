<?php
session_start();
require_once 'conexao.php';

// Verifica se a sessão com o ID do usuário está definida
if (!isset($_SESSION['usuario_id'])) {
    echo "Sessão expirada ou acesso inválido.";
    exit();
}

$usuario_id = $_SESSION['usuario_id'];
$nova_senha = $_POST['nova_senha'] ?? '';
$confirmar_senha = $_POST['confirmar_senha'] ?? '';

// Verifica se as senhas coincidem
if ($nova_senha !== $confirmar_senha) {
    echo "As senhas não coincidem. Tente novamente.";
    exit();
}

// Criptografa a nova senha
$senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);

// Atualiza a senha no banco de dados
$sql = "UPDATE usuarios SET senha = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $senha_hash, $usuario_id);

if ($stmt->execute()) {
    session_destroy(); // Encerra a sessão após redefinir a senha
    header("Location: ../index.html?status=senha_redefinida");
    exit();
} else {
    echo "Erro ao atualizar a senha.";
}
?>
