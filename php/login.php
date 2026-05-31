<?php
session_start();
require_once 'conexao.php';

// Ativar erros para debug
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $usuario = $stmt->fetch();
        
        if ($usuario && password_verify($senha, $usuario['senha'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_email'] = $usuario['email'];
            
            // Redirecionar para dashboard
            header("Location: ../dashboard.php");
            exit;
        } else {
            // Mensagem de erro e voltar
            echo "<script>
                alert('❌ E-mail ou senha incorretos!');
                window.location.href = '../login.html';
            </script>";
            exit;
        }
    } catch(PDOException $e) {
        echo "<script>
            alert('❌ Erro: " . addslashes($e->getMessage()) . "');
            window.location.href = '../login.html';
        </script>";
        exit;
    }
} else {
    header("Location: ../login.html");
    exit;
}
?>