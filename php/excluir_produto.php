<?php
session_start();
require_once 'conexao.php';

// Verificar login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.html");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    try {
        $stmt = $pdo->prepare("DELETE FROM produtos WHERE id = :id");
        $stmt->execute(['id' => $id]);
        
        if ($stmt->rowCount() > 0) {
            $_SESSION['mensagem'] = "✅ Produto excluído com sucesso!";
            $_SESSION['tipo'] = "success";
        } else {
            $_SESSION['mensagem'] = "⚠️ Produto não encontrado";
            $_SESSION['tipo'] = "warning";
        }
    } catch (PDOException $e) {
        $_SESSION['mensagem'] = "❌ Erro ao excluir: " . $e->getMessage();
        $_SESSION['tipo'] = "danger";
    }
} else {
    $_SESSION['mensagem'] = "❌ ID inválido";
    $_SESSION['tipo'] = "danger";
}

header("Location: ../dashboard.php");
exit;
?>