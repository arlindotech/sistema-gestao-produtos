<?php
session_start();
require_once 'conexao.php';

// Verificar se usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.html");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Buscar dados do produto
try {
    $stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $produto = $stmt->fetch();
    
    if (!$produto) {
        $_SESSION['mensagem'] = "❌ Produto não encontrado";
        $_SESSION['tipo'] = "danger";
        header("Location: ../dashboard.php");
        exit;
    }
} catch(PDOException $e) {
    $_SESSION['mensagem'] = "❌ Erro: " . $e->getMessage();
    $_SESSION['tipo'] = "danger";
    header("Location: ../dashboard.php");
    exit;
}

// Processar atualização
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $preco = str_replace(',', '.', trim($_POST['preco'] ?? '0'));
    $quantidade = (int)($_POST['quantidade'] ?? 0);
    
    try {
        $sql = "UPDATE produtos SET 
                nome = :nome, 
                descricao = :descricao, 
                preco = :preco, 
                quantidade = :quantidade 
                WHERE id = :id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nome' => $nome,
            ':descricao' => $descricao,
            ':preco' => $preco,
            ':quantidade' => $quantidade,
            ':id' => $id
        ]);
        
        $_SESSION['mensagem'] = "✅ Produto atualizado com sucesso!";
        $_SESSION['tipo'] = "success";
        header("Location: ../dashboard.php");
        exit;
        
    } catch(PDOException $e) {
        $erro = "❌ Erro ao atualizar: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .card { border-radius: 15px; overflow: hidden; margin-top: 50px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0"><i class="fas fa-edit"></i> Editar Produto</h4>
                    </div>
                    <div class="card-body">
                        <?php if (isset($erro)): ?>
                            <div class="alert alert-danger"><?= $erro ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nome do Produto *</label>
                                <input type="text" name="nome" class="form-control" 
                                       value="<?= htmlspecialchars($produto['nome']) ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Descrição</label>
                                <textarea name="descricao" class="form-control" rows="3"><?= htmlspecialchars($produto['descricao']) ?></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Preço (MZN) *</label>
                                    <input type="text" name="preco" class="form-control" 
                                           value="<?= number_format($produto['preco'], 2, ',', '.') ?>" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Quantidade *</label>
                                    <input type="number" name="quantidade" class="form-control" 
                                           value="<?= $produto['quantidade'] ?>" required min="0">
                                </div>
                            </div>
                            
                            <div class="d-flex gap-2 mt-3">
                                <button type="submit" class="btn btn-primary flex-grow-1">
                                    <i class="fas fa-save"></i> Salvar Alterações
                                </button>
                                <a href="../dashboard.php" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Cancelar
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>