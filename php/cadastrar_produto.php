<?php
session_start();
require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $preco = str_replace(',', '.', trim($_POST['preco'] ?? '0'));
    $quantidade = (int)($_POST['quantidade'] ?? 0);
    
    $erros = [];
    if (strlen($nome) < 3) $erros[] = "Nome deve ter pelo menos 3 caracteres";
    if ($preco <= 0) $erros[] = "Preço inválido";
    if ($quantidade < 0) $erros[] = "Quantidade inválida";
    
    if (empty($erros)) {
        try {
            $sql = "INSERT INTO produtos (nome, descricao, preco, quantidade) VALUES (:nome, :descricao, :preco, :quantidade)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':nome' => $nome, ':descricao' => $descricao, ':preco' => $preco, ':quantidade' => $quantidade]);
            $_SESSION['mensagem'] = "✅ Produto cadastrado com sucesso!";
            $_SESSION['tipo'] = "success";
        } catch (PDOException $e) {
            $_SESSION['mensagem'] = "❌ Erro: " . $e->getMessage();
            $_SESSION['tipo'] = "danger";
        }
    } else {
        $_SESSION['mensagem'] = "❌ " . implode(", ", $erros);
        $_SESSION['tipo'] = "danger";
    }
    
    header("Location: ../cadastro.html");
    exit;
}
header("Location: ../cadastro.html");
exit;
?>