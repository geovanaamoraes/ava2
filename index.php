<?php 
include 'conexao.php';
include 'layout.php'; 

$sql = "SELECT * FROM tarefas WHERE usuario_id = :uid";
$smt = $conexao->prepare($sql);
$smt->execute(['uid' => $_SESSION["usuario_id"]]);
$tarefas = $smt->fetchAll(PDO::FETCH_OBJ);
?>

<div class="flex justify-between mb-6">
    <h1 class="text-2xl font-bold">Minhas Tarefas</h1>
    <a href="nova.php" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">+ Nova</a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-gray-100 border-b">
            <tr>
                <th class="p-4">Título</th>
                <th class="p-4">Status</th>
                <th class="p-4">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($tarefas as $t): ?>
            <tr class="border-b hover:bg-gray-50">
                <td class="p-4"><?php echo $t->titulo; ?></td>
                <td class="p-4">
                    <span class="px-2 py-1 rounded text-xs font-bold <?php echo $t->status == 'concluida' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'; ?>">
                        <?php echo strtoupper($t->status); ?>
                    </span>
                </td>
                <td class="p-4 flex gap-3">
                    <a href="editar.php?id=<?php echo $t->id; ?>" class="text-blue-600 hover:underline">Editar</a>
                    <a href="concluir.php?id=<?php echo $t->id; ?>" class="text-green-600 hover:underline">Concluir</a>
                    <a href="excluir.php?id=<?php echo $t->id; ?>" class="text-red-600 hover:underline" onclick="return confirm('Excluir?')">Excluir</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>