<?php
include "conexao.php";
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $status = $_POST['status'];

    $sql = "UPDATE tarefas SET titulo = :t, descricao = :d, status = :s WHERE id = :id AND usuario_id = :uid";
    $stmt = $conexao->prepare($sql); 
    $stmt->execute([
        ':t' => $titulo,
        ':d' => $descricao,
        ':s' => $status,
        ':id' => $id,
        ':uid' => $_SESSION['usuario_id']
    ]);
}
header("Location: index.php");
exit;