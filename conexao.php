<?php
// Framework: Tailwind CSS -> https://cdn.tailwindcss.com
$host = "127.0.0.1";
$user = "root";
$password = "ceub123456";
$db = "tarefas";

try {
    $conexao = new PDO("mysql:host=$host;dbname=$db", $user, $password);
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Erro: " . $e->getMessage();
}
?>