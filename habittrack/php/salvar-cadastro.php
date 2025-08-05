<?php
include 'conexao.php';

$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];
$confirmar = $_POST['confirmar_senha'];

if ($senha !== $confirmar) {
    echo "<script>alert('As senhas não coincidem!'); window.history.back();</script>";
    exit();
}

$verifica = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
$verifica->bind_param("s", $email);
$verifica->execute();
$result = $verifica->get_result();

if ($result->num_rows > 0) {
    echo "<script>alert('Email já está sendo utilizado!'); window.history.back();</script>";
    exit();
}

$senha_hash = password_hash($senha, PASSWORD_BCRYPT);

$sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $nome, $email, $senha_hash);
$stmt->execute();

session_start();
$_SESSION['usuario_id'] = $conn->insert_id;
header("Location: ../perguntas-seguranca.html");
?>
