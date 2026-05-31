<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.html");
    exit;
}
require_once 'php/conexao.php';
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php"><i class="fas fa-chart-line"></i> Gestão de Produtos</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.html"><i class="fas fa-home"></i> Início</a></li>
                    <li class="nav-item"><a class="nav-link active" href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="cadastro.html"><i class="fas fa-plus-circle"></i> Cadastrar</a></li>
                    <li class="nav-item"><a class="nav-link" href="php/logout.php"><i class="fas fa-sign-out-alt"></i> Sair</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-4">
        <!-- Mensagens -->
        <?php if(isset($_SESSION['mensagem'])): ?>
        <div class="alert alert-<?= $_SESSION['tipo'] ?> alert-dismissible fade show">
        <?= $_SESSION['mensagem'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
        <?php unset($_SESSION['mensagem'], $_SESSION['tipo']); ?>
        <?php endif; ?>

        <!-- Informações do usuário -->
        <div class="alert alert-info">
            <i class="fas fa-user-circle"></i> Bem-vindo, <strong><?= htmlspecialchars($_SESSION['usuario_nome']) ?></strong>
        </div>

        <div class="row mb-4">
            <div class="col-md-8">
                <h2><i class="fas fa-boxes"></i> Lista de Produtos</h2>
            </div>
            <div class="col-md-4">
                <div class="input-group">
                    <input type="text" class="form-control" id="pesquisaInput" placeholder="Pesquisar..." onkeyup="pesquisarComDelay()">
                    <button class="btn btn-primary" onclick="buscarProdutos()"><i class="fas fa-search"></i></button>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle" id="tabelaProdutos">
                <?php include 'php/listar_produtos.php'; ?>
            </table>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-3 mt-4">
        <div class="container">
            <p class="mb-0">&copy; 2026 - Sistema de Gestão de Informações</p>
            <small>Desenvolvido por: Mucamuene | arlindomario.mucamuene@gmail.com</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
    <script>
        function buscarProdutos() {
            const termo = document.getElementById('pesquisaInput').value;
            fetch(`php/buscar_produtos.php?termo=${encodeURIComponent(termo)}`)
                .then(response => response.text())
                .then(data => document.getElementById('tabelaProdutos').innerHTML = data);
        }
        
        let timeout;
        function pesquisarComDelay() {
            clearTimeout(timeout);
            timeout = setTimeout(() => buscarProdutos(), 500);
        }
    </script>
</body>
</html>