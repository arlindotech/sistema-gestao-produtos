<?php
require_once 'conexao.php';

try {
    $sql = "SELECT * FROM produtos ORDER BY id DESC";
    $stmt = $pdo->query($sql);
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
                <!-- O LINK DEVE SER ASSIM -->
                <a href="editar_produto.php?id=<?= $produto['id'] ?>" class="btn btn-sm btn-warning">
                    <i class="fas fa-edit"></i> Editar
                </a>
                <a href="excluir_produto.php?id=<?= $produto['id'] ?>" 
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('⚠️ Tem certeza que deseja excluir este produto?')">
                    <i class="fas fa-trash"></i> Excluir
                </a>
             </td>
         </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="6" class="text-center py-4">
                <i class="fas fa-box-open fa-2x mb-2 d-block text-muted"></i>
                Nenhum produto cadastrado
                <a href="../cadastro.html" class="btn btn-sm btn-primary ms-2">Cadastrar</a>
            </td>
        </tr>
    <?php endif; ?>
</tbody>