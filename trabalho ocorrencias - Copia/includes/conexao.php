<?php
$host = 'localhost';
$porta = 3306;
$banco = 'escola_ocorrencias';
$usuario = 'root';
$senha = '';

session_start();

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$porta;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('Erro ao conectar ao banco: ' . htmlspecialchars($e->getMessage()));
}

function e($valor): string {
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}

function flash(string $msg, string $tipo = 'ok'): void {
    $_SESSION['flash'] = ['msg' => $msg, 'tipo' => $tipo];
}

const TIPOS = ['Ocorrência', 'Advertência verbal', 'Advertência escrita', 'Suspensão'];
const GRAVIDADES = ['Leve', 'Média', 'Grave'];
