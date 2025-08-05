<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    echo "Usuário não autenticado.";
    exit();
}

$user_id = $_SESSION['usuario_id'];
$p1 = $_POST['pergunta1'];
$p2 = $_POST['pergunta2'];
$p3 = $_POST['pergunta3'];

$sql = "INSERT INTO questoes (usuarios_id, pergunta1, pergunta2, pergunta3) 
        VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("isss", $user_id, $p1, $p2, $p3);

if ($stmt->execute()) {
    session_destroy();
    header("Location: ../index.html");
    exit();
} else {
    echo "Erro: " . $conn->error;
}
?>
