<?php
require_once 'conexao.php';

$termo = isset($_GET['termo']) ? trim($_GET['termo']) : '';

try {
    $sql = "SELECT * FROM produtos WHERE nome LIKE :termo OR descricao LIKE :termo ORDER BY id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['termo' => "%$termo%"]);
    $produtos = $stmt->fetchAll();
} catch(PDOException $e) {
    $produtos = [];
}
?>

<thead class="table-dark">
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Descrição</th>
        <th>Preço (MZN)</th>
        <th>Quantidade</th>
        <th>Ações</th>
    </tr>
</thead>
<tbody>
    <?php if(count($produtos) > 0): ?>
        <?php foreach($produtos as $produto): ?>
        <tr>
            <td><?= $produto['id'] ?></td>
            <td><?= htmlspecialchars($produto['nome']) ?></td>
            <td><?= htmlspecialchars($produto['descricao']) ?></td>
            <td><?= number_format($produto['preco'], 2, ',', '.') ?> Mt</td>
            <td><?= $produto['quantidade'] ?></td>
            <td class="acoes">
                <a href="editar_produto.php?id=<?= $produto['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                <a href="excluir_produto.php?id=<?= $produto['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Excluir?')">Excluir</a>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="6" class="text-center py-4">
                <i class="fas fa-search fa-2x mb-2 d-block text-muted"></i>
                Nenhum produto encontrado para "<?= htmlspecialchars($termo) ?>"
            </td>
        </tr>
    <?php endif; ?>
</tbody>