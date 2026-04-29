<?php
include 'conexao.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = $_POST['usuario'];
    $senha = md5($_POST['senha']);

    $sql = "SELECT * FROM `usuario` WHERE `usuario` = :u AND `senha` = :s";
    $smt = $conexao->prepare($sql);
    $smt->bindParam(':u', $usuario);
    $smt->bindParam(':s', $senha);
    $smt->execute();

    if ($smt->rowCount() > 0) {
        $dados = $smt->fetch();
        $_SESSION["usuario_id"] = $dados['id'];
        $_SESSION["usuario"] = $dados['usuario'];
        header("Location: index.php");
        exit;
    } else {
        $erro = "Usuário ou senha incorretos!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Login</title>
</head>
<body class="bg-slate-100 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded-xl shadow-lg w-96">
        <h2 class="text-2xl font-bold mb-6 text-center text-indigo-600">Entrar no Sistema</h2>
        <?php if(isset($erro)): ?>
            <p class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm"><?php echo $erro; ?></p>
        <?php endif; ?>
        <form method="POST">
            <input type="text" name="usuario" placeholder="Usuário" class="w-full border p-2 mb-4 rounded focus:ring-2 focus:ring-indigo-400 outline-none" required>
            <input type="password" name="senha" placeholder="Senha" class="w-full border p-2 mb-6 rounded focus:ring-2 focus:ring-indigo-400 outline-none" required>
            <button class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700 transition">Logar</button>
        </form>
    </div>
</body>
</html>