<?php
require_once('conexao.php');

$email = $_POST['identificador'];
$resposta1 = $_POST['resposta1'];
$resposta2 = $_POST['resposta2'];
$resposta3 = $_POST['resposta3'];

$query = "SELECT u.id, q.pergunta1, q.pergunta2, q.pergunta3 
          FROM usuarios u 
          JOIN questoes q ON q.usuarios_id = u.id 
          WHERE u.email = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo "<script>alert('Usuário não encontrado!'); window.history.back();</script>";
    exit();
}

if (
    $resposta1 === $user['pergunta1'] &&
    $resposta2 === $user['pergunta2'] &&
    $resposta3 === $user['pergunta3']
) {
    session_start();
    $_SESSION['usuario_id'] = $user['id'];
    header("Location: ../redefinir-senha.html");
    exit();
} else {
    echo "<script>alert('Respostas incorretas.'); window.history.back();</script>";
}
?>
