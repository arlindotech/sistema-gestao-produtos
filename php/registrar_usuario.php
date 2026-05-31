<?php
session_start();
require_once 'conexao.php';

// Ativar erros para debug
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];
    $confirmar = $_POST['confirmar_senha'];
    
    // Validar senhas
    if ($senha !== $confirmar) {
        echo "<script>
            alert('❌ As senhas não coincidem!');
            window.location.href = '../registrar.html';
        </script>";
        exit;
    }
    
    // Validar tamanho da senha
    if (strlen($senha) < 6) {
        echo "<script>
            alert('❌ A senha deve ter pelo menos 6 caracteres!');
            window.location.href = '../registrar.html';
        </script>";
        exit;
    }
    
    // Verificar se email já existe
    $check = $pdo->prepare("SELECT id FROM usuarios WHERE email = :email");
    $check->execute(['email' => $email]);
    
    if ($check->rowCount() > 0) {
        echo "<script>
            alert('❌ Este e-mail já está cadastrado!');
            window.location.href = '../registrar.html';
        </script>";
        exit;
    }
    
    // Criar hash da senha
    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
    
    // Inserir novo usuário
    $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute(['nome' => $nome, 'email' => $email, 'senha' => $senha_hash])) {
        echo "<script>
            alert('✅ Cadastro realizado com sucesso! Faça login para continuar.');
            window.location.href = '../login.html';
        </script>";
        exit;
    } else {
        echo "<script>
            alert('❌ Erro ao cadastrar. Tente novamente!');
            window.location.href = '../registrar.html';
        </script>";
        exit;
    }
} else {
    header("Location: ../registrar.html");
    exit;
}
?>