<?php
include "conexao.php";
session_start();

if(isset($_GET['id'])) {
    $sql = "DELETE FROM tarefas WHERE id = :id AND usuario_id = :uid";
    $stmt = $conexao->prepare($sql); 
    $stmt->execute([':id' => $_GET['id'], ':uid' => $_SESSION['usuario_id']]);
}
header("Location: index.php");
exit;