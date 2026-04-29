<?php
include 'conexao.php';
session_start();

if(isset($_GET['id'])) {
    $sql = "UPDATE tarefas SET status = 'concluida' WHERE id = :id AND usuario_id = :uid";
    $smt = $conexao->prepare($sql);
    $smt->execute(['id' => $_GET['id'], 'uid' => $_SESSION['usuario_id']]);
}
header("Location: index.php");