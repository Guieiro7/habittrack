<?php
session_start();
require_once 'conexao.php';

$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM usuarios WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if ($user && password_verify($senha, $user['senha'])) {
    $_SESSION['usuario_id'] = $user['id'];

    $verifica = $conn->prepare("SELECT * FROM questoes WHERE usuarios_id = ?");
    $verifica->bind_param("i", $user['id']);
    $verifica->execute();
    $resultado = $verifica->get_result();

    if ($resultado->num_rows > 0) {
        header("Location: ../pagina-inicial.php");
    } else {
        header("Location: ../perguntas-seguranca.php");
    }
    exit();
} else {
    echo "<script>alert('Email ou senha incorretos!'); window.history.back();</script>";
}
