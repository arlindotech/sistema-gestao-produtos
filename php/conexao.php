<?php
// ==================== CONFIGURAÇÃO DO BANCO DE DADOS ====================
// Desenvolvido por: Ardiles Amando Diogo
// Email: adiogo5@isced.ac.mz

$host = 'localhost';
$dbname = 'gestao_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
} catch(PDOException $e) {
    die("❌ Erro de conexão: " . $e->getMessage());
}
?>