<?php
session_start();
if(!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Gerenciador de Tarefas</title>
</head>
<body class="bg-gray-50">
    <nav class="bg-indigo-700 p-4 text-white flex justify-between items-center shadow-md">
        <a href="index.php" class="text-xl font-bold">TarefasApp</a>
        <div class="flex items-center gap-4">
            <span class="text-indigo-100">Olá, <b><?php echo $_SESSION["usuario"]; ?></b></span>
            <a href="logout.php" class="bg-red-500 px-3 py-1 rounded text-sm hover:bg-red-600">Sair</a>
        </div>
    </nav>
    <div class="container mx-auto p-6">