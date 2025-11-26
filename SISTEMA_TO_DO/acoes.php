<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['usuario_id']) || !isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id_tarefa = $_GET['id'];
$usuario_id = $_SESSION['usuario_id'];
$acao = $_GET['acao'];

if ($acao == 'excluir') {
    $stmt = $pdo->prepare("DELETE FROM tarefas WHERE id = ? AND usuario_id = ?");
    $stmt->execute([$id_tarefa, $usuario_id]);
} 

elseif ($acao == 'concluir') {
    $stmt = $pdo->prepare("UPDATE tarefas SET concluida = 1 WHERE id = ? AND usuario_id = ?");
    $stmt->execute([$id_tarefa, $usuario_id]);
}

header("Location: " . $_SERVER['HTTP_REFERER']);
exit;
?>